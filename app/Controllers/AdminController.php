<?php
namespace App\Controllers;
use App\Models\Product;
use App\Models\Order;
final class AdminController {
 public function dashboard():void {require_admin();render('admin',['orders'=>Order::all(),'products'=>Product::all(),'pageTitle'=>'Panel de administración']);}
 public function updateOrder():void {require_admin();csrf_verify();$id=(int)($_POST['id']??0);$status=(string)($_POST['status']??'');if($id>0&&in_array($status,['pendiente','preparacion','listo','entregado'],true)){Order::updateStatus($id,$status);flash('Estado del pedido actualizado.');}redirect_to('admin');}
 public function productForm():void {require_admin();$id=(int)($_GET['id']??0);$product=$id?Product::find($id):null;render('product_form',['product'=>$product,'pageTitle'=>$id?'Editar producto':'Nuevo producto']);}
 public function saveProduct():void {require_admin();csrf_verify();$id=(int)($_POST['id']??0);$name=trim((string)($_POST['name']??''));$category=(string)($_POST['category']??'');$description=trim((string)($_POST['description']??''));$price=(float)($_POST['price']??0);$emoji=trim((string)($_POST['emoji']??'🍔'));$active=isset($_POST['active'])?1:0;
  if($name===''||mb_strlen($name)>100||mb_strlen($description)>255||$price<=0||$price>999||!in_array($category,['Hamburguesas','Complementos','Bebidas'],true)){flash('Revisa los datos del producto.','warn');redirect_to('admin.product');}
  Product::save($id,$name,$category,$description,$price,mb_substr($emoji,0,6),$active);flash('Producto guardado correctamente.');redirect_to('admin');}
}
