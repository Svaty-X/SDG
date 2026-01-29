<?php
require_once __DIR__ . '/src/Shared/Pdf/fpdf/fpdf.php';
require_once __DIR__ . '/src/Shared/Helpers/Translate.php';
spl_autoload_register(function ($class) {
    $prefix = 'SDG\\';
    $baseDir = __DIR__ . '/src/';

    if (str_starts_with($class, $prefix)) {
        $relativeClass = substr($class, strlen($prefix));
        $file = $baseDir . str_replace('\\', '/', $relativeClass) . '.php';
      //    echo $file."<br>";
        if (file_exists($file)) {
            require $file;
        }
    }
});