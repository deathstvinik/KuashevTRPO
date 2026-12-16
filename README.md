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
---

## Практическая работа №9: PHP MVC интернет-магазин. Корзина, сессии и сценарии проверки
- **Расположение:** папка девятой практической работы (`public/index.php`, `public/style.css`, `public/assets/shop-logo.svg`, `src/Core/*.php`, `src/Model/*.php`, `src/Repository/*.php`, `src/Service/CartService.php`, `src/Controller/*.php`, `views/**`, `data/*.json`, `data/*.csv`, `docs/*.md`, `README.md`)
- **Описание:** Реализация корзины с хранением состояния (`product_id` и количество от 1 до 99) в `$_SESSION['cart']`, обработкой изменений через `POST` с редиректом по паттерну PRG (`Redirect::to`) и одноразовыми flash-сообщениями (`Flash::set` / `Flash::pull`), расчётом позиций и суммы через сервисный слой (`CartService`), проверкой тестовых сценариев из `cart_scenarios.json` и `catalog_cases.csv` и обработкой ошибок (`404` / `500`).[cite: 30, 31, 32, 33, 34, 35, 36, 37, 38, 39, 40, 41, 42, 43, 44, 45, 46, 47, 48, 49, 50, 51, 52, 53, 54, 55, 56, 57, 58, 59, 60, 61, 62, 63, 64, 65, 66, 67, 68]

### Ключевые элементы и сценарии
- **Модели, репозитории и сервис:**
  - `src/Model/Product.php`, `src/Model/Category.php` и `src/Model/PageModel.php` — сущности с проверкой инвариантов в конструкторе, проверками наличия/категории и форматированием цены (`getFormattedPrice()`)
  - `src/Repository/ProductRepository.php` и `src/Repository/CategoryRepository.php` — чтение и кэширование объектов из JSON с пропуском некорректных записей и сбором предупреждений (`getErrors()`), фильтрация по категории и сортировка (`price` или `strnatcmp` по названию)
  - `src/Repository/CartScenarioRepository.php` и `src/Repository/CatalogCaseRepository.php` — загрузка тестовых сценариев корзины (`cart_scenarios.json`) и кейсов каталога (`catalog_cases.csv`)
  - `src/Service/CartService.php` — операции `add`, `setQuantity`, `remove`, `items`, `lines`, `total`, `count` и `isEmpty` над массивом сессии по ссылке (`&$session`), с лимитом `MAX_QUANTITY = 99` и единым расчётом сумм (`lines()` и `total()`)
