<?php
namespace App\Controllers;
use App\Models\Product;
final class HomeController {
 public function home():void {$products=Product::active();render('home',['products'=>array_slice($products,0,3),'pageTitle'=>'BurgerZone · Tu antojo, a tu ritmo']);}
 public function menu():void {$products=Product::active();render('menu',['products'=>$products,'pageTitle'=>'Carta completa']);}
}
