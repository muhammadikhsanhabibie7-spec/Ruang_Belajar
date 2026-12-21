<?php

declare(strict_types=1);


/**
 * SIAKAD Digital — Politeknik LP3I Jakarta (Kampus Pengembangan)
 *
 * @author    Muhammad Ikhsan Habibie
 * @copyright Copyright (c) 2026 Muhammad Ikhsan Habibie. All Rights Reserved.
 * @license   Proprietary — Hak Cipta Dilindungi Undang-Undang.
 */
namespace App\Core;

class View
{
    public static function render(string $__template, array $__data = [], ?string $__layout = 'app'): string
    {
        $__viewsDir = dirname(__DIR__) . '/Views/';
        $__templatePath = $__viewsDir . ltrim($__template, '/') . '.php';
        if (!is_file($__templatePath)) {
            throw new \RuntimeException("View tidak ditemukan: $__template");
        }

        $__data['flashMessages'] = $__data['flashMessages'] ?? Flash::pullAll();
        $__data['validationErrors'] = $__data['validationErrors'] ?? Flash::pullErrors();
        $__data['currentUser'] = $__data['currentUser'] ?? Auth::user();
        $__data['appConfig'] = $__data['appConfig'] ?? require dirname(__DIR__, 2) . '/config/app.php';

        extract($__data, EXTR_SKIP);

        ob_start();
        require $__templatePath;
        $content = (string) ob_get_clean();
        Flash::clearOld();

        if ($__layout === null) {
            return HtmlTranslator::translate($content, Lang::current());
        }

        $__layoutPath = $__viewsDir . 'layouts/' . $__layout . '.php';
        if (!is_file($__layoutPath)) {
            throw new \RuntimeException("Layout tidak ditemukan: $__layout");
        }

        ob_start();
        require $__layoutPath;
        $rendered = (string) ob_get_clean();
        return HtmlTranslator::translate($rendered, Lang::current());
    }
}
