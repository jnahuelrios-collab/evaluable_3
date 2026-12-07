<?php
declare(strict_types=1);
function h(mixed $v):string {return htmlspecialchars((string)$v,ENT_QUOTES|ENT_SUBSTITUTE,'UTF-8');}
function base_url():string { $d=str_replace('\\','/',dirname($_SERVER['SCRIPT_NAME']??'/index.php'));return $d==='/'?'':rtrim($d,'/'); }
function link_to(string $route='home',array $params=[]):string {return base_url().'/index.php?'.http_build_query(array_merge(['route'=>$route],$params));}
function asset(string $path):string {return base_url().'/assets/'.ltrim($path,'/');}
function redirect_to(string $route='home'):never {header('Location: '.link_to($route));exit;}
function render(string $view,array $data=[]):void {extract($data, EXTR_SKIP);$viewFile=__DIR__.'/Views/'.$view.'.php'; if(!is_file($viewFile))throw new RuntimeException('Falta vista: '.$view);require __DIR__.'/Views/layout.php';}
function flash(string $msg,string $type='ok'):void {$_SESSION['flash']=['text'=>$msg,'type'=>$type];}
function csrf_token():string {return $_SESSION['csrf']??=bin2hex(random_bytes(24));}
function csrf_field():string {return '<input type="hidden" name="csrf" value="'.h(csrf_token()).'">';}
function csrf_verify():void {if(!hash_equals(csrf_token(),(string)($_POST['csrf']??''))) {http_response_code(419);exit('Solicitud no válida (CSRF).');}}
function current_user():?array {return $_SESSION['user']??null;}
function require_user():array {if(!$u=current_user()){flash('Inicia sesión para continuar.','warn');redirect_to('login');}return $u;}
function require_admin():array {$u=require_user();if($u['rol']!=='admin'){http_response_code(403);render('error',['pageTitle'=>'Acceso denegado','errorMessage'=>'No tienes permisos de administración.']);exit;}return $u;}
function euro(float $value):string {return number_format($value,2,',','.').' €';}
