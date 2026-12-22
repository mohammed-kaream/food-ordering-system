<?php
/**
 * Loads a class file automatically the first time the class is used.
 * Every class is saved in the folder of its package:
 * Boundary, Control, Entity or Database.
 */
spl_autoload_register(function (string $className): void {
    foreach (['Boundary', 'Control', 'Entity', 'Database'] as $package) {
        $file = __DIR__ . "/$package/$className.php";
        if (is_file($file)) {
            require_once $file;
            return;
        }
    }
});