- **Ядро, автозагрузчик и хелперы:**
  - `src/Core/Router.php` и `src/Core/View.php` — загрузка маршрутов из `routes.csv`, нормализация пути, вызов контроллера или `ErrorController::notFound()`, рендер шаблона внутри `layout.php` с общими данными (`$shared`) и HTTP-кодом ответа
  - `src/Core/Flash.php` и `src/Core/Redirect.php` — одноразовые сообщения в `$_SESSION['flash']` и HTTP-редиректы после `POST`
  - `src/Core/CsvFile.php` и `src/Core/JsonFile.php` — чтение CSV с разделителем `;` (с очисткой BOM и пропуском неполных строк) и строгий парсинг JSON с выбросом `RuntimeException` при ошибках
  - `src/Core/autoload.php` и `src/Core/helpers.php` — автозагрузка пространства имён `App\` из `src/` и функции форматирования `e()` и `money()`
- **Контроллеры:**
  - `CartController` — отображение корзины (`GET /cart`) и обработка действий `POST /cart/add`, `POST /cart/update`, `POST /cart/remove` с валидацией целых чисел, выставлением flash-сообщений и редиректом на `/cart`
  - `CartCheckController` — проверка сценариев из `cart_scenarios.json` (`GET /check/cart`) через `CartService` над изолированным временным массивом `$state` без изменения реальной сессии
  - `CatalogController` — фильтрация и сортировка каталога (`GET /catalog`), карточка товара (`GET /product?id=...` с `404` при отсутствии) и прогон кейсов из `catalog_cases.csv` (`GET /check`)
  - `HomeController` и `ErrorController` — главная и «О магазине» (`GET /`, `GET /about`), а также страницы `404` и `500`
- **Шаблоны представлений:**
  - `views/layout.php`, `views/home/index.php` и `views/home/about.php` — общий макет с навигацией, счётчиком `Корзина (N)`, одноразовыми flash-сообщениями, hero-блоком и списком преимуществ
  - `views/catalog/index.php`, `views/catalog/show.php` и `views/catalog/not-found.php` — форма фильтрации/сортировки, предупреждения о пропущенных строках, карточки товаров с кнопкой «В корзину» (`POST /cart/add`), детальная страница товара и экран отсутствующего товара
  - `views/cart/index.php` — таблица позиций корзины, формы изменения количества (`1..99`, `POST /cart/update`) и удаления (`POST /cart/remove`), подсчёт «Итого» и состояние пустой корзины
  - `views/cart/check.php` и `views/catalog/check.php` — таблицы результатов прогона сценариев из `cart_scenarios.json` и `catalog_cases.csv`
  - `views/errors/404.php` и `views/errors/500.php` — страницы `404` и `500` с экранированием через `e()`
- **Точка входа и статика:** `public/index.php` запускает `session_start()` до вывода, подключает автозагрузчик и хелперы, инициализирует репозитории, `CartService` на `$_SESSION`, контроллеры и маршруты из `data/routes.csv`, а также отдаёт статику (`css`, `svg`) и перехватывает `RuntimeException` через `ErrorController::serverError()`, при этом стили корзины, flash-сообщений и витрины описаны в `public/style.css`, а логотип/иллюстрация — в `public/assets/shop-logo.svg`
- **Данные, сценарии и документация:** `data/products.json` и `data/categories.json` задают каталог товаров и категорий (в `products.json` для ПР-09 добавлено поле `category_id` для совместимости с фильтром категорий, при этом `Product` и `ProductRepository` допускают отсутствие `category_id` и `stock`), `data/cart_scenarios.json` описывает шаги проверки корзины (`add`, `remove`, `set`) и ожидаемое состояние, `data/catalog_cases.csv` — пересчитанные кейсы каталога, `data/pages.json` хранит данные страниц, пошаговая ручная проверка описана в `docs/checklist.md`, ответы к защите — в `docs/defense.md`, а подробное описание работы — в `README.md` внутри папки работы
- **Откат тестовых правок данных:**[cite: 30, 31, 32, 33, 34, 35, 36, 37, 38, 39, 40, 41, 42, 43, 44, 45, 46, 47, 48, 49, 50, 51, 52, 53, 54, 55, 56, 57, 58, 59, 60, 61, 62, 63, 64, 65, 66, 67, 68]
  ```bash
  git checkout data/
  ```[cite: 31]

### Запуск
```bash
php -S localhost:8000 -t public public/index.php
```[cite: 32]
Открыть в браузере: `http://localhost:8000/cart` и `http://localhost:8000/check/cart`
```
---

## Практическая работа №10: PHP MVC интернет-магазин. Оформление заказа, валидация и сохранение заказов
- **Расположение:** `Практическая#10/` (`public/index.php`, `public/style.css`, `public/assets/shop-logo.svg`, `src/Core/*.php`, `src/Model/*.php`, `src/Repository/*.php`, `src/Service/*.php`, `src/Controller/*.php`, `views/**`, `data/*.json`, `data/*.csv`, `docs/*.md`, `README.md`, `.gitignore`)
- **Описание:** Развитие PHP MVC интернет-магазина с оформлением заказа (`/checkout`, `/checkout/success`), проверкой данных покупателя и способа доставки, контролем остатков товаров в корзине, прогоном сценариев заказа из `order_cases.json` (`/check/orders`), атомарным сохранением заказов в JSON, ручным чек-листом проверки и материалами к защите.

### Ключевые элементы и сценарии
- **Модели, репозитории и сервисы:**
  - Репозитории товаров, категорий, способов доставки, заказов и сценариев проверки читают данные из JSON/CSV, кэшируют списки, фиксируют предупреждения о пропущенных строках и поддерживают фильтрацию/сортировку каталога
  - Сервис корзины проверяет наличие и остатки товаров в каталоге, хранит в сессии только `[id => количество]` и считает суммы позиций и итог товаров
  - Валидатор формы заказа нормализует поля (`name`, `email`, `delivery`, `address`) и проверяет обязательность, длину строк, формат email, существование способа доставки и адрес при доставке курьером
  - Сервис оформления заказа собирает `Order` после валидации и сохраняет его через репозиторий с выдачей следующего номера
- **Ядро, маршрутизация и контроллеры:**
  - Маршрутизатор (`Router`) разбирает маршруты из `routes.csv`, нормализует путь и вызывает нужное действие или `ErrorController::notFound()`
  - `JsonFile::write()` пишет данные во временный файл с `LOCK_EX` и переименовывает его, защищая основной файл при сбое или повреждении
  - Контроллеры каталога, корзины, оформления заказа, проверки сценариев заказа (`/check/orders`), главной/о магазине и ошибок разделяют обработку запроса, валидацию, редирект после `POST` и вывод через `View`
