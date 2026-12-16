<?php
namespace App\Core;
class View {
    public static function render(string $name, array $data = []): string {
        $file = __DIR__ . '/../../views/' . $name . '.php';
        if (!is_file($file)) throw new \RuntimeException('Шаблон не найден');
        extract($data);
        ob_start();
        require $file;
        return ob_get_clean();
    }
}
