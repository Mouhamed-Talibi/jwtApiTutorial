<?php

    class Autoloader {
        // autoload
        public static function autoload(string $baseDir = __DIR__) {
            spl_autoload_register(static function (string $class) use ($baseDir) {
                // filePath
                $filePath = $baseDir . '/' . str_replace('\\', '/', $class) . '.php';
                
                if (is_readable($filePath)) {
                    require_once $filePath;
                    return true;
                }
                
                return false;
            });
        }
    }

    Autoloader::autoload();

?>