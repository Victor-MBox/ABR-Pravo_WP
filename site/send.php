<?php
/**
 * обработчик заявок: почта (smtp) + telegram
 * php 7.4+
 */

$TO       = 'abrpravo55@mail.ru, victor.matsakov7@gmail.com';   // получатели через запятую
$TG_TOKEN = '';   // токен бота, пусто — выкл.
$TG_CHAT  = '';   // id чата

// ключ сервера SmartCaptcha, пусто — проверка выкл.
// ключ клиента — CAPTCHA_SITEKEY в main.js
$CAPTCHA_SECRET = '';

// smtp-настройки лежат вне папки сайта
// нет файла — отправка через mail()
$SMTP_CONFIG = dirname(__DIR__) . '/abr-pravo-smtp.php';

// журнал заявок, тоже вне папки сайта
// пишем до отправки, чтобы заявка не потерялась
$LEAD_LOG = dirname(__DIR__) . '/abr-pravo-leads.log';

date_default_timezone_set('Asia/Omsk'); // время омское
header('Content-Type: application/json; charset=utf-8');

function reply($ok, $code = 200) {
    http_response_code($code);
    echo json_encode(['ok' => $ok], JSON_UNESCAPED_UNICODE);
    exit;
}

// запись в журнал, ошибки — в error.log
function lead_log($file, $s) {
    if (@file_put_contents($file, $s, FILE_APPEND | LOCK_EX) === false) {
        error_log('send.php: не удалось записать журнал заявок ' . $file);
    }
}

/**
 * отправка через smtp (465 — ssl, иначе starttls)
 * текст ошибки — в $err
 */
