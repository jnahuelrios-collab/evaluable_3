<?php
namespace App\Controllers;
use App\Models\Order;
final class OrdersController {
 public function index():void {$u=require_user();$orders=Order::forUser($u['id']);foreach($orders as &$o){$o['detalles']=Order::details((int)$o['id']);}unset($o);render('orders',['orders'=>$orders,'pageTitle'=>'Mis pedidos']);}
 public function checkout():void {csrf_verify();$u=require_user();if(empty($_SESSION['cart'])){flash('Selecciona al menos un producto.','warn');redirect_to('cart');}$id=Order::create((int)$u['id'],$_SESSION['cart']);unset($_SESSION['cart']);flash('¡Pedido #'.$id.' confirmado!');redirect_to('orders');}
}
