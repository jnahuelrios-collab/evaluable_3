<?php
/** Punto de entrada único. BurgerZone v1.0.0 (PHP MVC). */
declare(strict_types=1);
require __DIR__ . '/app/bootstrap.php';

use App\Controllers\HomeController;
use App\Controllers\AuthController;
use App\Controllers\CartController;
use App\Controllers\OrdersController;
use App\Controllers\AdminController;

$route = (string)($_GET['route'] ?? 'home');
$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
$routes = [
 'GET' => [
  'home'=>[HomeController::class,'home'], 'menu'=>[HomeController::class,'menu'],
  'login'=>[AuthController::class,'form'], 'cart'=>[CartController::class,'show'],
  'orders'=>[OrdersController::class,'index'],
  'admin'=>[AdminController::class,'dashboard'], 'admin.product'=>[AdminController::class,'productForm'],
 ],
 'POST' => [
  'login'=>[AuthController::class,'login'], 'logout'=>[AuthController::class,'logout'],
  'cart.add'=>[CartController::class,'add'], 'cart.update'=>[CartController::class,'update'],
  'cart.clear'=>[CartController::class,'clear'], 'checkout'=>[OrdersController::class,'checkout'],
  'admin.status'=>[AdminController::class,'updateOrder'],
  'admin.product.save'=>[AdminController::class,'saveProduct'],
 ],
];
try {
 if (!isset($routes[$method][$route])) {
   http_response_code(404);
   render('error', ['pageTitle'=>'Página no encontrada','errorMessage'=>'La página solicitada no existe.']);
   exit;
 }
 $callable = $routes[$method][$route];
 (new $callable[0]())->{$callable[1]}();
} catch (mysqli_sql_exception | RuntimeException $e) {
 error_log('BurgerZone error: ' . $e->getMessage());
 http_response_code(503);
 render('error', ['pageTitle'=>'Servicio temporalmente no disponible','errorMessage'=>'Revisa que MySQL esté iniciado y que exista config/database.local.php con los datos adecuados.']);
} catch (Throwable $e) {
 error_log('BurgerZone error inesperado: ' . $e->getMessage());
 http_response_code(500);
 render('error', ['pageTitle'=>'Error interno','errorMessage'=>'Se ha producido un problema. Consulta el registro de errores del servidor.']);
}
