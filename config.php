<?php
session_start();
$db=new PDO('sqlite:'.__DIR__.'/smartwork.db');   // pour MySQL : new PDO('mysql:host=localhost;dbname=smartwork;charset=utf8mb4','root','')
$db->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);
$db->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE,PDO::FETCH_ASSOC);
$db->exec("CREATE TABLE IF NOT EXISTS users(id INTEGER PRIMARY KEY,login TEXT UNIQUE,mdp TEXT,role TEXT,emp_id INTEGER);
CREATE TABLE IF NOT EXISTS employes(id INTEGER PRIMARY KEY,nom TEXT,prenom TEXT,cin TEXT UNIQUE,poste TEXT,dep TEXT,tel TEXT,email TEXT,embauche TEXT,salaire REAL DEFAULT 0);
CREATE TABLE IF NOT EXISTS salaires(id INTEGER PRIMARY KEY,emp_id INTEGER,mois TEXT,base REAL,primes REAL,retenues REAL,paie TEXT,statut TEXT);
CREATE TABLE IF NOT EXISTS conges(id INTEGER PRIMARY KEY,emp_id INTEGER,type TEXT,debut TEXT,fin TEXT,jours INTEGER,motif TEXT,statut TEXT DEFAULT 'En attente');
CREATE TABLE IF NOT EXISTS absences(id INTEGER PRIMARY KEY,emp_id INTEGER,date TEXT,motif TEXT)");
if(!$db->query("SELECT COUNT(*) c FROM users")->fetch()['c']){
  $db->exec("INSERT INTO employes(nom,prenom,cin,poste,dep,salaire) VALUES('Demo','Employé','AB000000','Comptable','Finance',6000)");
  $s=$db->prepare("INSERT INTO users(login,mdp,role,emp_id) VALUES(?,?,?,?)");
  $s->execute(['rh',password_hash('rh123',PASSWORD_DEFAULT),'rh',null]);
  $s->execute(['employe',password_hash('emp123',PASSWORD_DEFAULT),'employe',1]);
}
function e($s){return htmlspecialchars((string)$s,ENT_QUOTES);}
function q($sql,$p=[]){global $db;$s=$db->prepare($sql);$s->execute($p);return $s;}
function csrf(){return $_SESSION['t']??=bin2hex(random_bytes(16));}
function tok(){return '<input type="hidden" name="t" value="'.csrf().'">';}
function d($s){return $s?implode('/',array_reverse(explode('-',$s))):'';}
function money($n){return number_format((float)$n,2,',',' ').' MAD';}
function tag($s){$c=['Payé'=>'t-ok','Accepté'=>'t-ok','Justifiée'=>'t-ok','Refusé'=>'t-ko','Non justifiée'=>'t-ko'][$s]??'t-wait';return "<span class='tag $c'>".e($s)."</span>";}
// Contrôle d'accès : $rh=true => réservé au profil RH
function need($rh=false){
  if(empty($_SESSION['u'])){header('Location: index.php');exit;}
  if($rh&&$_SESSION['u']['role']!=='rh'){header('Location: conges.php');exit;}
  if($_SERVER['REQUEST_METHOD']==='POST'&&!hash_equals(csrf(),$_POST['t']??'')){http_response_code(400);exit('Jeton de sécurité invalide.');}
}
