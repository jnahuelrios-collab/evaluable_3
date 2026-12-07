<?php
namespace App\Core;
use mysqli;
use RuntimeException;
final class Database {
 private static ?mysqli $db=null;
 public static function connect():mysqli {
  if(self::$db) return self::$db;
  if(!extension_loaded('mysqli')) throw new RuntimeException('Falta extensión mysqli de PHP.');
  $local=dirname(__DIR__,2).'/config/database.local.php';
  if(!is_file($local)) throw new RuntimeException('Falta archivo local de configuración.');
  $cfg=require $local;
  foreach(['host','port','database','username','password'] as $name){if(!array_key_exists($name,$cfg)) throw new RuntimeException('Falta parámetro: '.$name);}
  mysqli_report(MYSQLI_REPORT_ERROR|MYSQLI_REPORT_STRICT);
  $db=new mysqli((string)$cfg['host'],(string)$cfg['username'],(string)$cfg['password'],(string)$cfg['database'],(int)$cfg['port']);
  $db->set_charset('utf8mb4');
  return self::$db=$db;
 }
}
