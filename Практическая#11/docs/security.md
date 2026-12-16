# security_cases.json

- `<script>alert(1)</script>` → вывод экранируется через `e()`.
- `qty = -1` → запрос отклоняется.
- `product_id = 99999` → товар не найден.
