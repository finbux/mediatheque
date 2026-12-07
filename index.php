<?php
declare(strict_types=1);
spl_autoload_register(function (string $classe): void {
require_once __DIR__ . '/src/' . $classe . '.php';
});