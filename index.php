<?php require 'config.php';
if(!empty($_SESSION['u'])){header('Location: '.($_SESSION['u']['role']==='rh'?'employes.php':'conges.php'));exit;}
$err='';
if($_SERVER['REQUEST_METHOD']==='POST'){
  $r=q("SELECT * FROM users WHERE login=?",[trim($_POST['login']??'')])->fetch();
  if($r&&password_verify($_POST['mdp']??'',$r['mdp'])){
    session_regenerate_id(true);
    $_SESSION['u']=['id'=>$r['id'],'login'=>$r['login'],'role'=>$r['role'],'emp_id'=>$r['emp_id']];
    header('Location: index.php');exit;
  }
  $err='Identifiant ou mot de passe incorrect.';
}?>
<!DOCTYPE html><html lang="fr"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>SmartWork – Connexion</title><link rel="stylesheet" href="style.css"></head><body>
<form class="login" method="post"><h2>SmartWork</h2><p class="sub">Connectez-vous pour accéder à la gestion RH.</p>
<label for="login">Identifiant</label><input id="login" name="login" required autofocus><br><br>
<label for="mdp">Mot de passe</label><input id="mdp" name="mdp" type="password" required>
<div class="err"><?=e($err)?></div><button class="btn p" style="width:100%">Se connecter</button>
<p class="sub">Démo : rh / rh123 · employe / emp123</p></form></body></html>
