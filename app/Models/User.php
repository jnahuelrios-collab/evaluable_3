<?php
namespace App\Models;
use App\Core\Database;
final class User {
 public static function byEmail(string $email):?array {$stmt=Database::connect()->prepare('SELECT id,nombre,email,clave_hash,rol FROM usuarios WHERE email=? LIMIT 1');$stmt->bind_param('s',$email);$stmt->execute();return $stmt->get_result()->fetch_assoc()?:null;}
}
