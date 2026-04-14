# NoiseFactory — test task package

Готовый пакет для тестового задания на WordPress:

- Hero-блок с анимированным фоном без видеофайла
- Анимированная кнопка в хедере `Оставить заявку`
- Блок `Наши преимущества` на 6 карточек
- ACF Repeater для управления карточками
- Плавное появление карточек через `IntersectionObserver`
- Подключение GA4 и 3 кастомных события

## Что внутри

```txt
wp-content/themes/noisefactory/
├── acf-json/
├── assets/
│   ├── css/main.css
│   └── js/main.js
├── template-parts/
│   ├── section-advantages.php
│   └── section-hero.php
├── footer.php
├── front-page.php
├── functions.php
├── header.php
├── index.php
└── style.css
```

## Требования

- PHP 8.1+
- MySQL / MariaDB
- WordPress latest
- Advanced Custom Fields Pro

> Важно: поле Repeater доступно в ACF Pro.

## Как открыть проект

Проект предоставлен в виде файла .wpress.

Это готовая копия сайта, которую можно развернуть за 5 минут.

Шаг 1. Установить Local WP

Скачать программу:

https://localwp.com/

Установить как обычное приложение.

Шаг 2. Создать пустой сайт
Открыть Local
Нажать:
+ Create a new site
Ввести любое имя (например test)
Нажимать Next → Next → Create

Шаг 3. Зайти в админку

Нажать кнопку:

WP Admin

Шаг 4. Установить плагин

В админке:

Перейти:
Plugins → Add New
В поиске ввести:
All-in-One WP Migration
Нажать:
Install → Activate

Шаг 5. Импорт проекта
Перейти:
All-in-One WP Migration → Import
Нажать:
Import From → File
Выбрать файл:
project.wpress

(который был передан)

Шаг 6. Подтвердить импорт

Система спросит:

Overwrite site?

Нажать:
Proceed

 Шаг 7. Дождаться завершения

После импорта:
сайт автоматически обновится всё будет готово


После импорта WordPress попросит заново войти.

Использовать логин и пароль:

login: admin,

password: admin

Готово

## ACF-поля

### Homepage Fields

- `hero_title`
- `hero_text`
- `hero_button_text`
- `hero_button_link`
- `advantages_title`
- `advantages_description`
- `advantages_items` (Repeater)
  - `icon`
  - `title`
  - `description`
  - `link`

### Theme Settings Fields

- `ga4_measurement_id`

## Кастомные события GA4

### 1. `Hero_block_button_click`
Отправляется по клику на кнопку в hero-блоке.

### 2. `end_scrolling`
Отправляется один раз, когда секция `Наши преимущества` почти полностью вошла во viewport.

### 3. `30sec_event`
Отправляется один раз после 30 секунд на сайте.

## Что сделано по ТЗ

### Блок преимуществ

- 6 карточек
- иконка, заголовок, текст, ссылка
- семантические теги: `section`, `article`, `h3`, `p`, `a`
- CSS Grid
- desktop: 3 колонки
- mobile: 1 колонка
- hover-эффект: тень + лёгкий подъём
- поля управляются через ACF Repeater

### Анимация карточек

- начальное состояние: `opacity: 0; transform: translateY(30px)`
- конечное состояние: `opacity: 1; transform: translateY(0)`
- запуск через `IntersectionObserver`
- последовательная задержка: `0ms`, `100ms`, `200ms`...

### Hero и header

- hero с анимированным декоративным фоном
- кнопка в header вбегает справа через CSS
- на hover у кнопки пульсация через `@keyframes pulse`
