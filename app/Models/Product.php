<?php
namespace App\Models;
use App\Core\Database;
final class Product {
 public static function active():array {return Database::connect()->query('SELECT * FROM productos WHERE activo=1 ORDER BY categoria,nombre')->fetch_all(MYSQLI_ASSOC);}
 public static function all():array {return Database::connect()->query('SELECT * FROM productos ORDER BY id')->fetch_all(MYSQLI_ASSOC);}
 public static function find(int $id):?array {$s=Database::connect()->prepare('SELECT * FROM productos WHERE id=?');$s->bind_param('i',$id);$s->execute();return $s->get_result()->fetch_assoc()?:null;}
 public static function save(int $id,string $name,string $category,string $description,float $price,string $emoji,int $active):void {
  $db=Database::connect();
  if($id>0){$s=$db->prepare('UPDATE productos SET nombre=?,categoria=?,descripcion=?,precio=?,icono=?,activo=? WHERE id=?');$s->bind_param('sssdsii',$name,$category,$description,$price,$emoji,$active,$id);}
  else{$s=$db->prepare('INSERT INTO productos(nombre,categoria,descripcion,precio,icono,activo) VALUES (?,?,?,?,?,?)');$s->bind_param('sssdsi',$name,$category,$description,$price,$emoji,$active);}
  $s->execute();
 }
}