- **Шаблоны, статика и оформление:**
  - Шаблоны макета, главной, «О магазине», каталога, корзины, формы заказа, подтверждения, пустой корзины, отсутствующего заказа, проверки сценариев заказа и ошибок `404`/`500` экранируют вывод и форматируют суммы
  - Единая точка входа запускает сессию, подключает автозагрузчик и хелперы, отдаёт статику (`css`, `svg`), связывает репозитории и сервисы и перехватывает `RuntimeException`, а стили и логотип оформляют интерфейс и формы
- **Данные, проверка и защита:**
  - Наборы данных товаров (24 товара с категориями и остатками), категорий, способов доставки (`Самовывоз` — `0 ₽`, `Курьер` — `450 ₽`), сценариев проверки заказа, начального списка заказов, кейсов каталога, конфигурации витрины (`Учебный магазин`), маршрутов и `.gitignore`
  - Пошаговый чек-лист (`docs/checklist.md`) и материалы к защите (`docs/defense.md`) описывают ручные проверки корзины, ошибок и экранирования формы, PRG-редиректа, сценариев `/check/orders`, ошибок чтения/записи JSON и ответы на контрольные вопросы
- **Откат тестовых правок и временных файлов данных:**
  - `rm -f data/orders.json`
  - `git checkout data/`

### Запуск
- Команда запуска: `php -S localhost:8000 -t public public/index.php`
- Страницы проверки: `http://127.0.0.1:8000/checkout` и `http://127.0.0.1:8000/check/orders`

---

# Практическая работа №11 — PHP MVC интернет-магазин

Учебный PHP MVC-проект по теме рефакторинга, автозагрузки, безопасности и проверки архитектуры[cite: 81].

## Структура

- `public/index.php` — единственная точка входа и простой `spl_autoload_register`[cite: 56, 81].
- `public/style.css` — стили интерфейса и адаптивная сетка[cite: 57].
- `src/Core` — `Router` и `View`[cite: 59, 60, 81].
- `src/Controllers` — `HomeController`, `CatalogController`, `CartController` и `SecurityController`[cite: 65, 66, 67, 68, 81].
- `src/Repositories` — `DatasetRepository` и `ProductRepository`[cite: 62, 63, 81].
- `src/Models` — модель `Product`[cite: 61, 81].
- `src/helpers.php` — вспомогательные функции (включая экранирование `e()`)[cite: 64].
- `views` — HTML-шаблоны без чтения dataset и без бизнес-логики[cite: 69, 70, 71, 72, 73, 74, 75, 76, 77, 78, 79, 81].
- `dataset` — исходные CSV/JSON из задания (`architecture_checklist.csv`, `route_tests.csv`, `security_cases.json` с разделителем `;` в CSV и поддержкой UTF-8 BOM)[cite: 58, 62, 81].
- `docs` — чек-листы и результаты проверки[cite: 52, 53, 54, 55, 81].
- `.gitignore` — исключения для редакторов, логов, окружения и зависимостей[cite: 80].

## Использование dataset

Приложение читает `architecture_checklist.csv`, `route_tests.csv` и `security_cases.json` через `DatasetRepository`[cite: 62, 81]. Поэтому файлы не просто лежат в репозитории: их данные выводятся на страницах `/` и `/security`[cite: 67, 68, 81].

## Документация и чек-листы (`docs/`)

- `docs/checklist.md` — архитектурный чек-лист (`Router` без HTML, модели без суперглобалов, шаблоны без доступа к данным, пространства имён `App\*`, автозагрузка, обработчик `404`)[cite: 52].
- `docs/route-tests.md` — контрольные статусы для маршрутов (`200`, `302`, `404`)[cite: 53].
- `docs/security.md` — сценарии проверки экранирования через `e()`, отклонения `qty = -1` и обработки несуществующего `product_id = 99999`[cite: 54].
- `docs/verification.md` — итоговый чек-лист проверки перед сдачей работы[cite: 55].

## Запуск

Требуется PHP 8.1+[cite: 81].

```bash
php -S localhost:8000 -t public
```[cite: 81]

Откройте порт 8000 в Codespaces[cite: 81].
```
## Маршруты

- `GET /` — главная, checklist и route tests[cite: 67, 81].
- `GET /catalog` — каталог[cite: 66, 81].
- `GET /cart` — корзина[cite: 65, 81].
- `POST /cart/add` — добавление товара[cite: 65, 81].
- `GET /security` — security cases[cite: 68, 81].
- неизвестный путь — 404[cite: 59, 81].

## Проверка PHP

```bash
find src public -name "*.php" -print0 | xargs -0 -n1 php -l
```[cite: 81]
```
## Проверка маршрутов

```bash
curl -i http://localhost:8000/
curl -i http://localhost:8000/catalog
curl -i http://localhost:8000/cart
curl -i http://localhost:8000/unknown
curl -i -X POST -d "product_id=1&qty=2" http://localhost:8000/cart/add
```[cite: 81]

