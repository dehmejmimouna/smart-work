<?php $u=$_SESSION['u'];$rh=$u['role']==='rh';$nav=['employes'=>'Employés','salaires'=>'Salaires','conges'=>'Congés','absences'=>'Absences'];?>
<!DOCTYPE html><html lang="fr"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>SmartWork</title><link rel="stylesheet" href="style.css"></head><body><div class="app"><aside><h1>SmartWork</h1>
<?php foreach($nav as $k=>$l) if($rh||$k==='conges') echo "<a href='$k.php' class='".($page===$k?'on':'')."'>$l</a>";?>
<div class="me"><?=e($u['login'])?><form method="post" action="logout.php"><button>Se déconnecter</button></form></div></aside><main>
