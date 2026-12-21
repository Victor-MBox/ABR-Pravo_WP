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

Остановить: `docker compose down`. Удалить вместе с базой: `docker compose down -v`.

## Структура

```
docker-compose.yml   wordpress + mariadb + phpmyadmin
abr-pravo/           тема
  style.css          шапка темы
  functions.php      подключает файлы из inc/
  header.php         <head>, шапка сайта
  footer.php         подвал, модальные окна
  front-page.php     главная, собирает секции
  inc/               хелперы, подключение стилей и скриптов
  template-parts/
    sections/        секции главной
    modals/          модальные окна
    form.php         форма заявки (в контактах и в окне)
  assets/            css, js, шрифты, картинки, видео
```
