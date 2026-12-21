# АБР Право — тема WordPress

Лендинг юридического центра, перенос статичной вёрстки (`../site`) на WordPress.

## Запуск

```
cp .env.example .env
docker compose up -d
```

- сайт — http://localhost:8080
- phpMyAdmin — http://localhost:8081 (логин и пароль из `.env`)
- почта — http://localhost:8025 (Mailpit ловит все письма, наружу ничего не уходит)

При первом входе пройти установку WordPress, включить тему «АБР Право» во «Внешний вид → Темы» и поставить плагин Advanced Custom Fields (бесплатный).

То же самое через wp-cli:

```
docker compose run --rm cli wp core install --url=http://localhost:8080 --title="АБР Право" --admin_user=admin --admin_password=admin --admin_email=admin@example.com --skip-email
docker compose run --rm cli wp theme activate abr-pravo
docker compose run --rm cli wp plugin install advanced-custom-fields --activate
docker compose run --rm cli wp eval-file /seed/seed.php
```

Последняя команда создаёт услуги, вопросы, письма и прайс из `seed/data.json` и страницы политики и согласия из `seed/files/pages/`, чтобы не заводить их руками.

Остановить: `docker compose down`. Удалить вместе с базой: `docker compose down -v`.

## Настройка в админке

- «Настройки → Общие»: название сайта и краткое описание — из них собирается `<title>`;
- «Внешний вид → Настроить» → «Контакты» и «Реквизиты»: телефон, почта, адреса офисов, ссылка на чат в MAX, реквизиты ИП. Меняются в одном месте, подставляются по всему сайту;
- там же «Описание для поиска»: тексты для `<meta name="description">` и для карточки ссылки в соцсетях;
- «Прайс» — строки таблицы цен. Группа выбирается в поле; строка с заполненным «Названием на первом экране» попадает ещё и в карточку «Сколько стоит»;
- «Услуги», «Вопросы», «Письма» — содержимое соответствующих секций главной. Порядок задаётся полем «Порядок» у записи. У услуги с миниатюрой карточка широкая, с фото;
- «Страницы»: политика конфиденциальности и согласие на обработку данных. Какая страница — политика, выбирается в «Настройки → Приватность»; страница согласия — во «Внешний вид → Настроить → Документы». Текст этих страниц показывается в окнах на сайте;
- «Внешний вид → Меню»: меню из произвольных ссылок на якоря (`#services`, `#prices` и т. д.), назначить в области «Меню в шапке» и «Меню в подвале». Пока меню не назначено, выводятся пункты по умолчанию.

## Заявки

Форма отправляется на `admin-ajax.php` (действие `abr_lead`). Заявка сначала сохраняется в админке в разделе «Заявки», потом уходит письмо; в колонке «Письмо» видно, ушло оно или нет.

Настройки почты, капчи и Метрики — в `.env`, оттуда они попадают константами в `wp-config.php`:

| Переменная | Что это |
|---|---|
| `SMTP_HOST`, `SMTP_PORT` | сервер и порт; локально `mailpit` и `1025` |
| `SMTP_USER`, `SMTP_PASS` | логин и пароль ящика; локально пусто |
| `SMTP_SECURE` | `ssl` для порта 465, `tls` для 587, локально пусто |
| `MAIL_FROM` | адрес отправителя, должен совпадать с ящиком |
| `LEAD_TO` | получатели заявок через запятую |
| `CAPTCHA_SITEKEY`, `CAPTCHA_SECRET` | ключи Yandex SmartCaptcha, пусто — капча выключена |
| `METRIKA_ID` | номер счётчика Яндекс Метрики, пусто — счётчик не подключается |

После правки `.env`: `docker compose up -d`.

На хостинге без Docker те же константы (`ABR_SMTP_HOST`, `ABR_SMTP_PASS` и т. д.) прописываются в `wp-config.php` руками.

## Стили

Исходники — `abr-pravo/assets/scss`, собранный файл — `abr-pravo/assets/css/main.css` (лежит в репозитории, тема работает без сборки).

```
cd abr-pravo
npm install
npm run build     # разовая сборка
npm run watch     # пересборка при правках
```

Классы по БЭМ: `block__element`, модификатор через одно подчёркивание (`btn_primary`), состояния — `is-*`.

## Структура

```
docker-compose.yml   wordpress + mariadb + phpmyadmin + mailpit + wp-cli
seed/                начальное наполнение: seed.php, data.json, файлы
abr-pravo/           тема
  style.css          шапка темы
  functions.php      подключает файлы из inc/
  screenshot.png     картинка темы в админке
  header.php         <head>, шапка сайта
  footer.php         подвал, модальные окна
  front-page.php     главная, собирает секции
  page.php           обычная страница: политика, согласие
  404.php            страница не найдена
  inc/
    helpers.php      хелперы
    setup.php        поддержка темы, меню
    customizer.php   контакты и реквизиты
    post-types.php   услуги, вопросы, письма, прайс
    form-handler.php заявки: ajax, письмо, запись в админке
    enqueue.php      стили и скрипты, данные для js
    head.php         мета-теги, иконки, json-ld, метрика
    cleanup.php      отключает лишнее из wp_head
  acf-json/          группы полей ACF
  template-parts/
    sections/        секции главной
    modals/          модальные окна
    form.php         форма заявки (в контактах и в окне)
  assets/
    scss/            base/, blocks/, анимации, адаптив
    css/main.css     сборка
    js/              main.js, vendor/hls
    fonts/ img/ video/
```
