<?php
// Autoloading for the lean CI project: Composer, plus the factories Magento would normally generate.
require __DIR__ . '/vendor/autoload.php';

$io = new \Magento\Framework\Code\Generator\Io(
    new \Magento\Framework\Filesystem\Driver\File(),
    __DIR__ . '/generated'
);
spl_autoload_register([
    new \Magento\Framework\TestFramework\Unit\Autoloader\GeneratedClassesAutoloader(
        [new \Magento\Framework\TestFramework\Unit\Autoloader\FactoryGenerator()],
        $io
    ),
    'load'
]);
