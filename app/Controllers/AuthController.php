<?php
namespace App\Controllers;
use App\Models\User;
final class AuthController {
 public function form():void {if(current_user()) redirect_to('home');render('login',['pageTitle'=>'Iniciar sesión']);}
 public function login():void {csrf_verify();$email=trim((string)($_POST['email']??''));$password=(string)($_POST['password']??'');$user=User::byEmail($email);
  if(!$user || !password_verify($password,$user['clave_hash'])){flash('Correo o contraseña incorrectos.','warn');redirect_to('login');}
  session_regenerate_id(true);$_SESSION['user']=['id'=>(int)$user['id'],'nombre'=>$user['nombre'],'email'=>$user['email'],'rol'=>$user['rol']];flash('Sesión iniciada correctamente.');redirect_to('home');}
 public function logout():void {csrf_verify();unset($_SESSION['user']);session_regenerate_id(true);flash('Sesión cerrada.');redirect_to('home');}
}
