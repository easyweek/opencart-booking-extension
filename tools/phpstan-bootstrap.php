<?php
// The PHPStan extension of OpenCart lives in the release, outside any Composer autoloader.
spl_autoload_register(static function (string $class): void {
	if (str_starts_with($class, 'Tools\\PHPStan\\')) {
		require getenv('OPENCART_DIR') . '/tools/phpstan/' . substr($class, strlen('Tools\\PHPStan\\')) . '.php';
	}
});
