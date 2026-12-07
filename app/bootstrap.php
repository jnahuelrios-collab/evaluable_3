<?php
declare(strict_types=1);
if (session_status() !== PHP_SESSION_ACTIVE) { session_start(); }
spl_autoload_register(function(string $class):void {
 $prefix='App\\';
 if (!str_starts_with($class,$prefix)) return;
 $name=substr($class,strlen($prefix));
 $file=dirname(__DIR__).'/app/'.str_replace('\\','/',$name).'.php';
 if (is_file($file)) require $file;
});
require_once __DIR__.'/helpers.php';
