<?php
if(session_status()===PHP_SESSION_NONE) session_start();
function e($v):string{return htmlspecialchars((string)($v??''),ENT_QUOTES,'UTF-8');}
function app_url($p=''):string{return '/SkillBridge/'.ltrim($p,'/');}
function require_login():void{if(empty($_SESSION['user_id'])){header('Location: '.app_url('auth/login.php'));exit;}}
function require_role(string $r):void{require_login();if(($_SESSION['user_role']??'')!==$r){http_response_code(403);exit('Access denied');}}
function csrf_token():string{if(empty($_SESSION['csrf_token']))$_SESSION['csrf_token']=bin2hex(random_bytes(32));return $_SESSION['csrf_token'];}
function verify_csrf():void{if($_SERVER['REQUEST_METHOD']==='POST'&&!hash_equals($_SESSION['csrf_token']??'',$_POST['csrf_token']??'')){http_response_code(419);exit('Invalid form token');}}
function redirect_dashboard():void{$r=$_SESSION['user_role']??'';$p=['student'=>'student/dashboard.php','client'=>'client/dashboard.php','admin'=>'admin/dashboard.php'][$r]??'';header('Location: '.app_url($p));exit;}