function smtp_send(array $c, array $to, $subject, $text, &$err = null) {
    $port   = (int) ($c['port'] ?? 465);
    $remote = ($port === 465 ? 'ssl://' : 'tcp://') . $c['host'] . ':' . $port;
    $fp = @stream_socket_client($remote, $errno, $errstr, 10, STREAM_CLIENT_CONNECT, stream_context_create());
    if (!$fp) { $err = "connect $remote: $errstr ($errno)"; return false; }
    stream_set_timeout($fp, 15);

    $read = function () use ($fp) {
        $data = '';
        while (($line = fgets($fp, 1024)) !== false) {
            $data .= $line;
            if (strlen($line) < 4 || $line[3] === ' ') break; // конец ответа
        }
        return $data;
    };
    // $step — метка для лога, сами команды не логируем
    $cmd = function ($line, array $expect, $step) use ($fp, $read, &$err) {
        if ($line !== null) fwrite($fp, $line . "\r\n");
        $resp = $read();
        if (!in_array((int) substr($resp, 0, 3), $expect, true)) {
            $err = $step . ': ' . trim($resp);
            return false;
        }
        return $resp;
    };

    $ok = $cmd(null, [220], 'greeting')
        && $cmd('EHLO abr-pravo.ru', [250], 'EHLO');
    if ($ok && $port !== 465) {
        $ok = $cmd('STARTTLS', [220], 'STARTTLS')
            && stream_socket_enable_crypto($fp, true, STREAM_CRYPTO_METHOD_TLS_CLIENT)
            && $cmd('EHLO abr-pravo.ru', [250], 'EHLO after TLS');
    }
    $ok = $ok
        && $cmd('AUTH LOGIN', [334], 'AUTH')
        && $cmd(base64_encode($c['user']), [334], 'AUTH user')
        && $cmd(base64_encode($c['pass']), [235], 'AUTH password')
        && $cmd('MAIL FROM:<' . $c['user'] . '>', [250], 'MAIL FROM');
    foreach ($to as $rcpt) {
        $ok = $ok && $cmd('RCPT TO:<' . $rcpt . '>', [250, 251], 'RCPT ' . $rcpt);
    }

    if ($ok) {
        $fromName = $c['from_name'] ?? 'Сайт';
        $headers = [
            'Date: ' . date('r'),
            'From: =?UTF-8?B?' . base64_encode($fromName) . '?= <' . $c['user'] . '>',
            'To: ' . implode(', ', $to),
            'Subject: =?UTF-8?B?' . base64_encode($subject) . '?=',
            'Message-ID: <' . bin2hex(random_bytes(12)) . '@' . substr(strrchr($c['user'], '@'), 1) . '>',
            'MIME-Version: 1.0',
            'Content-Type: text/plain; charset=utf-8',
            'Content-Transfer-Encoding: base64',
        ];
        // тело в base64, точки экранировать не надо
        $message = implode("\r\n", $headers) . "\r\n\r\n" . chunk_split(base64_encode($text)) . '.';
        $ok = $cmd('DATA', [354], 'DATA') && $cmd($message, [250], 'message');
    }
    @fwrite($fp, "QUIT\r\n");
    fclose($fp);
    return (bool) $ok;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') reply(false, 405);

// honeypot
if (!empty($_POST['website'])) reply(true);

// проверка капчи
// сервис недоступен — пропускаем, чтобы не терять заявки
if ($CAPTCHA_SECRET !== '') {
    $token = isset($_POST['smart-token']) ? (string) $_POST['smart-token'] : '';
    if ($token === '' || strlen($token) > 4096) reply(false, 403);
    $query = http_build_query([
        'secret' => $CAPTCHA_SECRET,
        'token'  => $token,
        'ip'     => $_SERVER['REMOTE_ADDR'] ?? '',
    ]);
    $body = false;
    if (function_exists('curl_init')) {
        $ch = curl_init('https://smartcaptcha.cloud.yandex.ru/validate');
        curl_setopt_array($ch, [
            CURLOPT_POST => true, CURLOPT_POSTFIELDS => $query,
            CURLOPT_RETURNTRANSFER => true, CURLOPT_TIMEOUT => 4,
        ]);
        $res = curl_exec($ch);
        if ($res !== false && curl_getinfo($ch, CURLINFO_HTTP_CODE) === 200) $body = $res;
    } else {
        $ctx = stream_context_create(['http' => [
            'method'  => 'POST',
            'header'  => "Content-Type: application/x-www-form-urlencoded\r\n",
            'content' => $query,
            'timeout' => 4,
        ]]);
        $res = @file_get_contents('https://smartcaptcha.cloud.yandex.ru/validate', false, $ctx);
        if ($res !== false) $body = $res;
    }
    if ($body !== false) {
        $json = json_decode($body, true);
        if (is_array($json) && ($json['status'] ?? '') !== 'ok') reply(false, 403);
    }
}

$clean = function ($key, $max) {
    $v = isset($_POST[$key]) ? trim(strip_tags((string) $_POST[$key])) : '';
    return function_exists('mb_substr') ? mb_substr($v, 0, $max, 'UTF-8') : substr($v, 0, $max);
};

$name    = $clean('name', 120);
$phone   = $clean('phone', 40);
$client  = $clean('client', 40);
$topic   = $clean('topic', 160);
$message = $clean('message', 3000);
$consent = !empty($_POST['consent']);

if ($name === '' || strlen(preg_replace('/\D/', '', $phone)) !== 11 || !$consent) reply(false, 422);

$lines = [
    'Новая заявка с сайта АБР Право',
    '',
    'Имя: ' . $name,
    'Телефон: ' . $phone,
    'Клиент: ' . ($client ?: '—'),
];
if ($topic !== '')   $lines[] = 'Тема: ' . $topic;
if ($message !== '') $lines[] = "Вопрос:\n" . $message;
$lines[] = '';
$lines[] = 'Согласие на обработку персональных данных: получено';
$lines[] = 'Дата: ' . date('d.m.Y H:i');
$text = implode("\n", $lines);

$page = isset($_SERVER['HTTP_REFERER']) ? substr(preg_replace('/[\r\n]+/', ' ', (string) $_SERVER['HTTP_REFERER']), 0, 500) : '';
lead_log($LEAD_LOG, "==================== " . date('d.m.Y H:i:s') . " ====================\n"
    . $text . "\n"
    . 'IP: ' . ($_SERVER['REMOTE_ADDR'] ?? '—') . "\n"
    . 'Страница: ' . ($page !== '' ? $page : '—') . "\n");

$sent = false;
$smtpError = '';

$smtp = is_file($SMTP_CONFIG) ? (require $SMTP_CONFIG) : null;
$recipients = array_values(array_filter(array_map('trim', explode(',', $TO))));

if ($recipients && is_array($smtp)) {
    $sent = smtp_send($smtp, $recipients, 'Заявка с сайта: ' . $name, $text, $smtpError);
    if (!$sent) error_log('send.php SMTP: ' . $smtpError);
} elseif ($TO !== '') {
    $host = preg_replace('/:\d+$/', '', $_SERVER['HTTP_HOST'] ?? 'localhost');
    $host = preg_replace('/^www\./i', '', preg_replace('/[^a-z0-9.\-]/i', '', $host));
    $headers  = "From: =?UTF-8?B?" . base64_encode('Сайт АБР Право') . "?= <noreply@{$host}>\r\n";
    $headers .= "MIME-Version: 1.0\r\nContent-Type: text/plain; charset=utf-8\r\nContent-Transfer-Encoding: 8bit\r\n";
    $subject  = '=?UTF-8?B?' . base64_encode('Заявка с сайта: ' . $name) . '?=';
    $sent = mail($TO, $subject, $text, $headers) || $sent;
}

if ($TG_TOKEN !== '' && $TG_CHAT !== '') {
    $ctx = stream_context_create(['http' => [
        'method'  => 'POST',
        'header'  => "Content-Type: application/x-www-form-urlencoded\r\n",
        'content' => http_build_query(['chat_id' => $TG_CHAT, 'text' => $text]),
        'timeout' => 8,
    ]]);
    $res = @file_get_contents("https://api.telegram.org/bot{$TG_TOKEN}/sendMessage", false, $ctx);
    if ($res !== false) $sent = true;
}

lead_log($LEAD_LOG, 'Отправка: ' . ($sent ? 'письмо ушло' : 'НЕ ОТПРАВЛЕНО' . ($smtpError !== '' ? ' (' . $smtpError . ')' : '')) . "\n\n");

reply($sent, $sent ? 200 : 500);