Последняя команда должна дать `302`[cite: 81].
```
## Безопасность и обработка ошибок

- пользовательский вывод проходит через `htmlspecialchars` (`e()`)[cite: 64, 81];
- изменение корзины только POST[cite: 65, 77, 81];
- отрицательное/нулевое количество отклоняется[cite: 65, 81];
- неизвестный `product_id` отклоняется[cite: 65, 81];
- неизвестный маршрут даёт 404[cite: 59, 81];
- после POST выполняется redirect[cite: 65, 81];
- необработанные исключения (`Throwable`) перехватываются в `public/index.php`: подробности записываются через `error_log()`, а в ответ возвращается статус `500` и нейтральное сообщение без технических деталей[cite: 55, 56].

## Ограничения

Это учебная версия: без БД, авторизации, оплаты, CSRF-токенов и полноценного оформления заказа[cite: 81]. Товары для демонстрации находятся в `ProductRepository`[cite: 63, 81].

---

# Практическая работа №12 — Vue 3 Options API

## Результат

Одностраничное приложение «Менеджер задач» на Vue 3 с Options API.
Приложение использует `items.json`, `filters.json` и `ui_states.json` из dataset.

## Требования

- Node.js 18+;
- npm 9+.

## Запуск

```bash
npm install
npm run dev
```

После запуска открыть адрес, который покажет Vite.

## Production build

```bash
npm run build
```

## Структура

```text
src/
├── components/
│   ├── FilterPanel.vue
│   ├── ItemCard.vue
│   └── ItemList.vue
├── data/
│   ├── filters.json
│   ├── items.json
│   └── ui_states.json
├── App.vue
├── main.js
└── style.css
```

## Что реализовано

- Options API: `data`, `computed`, `methods`, `mounted`;
- компоненты `App`, `FilterPanel`, `ItemList`, `ItemCard`;
- передача данных вниз через `props`;
- передача пользовательского действия вверх через `emits`;
- фильтрация и поиск через `computed`;
- состояния `loading`, `error`, `empty`, `success`;
- форма создания задачи с обязательной проверкой названия;
- `v-if`, `v-for` и устойчивый `key` по `id`;
- использование всех трёх файлов dataset;
- адаптивная вёрстка без ручного изменения DOM через `querySelector`.

## Сценарий проверки

1. Запустить проект.
2. Убедиться, что после загрузки отображаются 12 задач.
3. Переключить фильтры «Новые», «В работе», «Готово».
4. Ввести текст в поиск и проверить пересчёт списка.
5. Нажать «Выбрать» у задачи и проверить блок выбранной задачи.
6. Отправить пустую форму и проверить сообщение об ошибке.
7. Создать новую задачу и убедиться, что она появилась в списке.
8. Нажать «Проверить error», убедиться в отображении error state.
9. Нажать «Повторить» и проверить возврат к данным.
10. Выполнить `npm run build` и убедиться, что сборка завершается без ошибок.

## Объяснение архитектуры для защиты

`App` владеет изменяемым состоянием и передаёт данные дочерним компонентам.
`FilterPanel` получает фильтры через `props` и сообщает о выборе через `emits`.
`ItemList` получает массив задач через `props` и передаёт выбор записи дальше.
`ItemCard` отвечает за отображение одной задачи и не изменяет родительский массив напрямую.

`computed.visibleItems` формирует производный список по текущему фильтру и поиску.
`mounted` запускает загрузку данных при инициализации приложения.

## Dataset

- `items.json` — задачи с `id`, `title`, `status`, `priority`;
- `filters.json` — варианты фильтрации;
- `ui_states.json` — состояния интерфейса, включая сообщение ошибки.

---

# Практическая работа 13

Список элементов на Vue 3. Можно отфильтровать активные элементы и изменить статус.

## Запуск

Нужен Node.js 22.12 или новее. Выполните `npm install` и `npm run dev`. Откройте адрес из терминала. Проверки: `npm test` и `npm run build`.

Исходная версия на Options API восстановлена по заданию и сохранена в первом коммите. Переход на Composition API находится в ветке `composition-api`.

## Переход по migration_map.csv

| Options API | Composition API | Пример |
| --- | --- | --- |
| data | ref | Список, фильтр, загрузка и ошибка |
| computed | computed | Видимые элементы |
| methods | functions | Переключение статуса |
| mounted | onMounted | Запуск загрузки после монтирования |
| props | defineProps | Передача списка в ItemList |
| emits | defineEmits | Событие toggle с ID |

Загрузку, фильтр и изменение статуса хранит `src/useItems.js`. Такой composable можно вызвать из другого компонента, а в App остаётся разметка и связь со списком.

Список берётся из `dataset/items.json`. Тесты читают `edge_cases.json`. Пустой список показывает «Нет элементов». Элемент без статуса виден в общем списке и считается неактивным.
