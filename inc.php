<?php
session_start();
const DBC=['127.0.0.1','mundo_arcoiris','root',''];
function db(){static $p;if(!$p)$p=new PDO('mysql:host='.DBC[0].';dbname='.DBC[1].';charset=utf8mb4',DBC[2],DBC[3],[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC]);return $p;}
function e($s){return htmlspecialchars((string)$s,ENT_QUOTES,'UTF-8');}
function auth(){if(empty($_SESSION['u'])){header('Location: index.php');exit;}}
function csrf(){return $_SESSION['t']??($_SESSION['t']=bin2hex(random_bytes(16)));}
function check(){if(!hash_equals(csrf(),$_POST['t']??''))die('Sesión inválida, recarga la página.');}
function flash($m=null,$k='ok'){if($m!==null){$_SESSION['f']=[$m,$k];return;}$f=$_SESSION['f']??null;unset($_SESSION['f']);return $f;}
function top($t,$a){$u=$_SESSION['u'];$f=flash();
$nav=['dashboard'=>['Panel','◐'],'productos'=>['Productos','✎'],'movimientos'=>['Movimientos','⇅'],'reportes'=>['Reportes','▤']];
echo '<!doctype html><html lang="es"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>'.e($t).' | Mundo de Arcoíris</title><link rel="stylesheet" href="assets/style.css"></head><body><aside><div class="brand"><div class="pencils"><i></i><i></i><i></i><i></i><i></i><i></i></div><b>Mundo de Arcoíris</b><small>Control de inventario</small></div><nav>';
foreach($nav as $k=>[$l,$i])echo '<a href="'.$k.'.php" class="'.($a==$k?'on':'').'"><span>'.$i.'</span>'.$l.'</a>';
echo '</nav><div class="me"><b>'.e($u['nombre']).'</b><small>'.e($u['rol']).'</small><a href="logout.php">Cerrar sesión</a></div></aside><main><h1>'.e($t).'</h1>';
if($f)echo '<div class="flash '.$f[1].'">'.e($f[0]).'</div>';}
function bottom(){echo '</main></body></html>';}
$COL=['#ef476f','#f78c3b','#f2c230','#3fb97a','#2ea8d8','#6c5ce7','#b24fd6'];
function colorCat($c){global $COL;return $COL[crc32($c)%7];}
