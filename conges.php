<?php require 'config.php';need();$page='conges';$u=$_SESSION['u'];$rh=$u['role']==='rh';$err='';
function solde($id){return 22-(int)q("SELECT COALESCE(SUM(jours),0) s FROM conges WHERE emp_id=? AND type='Annuel' AND statut='Accepté'",[$id])->fetch()['s'];}
if($_SERVER['REQUEST_METHOD']==='POST'){
  if(isset($_POST['dec'])){
    if($rh)q("UPDATE conges SET statut=? WHERE id=?",[$_POST['dec']==='ok'?'Accepté':'Refusé',(int)$_POST['id']]);
    header('Location: conges.php');exit;
  }
  $emp=$rh?(int)$_POST['emp_id']:(int)$u['emp_id'];$t=$_POST['type'];
  $j=(int)round((strtotime($_POST['fin'])-strtotime($_POST['debut']))/86400)+1;
  if(!$emp||!$_POST['debut']||!$_POST['fin']||!in_array($t,['Annuel','Maladie','Sans solde','Autre']))$err='Choisissez un employé, un type et les deux dates.';
  elseif($j<1)$err='La date de fin doit être après la date de début.';
  elseif($t==='Annuel'&&$j>solde($emp))$err='Le nombre de jours dépasse le solde restant.';
  else{q("INSERT INTO conges(emp_id,type,debut,fin,jours,motif) VALUES(?,?,?,?,?,?)",[$emp,$t,$_POST['debut'],$_POST['fin'],$j,trim($_POST['motif'])]);header('Location: conges.php');exit;}
}
include 'header.php';
if(isset($_GET['form'])){
  $emps=$rh?q("SELECT * FROM employes ORDER BY nom")->fetchAll():q("SELECT * FROM employes WHERE id=?",[$u['emp_id']])->fetchAll();?>
  <div class="head"><div><div class="crumb"><a href="conges.php">Congés</a> › Demander un congé</div><h2>Demander un congé</h2><p class="sub">L’employé soumet sa demande, le responsable la valide.</p></div></div>
  <form method="post" class="card form"><?=tok()?><div class="grid">
  <div><label for="emp_id">Employé</label><select id="emp_id" name="emp_id"><?php foreach($emps as $x)echo "<option value='{$x['id']}' data-solde='".solde($x['id'])."'>".e($x['prenom'].' '.$x['nom'])."</option>";?></select></div>
  <div><label for="type">Type de congé</label><select id="type" name="type"><option>Annuel</option><option>Maladie</option><option>Sans solde</option><option>Autre</option></select></div>
  <div><label for="debut">Date de début</label><input id="debut" name="debut" type="date" required></div>
  <div><label for="fin">Date de fin</label><input id="fin" name="fin" type="date" required></div>
  <div><label for="jours">Nombre de jours</label><input id="jours" readonly value="0"></div>
  <div><label for="solde">Solde restant</label><input id="solde" readonly value="0 jours"></div>
  <div class="full"><label for="motif">Motif</label><textarea id="motif" name="motif" rows="3" placeholder="Motif de la demande (facultatif)"></textarea></div></div>
  <div class="err"><?=e($err)?></div><div class="actions"><a class="btn" href="conges.php">Annuler</a><button class="btn p">Envoyer la demande</button></div></form>
<?php }else{
  $l=q("SELECT c.*,e.nom,e.prenom FROM conges c JOIN employes e ON e.id=c.emp_id".($rh?'':' WHERE c.emp_id='.(int)$u['emp_id'])." ORDER BY c.debut DESC")->fetchAll();?>
  <div class="head"><h2>Gestion des congés</h2><a class="btn o" href="?form=1">+ Demander un congé</a></div>
  <div class="card"><table><thead><tr><th>Employé</th><th>Période</th><th>Type</th><th>Statut / Décision</th></tr></thead><tbody>
  <?php foreach($l as $r):?><tr><td><?=e($r['prenom'].' '.$r['nom'])?></td><td><?=d($r['debut'])?> – <?=d($r['fin'])?></td><td><?=e($r['type'])?></td><td><?=tag($r['statut'])?>
  <?php if($rh&&$r['statut']==='En attente'):?><form class="in" method="post"><?=tok()?><input type="hidden" name="id" value="<?=$r['id']?>"><button class="btn s a" name="dec" value="ok">Accepter</button><button class="btn s r" name="dec" value="no">Refuser</button></form><?php endif;?></td></tr>
  <?php endforeach;if(!$l)echo '<tr><td colspan="4">Aucune demande de congé.</td></tr>';?></tbody></table></div>
<?php } include 'footer.php';
