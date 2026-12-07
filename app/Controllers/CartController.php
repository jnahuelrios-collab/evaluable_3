<?php
namespace App\Controllers;
use App\Models\Product;
final class CartController {
 public function show():void {$products=[];$total=0.0;foreach(($_SESSION['cart']??[]) as $id=>$qty){$p=Product::find((int)$id);if($p && $p['activo']){$p['cantidad']=(int)$qty;$p['subtotal']=(float)$p['precio']*$qty;$total+=$p['subtotal'];$products[]=$p;}}render('cart',['items'=>$products,'total'=>$total,'pageTitle'=>'Tu pedido']);}
 public function add():void {csrf_verify();$id=(int)($_POST['product_id']??0);$p=Product::find($id);if(!$p||!$p['activo']){flash('Producto no disponible.','warn');redirect_to('menu');}$cart=&$_SESSION['cart'];if(!is_array($cart))$cart=[];$cart[$id]=min(10,($cart[$id]??0)+1);flash('Añadido al pedido: '.$p['nombre']);redirect_to('menu');}
 public function update():void {csrf_verify();$qty=$_POST['qty']??[];if(is_array($qty))foreach($qty as $id=>$value){$id=(int)$id;$value=(int)$value;if($value<1)unset($_SESSION['cart'][$id]);else if($id>0)$_SESSION['cart'][$id]=min($value,10);}flash('Pedido actualizado.');redirect_to('cart');}
 public function clear():void {csrf_verify();unset($_SESSION['cart']);flash('Carrito vaciado.');redirect_to('cart');}
}
