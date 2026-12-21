# АБР Право — тема WordPress

Лендинг юридического центра, перенос статичной вёрстки (`../site`) на WordPress.

## Запуск

```
cp .env.example .env
docker compose up -d
```

- сайт — http://localhost:8080
- phpMyAdmin — http://localhost:8081 (логин и пароль из `.env`)

При первом входе пройти установку WordPress и включить тему «АБР Право» во «Внешний вид → Темы».

Команды wp-cli: `docker compose run --rm cli wp <команда>`.

Остановить: `docker compose down`. Удалить вместе с базой: `docker compose down -v`.

## Настройка в админке

- «Настройки → Общие»: название сайта и краткое описание — из них собирается `<title>`;
- «Внешний вид → Меню»: меню из произвольных ссылок на якоря (`#services`, `#prices` и т. д.), назначить в области «Меню в шапке» и «Меню в подвале». Пока меню не назначено, выводятся пункты по умолчанию.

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
docker-compose.yml   wordpress + mariadb + phpmyadmin + wp-cli
abr-pravo/           тема
  style.css          шапка темы
  functions.php      подключает файлы из inc/
  header.php         <head>, шапка сайта
  footer.php         подвал, модальные окна
  front-page.php     главная, собирает секции
  inc/
    helpers.php      хелперы
    setup.php        поддержка темы, меню
    enqueue.php      стили и скрипты
  template-parts/
    sections/        секции главной
    modals/          модальные окна
    form.php         форма заявки (в контактах и в окне)
  assets/
    scss/            base/, blocks/, анимации, адаптив
    css/main.css     сборка
    js/              main.js, vendor/hls
    fonts/ img/ docs/ video/
```
