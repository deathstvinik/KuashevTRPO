# Практические работы по дисциплине «Технологии разработки программного обеспечения»

Репозиторий содержит выполненные практические работы студента.

---

## Практическая работа №1: HTML и базовая CSS-разметка
- **Расположение:** папка первой работы / корневые файлы
- **Описание:** Информационный портал учебного курса. Реализована семантическая разметка (`header`, `nav`, `main`, `section`, `article`, `footer`) и адаптивный Flexbox-layout. Данные загружены из файла `content.csv`.

---

## Практическая работа №2: CSS, адаптивная верстка и SCSS. Организация стилей
- **Расположение:** файлы находятся в папке второй практической работы (`catalog.html`, папки `scss/`, `css/`, `dataset/`)
- **Описание:** Адаптивный каталог учебных материалов с панелью фильтров и сеткой карточек (12 товаров из `catalog.csv`). Цветовая палитра, отступы и радиусы скругления вынесены в SCSS-переменные на основе `theme.json`.

### Архитектура SCSS
Стили разбиты на логические части (partial-файлы с префиксом `_`):
1. `_variables.scss` — переменные цветов, шрифтов и отступов (из `theme.json`).
2. `_base.scss` — базовые сбросы стилей, типографика и сетка контейнера.
3. `_layout.scss` — сетка каталога на CSS Grid и панель фильтров с медиазапросами для адаптива.
4. `_components.scss` — компоненты карточек товаров, кнопок, миксины и интерактивные состояния (`:hover`, `:focus`).
5. `styles.scss` — главный файл сборки, объединяющий все модули.

### Инструкция по сборке и запуску (SCSS -> CSS)
Для компиляции препроцессора SCSS в рабочий файл `css/styles.css`:
- **Через расширение Live Sass Compiler в VS Code:** включите режим *Watch Sass*. Изменения в папке `scss` будут автоматически компилироваться в `css/styles.css`.
- **Через терминал (npm / npx):**
  ```bash
  npx sass scss/styles.scss css/styles.css

---

## Практическая работа №4: PHP — обработка CSV, фильтрация и формы
- **Расположение:** папка четвёртой практической работы (`public/index.php`, `src/functions.php`, `data/`)
- **Описание:** PHP-приложение с выводом таблицы сотрудников из `employees.csv`, фильтрацией по отделу через `GET` (`?department=...`) и формой заявки с валидацией через `POST` и защитой от XSS (`htmlspecialchars`).

### Основные компоненты и логика
- `src/functions.php` — функции `loadEmployees` (чтение `data/employees.csv`), `validateInput` (проверка имени, email, отдела и стажа от 0 до 50) и `e` (обёртка над `htmlspecialchars`).
- `public/index.php` — обработка `$_GET`-фильтра и `$_POST`-формы, вывод таблицы, ошибок и сообщений об успехе.
- `data/form_cases.json` — тестовые сценарии проверки (`empty_name`, `bad_experience`, `valid`).
- **Путь данных формы:** форма → `POST` → `trim` → `validateInput` → ошибки или «Заявка принята» → вывод через `htmlspecialchars`.

### Запуск
Требуется PHP 8 с включённым расширением `mbstring` (`extension=mbstring` в `php.ini`):
```bash
php -S localhost:8000 -t public
```

---

## Практическая работа №5: PHP ООП. Модели предметной области и сервисный слой
- **Папка работы:** `Практическая#5`
- **Описание:** Переход от процедурного кода к объектной модели. Каталог товаров загружается из JSON-файлов dataset, упаковывается в строго типизированные объекты `Product` и `Category`, фильтруется и выводится в браузере с защитой от XSS.

### Текстовая схема архитектуры
```text
   [ data/*.json ] (products.json, categories.json)
          │
          ▼
   [ CatalogService ] ──(создаёт и проверяет)──► [ Model\Product ] & [ Model\Category ]
          │                                              │
          ▼ (отдаёт готовые объекты)                     ▼ (методы бизнес-логики)
   [ public/index.php ] ◄────────────────────────────────┘
          │
          ▼
   [ HTML-витрина ] (карточки, форма фильтрации, статистика)
```

---

## Практическая работа №6: PHP. Работа с файлами, JSON, сессиями и подготовка к MVC
- **Расположение:** папка шестой практической работы (`public/index.php`, `public/style.css`, `src/storage.php`, `src/render.php`, `templates/*.php`, `data/*.json`)
- **Описание:** Учебное PHP-приложение для управления списком заметок. Реализует долговременное хранение записей в JSON, изоляцию состояния пользователя и flash-сообщения через `$_SESSION`, обработку форм по паттерну Post/Redirect/Get (PRG) и физическое разделение логики обработки запросов и представлений.

### Архитектура и реализация
```text
               HTTP POST / GET
                      │
                      ▼
[ public/index.php ] ◄───► [ $_SESSION ]
               │             │
               │ (чтение /   │ (передача подготовленных данных)
               │  запись)    ▼
               ▼       [ src/render.php ]
        [ data/notes.json ]  │
                             ▼
                    [ templates/*.php ]
```

