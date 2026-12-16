# architecture_checklist.csv

- Single entry point — `public/index.php`
- Router without HTML — `src/Core/Router.php`
- Controllers choose views — `src/Controllers`
- Models without HTTP globals — `src/Models/Product.php`
- Views without data access — `views`
- Namespaces — все основные классы в `App\...`
- Autoload — `spl_autoload_register` в `public/index.php`
- 404 handler — `Router` + `views/error.php`
