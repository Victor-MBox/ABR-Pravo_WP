# АБР Право — лендинг

Одностраничный сайт юридического центра: HTML, CSS и JS без сборки, заявки принимает `send.php`. Нужен хостинг с PHP 7.4+.

## Структура

```
index.html            страница
send.php              заявки: почта (SMTP) и Telegram
.htaccess             редиректы, сжатие, кэш
assets/css/style.css  базовые стили и компоненты
assets/css/home.css   стили секций главной
assets/js/main.js     окна, переключатель цен, анимации, форма, видео
assets/js/vendor/     hls.js
assets/video/         ролик в HLS (480p, 720p, 1080p) и запасной mp4
assets/fonts/         Onest
assets/img/           фото, сканы писем, иконки
assets/docs/          письма в PDF
```

Классы по БЭМ: `block__element`, модификатор через одно подчёркивание (`btn_primary`), состояния — `is-*`.

## Запуск

Открыть `index.html` в браузере. Форма в этом режиме не отправляется.

Для проверки отправки: `php -S 127.0.0.1:8765` в папке сайта.

## Заявки

- получатели — `$TO` в `send.php`;
- SMTP-настройки лежат в `abr-pravo-smtp.php` на уровень выше папки сайта, в репозиторий не попадают; без файла используется `mail()`;
- каждая заявка пишется в журнал `abr-pravo-leads.log` (тоже вне папки сайта);
- дублирование в Telegram — `$TG_TOKEN` и `$TG_CHAT`;
- защита от спама — honeypot и Yandex SmartCaptcha (`CAPTCHA_SITEKEY` в `main.js`, `$CAPTCHA_SECRET` в `send.php`).

## Цены

Цены для физлиц и бизнеса записаны парами `<span class="p-fiz">…</span><span class="p-yur">…</span>` в `index.html`, цены в окнах услуг — объект `SERVICES` в `main.js`.

## Кэш

После правок CSS или JS поменять метку `?v=…` в `index.html`.

## WordPress

Перенос на WordPress — в папке `../wordpress`.