- `public/index.php` — точка входа, переключение пользователя (`switch_user`), сброс сессии (`reset_session`), добавление заметок (`POST` + редирект) и обработка 404
- `src/storage.php` — чтение и запись заметок в `data/notes.json` (`loadNotes`, `saveNotes`)
- `src/render.php` и `templates/` — рендеринг страниц (`header.php`, `list.php`, `404.php`, `footer.php`) и оформление `public/style.css`
- `data/session_scenarios.json` и `data/users.json` — тестовые сценарии сессий и список пользователей

### Запуск
```bash
php -S 127.0.0.1:8000 -t public
Открыть в браузере: http://127.0.0.1:8000
```
---

## Практическая работа №7: PHP MVC интернет-магазин. Каркас приложения, маршрутизация и контроллеры
- **Расположение:** папка седьмой практической работы (`public/index.php`, `public/style.css`, `public/shop-logo.svg`, `src/Core/*.php`, `src/Controller/*.php`, `views/**`, `data/pages.json`)
- **Описание:** Каркас интернет-магазина на паттерне MVC без сторонних фреймворков с единой точкой входа (`Single Point of Entry`), автозагрузкой классов `App\`, табличным маршрутизатором (`Router`), контроллерами страниц и двухуровневым рендерингом представлений (`layout.php` + контентный шаблон).

### Архитектура и поток данных (Request Lifecycle)
```text
               HTTP Запрос (URI)
                       │
                       ▼
               [ public/index.php ] ◄── (spl_autoload_register)
                       │
                       ▼
               [ App\Core\Router ]
                 │            │
  (если найден)  │            │ (если не найден)
                 ▼            ▼
      [ Controller ]     [ 404 View ]
         │       ▲
 (готовит│       │ (возвращает данные)
  данные)▼       │
      [ Dataset / Data ]
         │
         ▼
      [ App\Core\View ]
         │
         ▼
 [ views/layout.php + views/{page}.php ]
         │
         ▼
      Клиент (Браузер)
```
- `public/index.php` — единая точка входа, регистрация автозагрузчика `App\`, регистрация маршрутов `/` и `/catalog`, запуск диспетчеризации
- `src/Core/Router.php` — разбор URI и вызов нужного метода контроллера или отдача `404`
- `src/Core/View.php` — буферизация вывода контентного шаблона и встраивание в общий макет `views/layout.php`
- `src/Controller/HomeController.php` и `src/Controller/CatalogController.php` — подготовка данных для главной страницы и каталога с экранированием в шаблонах через `htmlspecialchars`
- `views/` и `public/` — макет, шаблоны страниц (`home/index.php`, `catalog/index.php`, `404.php`), стили `style.css`, логотип `shop-logo.svg` и данные `data/pages.json`

### Запуск
```bash
php -S 127.0.0.1:8000 -t public
Открыть в браузере: http://127.0.0.1:8000
```
---

## Практическая работа №8: PHP MVC интернет-магазин. Модели каталога и источник данных
- **Расположение:** папка восьмой практической работы (`public/index.php`, `public/style.css`, `src/Model/*.php`, `src/Repository/ProductRepository.php`, `src/Controller/CatalogController.php`, `views/catalog/*.php`, `data/*.json`)
- **Описание:** Развитие MVC-приложения с добавлением строго типизированных моделей предметной области (`Product`, `Category`), паттерна `Repository` для работы с `data/products.json` и `data/categories.json`, внедрения зависимостей через конструктор, фильтрации по категории, сортировки и страницы детального просмотра товара (`/catalog/show?id=...`).

### Архитектура и полный путь запроса (MVC Data Flow)
```text
               HTTP Запрос (URI + Query Params)
                              │
                              ▼
                      [ public/index.php ]
                              │ (передает URI)
                              ▼
                      [ App\Core\Router ]
                              │ (вызывает действие контроллера)
                              ▼
                 [ CatalogController ]
                     │            ▲
      (запрашивает   │            │ (возвращает типизированные
       коллекцию)    ▼            │  объекты Model\Product[])
             [ ProductRepository ]
                     │
                     ▼ (парсит raw JSON)
             [ data/*.json ]
                     │
                     ▼ (инкапсулирует свойства и правила)
             [ Model\Product & Model\Category ]
                     │
                     ▼
                 [ CatalogController ]
                     │
                     ▼ (передает массив объектов)
                 [ App\Core\View ]
                     │
                     ▼
 [ views/layout.php + views/catalog/{index|show}.php ]
                     │
                     ▼
              Браузер пользователя
```
- `src/Model/Product.php` и `src/Model/Category.php` — сущности с проверкой инвариантов в конструкторе и форматированием цены (`getFormattedPrice`)
- `src/Repository/ProductRepository.php` — чтение JSON-файлов (`products.json`, `categories.json`), фильтрация по `category_id`, сортировка (`price_asc`, `price_desc`, `name`) и поиск по `id` (`findById`)
- `src/Controller/CatalogController.php` и `public/index.php` — инъекция `ProductRepository`, обработка маршрутов `/`, `/catalog` и `/catalog/show`, а также `404` при отсутствии товара
- `views/catalog/index.php`, `views/catalog/show.php` и `public/style.css` — форма фильтрации и сортировки, карточки товаров, детальная страница товара с экранированием через `htmlspecialchars` и стили сетки

### Запуск
```bash
php -S 127.0.0.1:8000 -t public
Открыть в браузере: http://127.0.0.1:8000/catalog
```
