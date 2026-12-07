<?php
namespace App\Models;
use App\Core\Database;
use RuntimeException;
final class Order {
 public static function create(int $userId,array $cart):int {
  if (!$cart) throw new RuntimeException('Carrito vacío');
  $db=Database::connect();$db->begin_transaction();
  try {
   $items=[];$total=0.0;
   $q=$db->prepare('SELECT id,nombre,precio FROM productos WHERE id=? AND activo=1');
   foreach($cart as $id=>$qty){$id=(int)$id;$qty=(int)$qty;
    if($qty<1||$qty>10)throw new RuntimeException('Cantidad no válida');
    $q->bind_param('i',$id);$q->execute();$p=$q->get_result()->fetch_assoc();
    if(!$p) throw new RuntimeException('Producto no disponible');
    $items[]=['id'=>$id,'nombre'=>$p['nombre'],'qty'=>$qty,'precio'=>(float)$p['precio']];$total+=(float)$p['precio']*$qty;
   }
   $s=$db->prepare("INSERT INTO pedidos(usuario_id,estado,total) VALUES (?,'pendiente',?)");$s->bind_param('id',$userId,$total);$s->execute();$orderId=(int)$db->insert_id;
   $s=$db->prepare('INSERT INTO detalle_pedido(pedido_id,producto_id,cantidad,precio_unitario) VALUES (?,?,?,?)');
   foreach($items as $item){$s->bind_param('iiid',$orderId,$item['id'],$item['qty'],$item['precio']);$s->execute();}
   $db->commit();return $orderId;
  }catch(\Throwable $e){$db->rollback();throw $e;}
 }
 public static function forUser(int $id):array {$q=Database::connect()->prepare('SELECT id,fecha,estado,total FROM pedidos WHERE usuario_id=? ORDER BY id DESC');$q->bind_param('i',$id);$q->execute();return $q->get_result()->fetch_all(MYSQLI_ASSOC);}
 public static function all():array {return Database::connect()->query('SELECT p.id,p.fecha,p.estado,p.total,u.nombre cliente FROM pedidos p JOIN usuarios u ON u.id=p.usuario_id ORDER BY p.id DESC')->fetch_all(MYSQLI_ASSOC);}
 public static function details(int $orderId):array {$q=Database::connect()->prepare('SELECT d.cantidad,d.precio_unitario,p.nombre FROM detalle_pedido d JOIN productos p ON p.id=d.producto_id WHERE d.pedido_id=?');$q->bind_param('i',$orderId);$q->execute();return $q->get_result()->fetch_all(MYSQLI_ASSOC);}
 public static function updateStatus(int $id,string $status):void {$q=Database::connect()->prepare('UPDATE pedidos SET estado=? WHERE id=?');$q->bind_param('si',$status,$id);$q->execute();}
}
