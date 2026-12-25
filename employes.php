<?php require 'config.php';need(true);$page='employes';
$F=['nom','prenom','cin','poste','dep','tel','email','embauche','salaire'];$err='';
if($_SERVER['REQUEST_METHOD']==='POST'){
  if(isset($_POST['del'])){
    foreach(['salaires','conges','absences'] as $t)q("DELETE FROM $t WHERE emp_id=?",[$_POST['del']]);
    q("DELETE FROM employes WHERE id=?",[$_POST['del']]);header('Location: employes.php');exit;
  }
  $d=[];foreach($F as $f)$d[$f]=trim($_POST[$f]??'');
  if(!$d['nom']||!$d['prenom']||!$d['cin']||!$d['poste']||!$d['dep'])$err='Nom, prénom, CIN, poste et département sont obligatoires.';
  elseif($d['email']&&!filter_var($d['email'],FILTER_VALIDATE_EMAIL))$err='L’adresse e-mail n’est pas valide.';
  else try{
    $id=(int)($_POST['id']??0);
    if($id)q("UPDATE employes SET ".implode(',',array_map(fn($f)=>"$f=?",$F))." WHERE id=?",[...array_values($d),$id]);
    else q("INSERT INTO employes(".implode(',',$F).") VALUES(".implode(',',array_fill(0,count($F),'?')).")",array_values($d));
    header('Location: employes.php');exit;
  }catch(PDOException $x){$err='Ce CIN existe déjà.';}
}
include 'header.php';
if(isset($_GET['form'])){
  $id=(int)($_GET['id']??0);$r=$_POST?:($id?q("SELECT * FROM employes WHERE id=?",[$id])->fetch():[]);
  $L=['nom'=>['Nom','text'],'prenom'=>['Prénom','text'],'cin'=>['CIN','text'],'poste'=>['Poste','text'],'dep'=>['Département','text'],'tel'=>['Téléphone','tel'],'email'=>['E-mail','email'],'embauche'=>['Date d’embauche','date'],'salaire'=>['Salaire de base','number']];?>
  <div class="head"><div><div class="crumb"><a href="employes.php">Employés</a> › <?=$id?'Modifier':'Ajouter'?> un employé</div><h2><?=$id?'Modifier':'Ajouter'?> un employé</h2></div></div>
  <form method="post" class="card form"><?=tok()?><input type="hidden" name="id" value="<?=$id?>"><div class="grid">
  <?php foreach($L as $k=>[$l,$t]):?><div><label for="<?=$k?>"><?=$l?></label><input id="<?=$k?>" name="<?=$k?>" type="<?=$t?>" <?=$t==='number'?'min="0" step="0.01"':''?> value="<?=e($r[$k]??'')?>"></div><?php endforeach;?></div>
  <div class="err"><?=e($err)?></div><div class="actions"><a class="btn" href="employes.php">Annuler</a><button class="btn p">Enregistrer l’employé</button></div></form>
<?php }else{ $l=q("SELECT * FROM employes ORDER BY nom,prenom")->fetchAll();?>
  <div class="head"><h2>Gestion des employés</h2><a class="btn p" href="?form=1">+ Ajouter un employé</a></div>
  <input class="search" data-filter placeholder="Rechercher un employé…">
  <div class="card"><table><thead><tr><th>Nom</th><th>Poste</th><th>Département</th><th>Actions</th></tr></thead><tbody>
  <?php foreach($l as $r):?><tr><td><?=e($r['nom'].' '.$r['prenom'])?></td><td><?=e($r['poste'])?></td><td><?=e($r['dep'])?></td><td>
  <button class="btn s c" onclick="this.closest('tr').nextElementSibling.hidden^=1">Consulter</button><a class="btn s m" href="?form=1&id=<?=$r['id']?>">Modifier</a>
  <form class="in" method="post" onsubmit="return confirm('Supprimer cet employé et ses données ?')"><?=tok()?><button class="btn s d" name="del" value="<?=$r['id']?>">Supprimer</button></form></td></tr>
  <tr class="det" hidden><td colspan="4"><dl><?php foreach(['CIN'=>$r['cin'],'Téléphone'=>$r['tel'],'E-mail'=>$r['email'],'Embauche'=>d($r['embauche']),'Salaire de base'=>money($r['salaire'])] as $a=>$b):?><div><dt><?=$a?></dt><dd><?=e($b)?></dd></div><?php endforeach;?></dl></td></tr>
  <?php endforeach;if(!$l)echo '<tr><td colspan="4">Aucun employé. Cliquez sur « Ajouter un employé ».</td></tr>';?></tbody></table></div>
<?php } include 'footer.php';
