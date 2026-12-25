<?php require 'config.php';need(true);$page='salaires';$err='';
$M=['Janvier','Février','Mars','Avril','Mai','Juin','Juillet','Août','Septembre','Octobre','Novembre','Décembre'];
if($_SERVER['REQUEST_METHOD']==='POST'){
  if(isset($_POST['payer'])){q("UPDATE salaires SET statut='Payé' WHERE id=?",[(int)$_POST['payer']]);header('Location: salaires.php');exit;}
  $emp=(int)$_POST['emp_id'];$base=(float)$_POST['base'];$pr=(float)$_POST['primes'];$re=(float)$_POST['retenues'];
  if(!$emp||!trim($_POST['mois'])||$base<=0)$err='Choisissez un employé, un mois et un salaire de base.';
  elseif($base+$pr-$re<0)$err='Le net à payer ne peut pas être négatif.';
  else{q("INSERT INTO salaires(emp_id,mois,base,primes,retenues,paie,statut) VALUES(?,?,?,?,?,?,?)",[$emp,trim($_POST['mois']),$base,$pr,$re,$_POST['paie'],$_POST['statut']==='Payé'?'Payé':'En attente']);header('Location: salaires.php?ok=1');exit;}
}
include 'header.php';
if(isset($_GET['form'])){$emps=q("SELECT * FROM employes ORDER BY nom")->fetchAll();?>
  <div class="head"><div><div class="crumb"><a href="salaires.php">Salaires</a> › Enregistrer un salaire</div><h2>Enregistrer un salaire</h2><p class="sub">Saisissez le salaire mensuel d’un employé.</p></div></div>
  <form method="post" class="card form"><?=tok()?><div class="grid">
  <div><label for="emp_id">Employé</label><select id="emp_id" name="emp_id"><option value="">Choisir un employé</option><?php foreach($emps as $x)echo "<option value='{$x['id']}' data-salaire='{$x['salaire']}'>".e($x['prenom'].' '.$x['nom'])."</option>";?></select></div>
  <div><label for="mois">Mois</label><input id="mois" name="mois" value="<?=$M[date('n')-1].' '.date('Y')?>"></div>
  <div><label for="base">Salaire de base</label><input id="base" name="base" type="number" min="0" step="0.01"></div>
  <div><label for="primes">Primes</label><input id="primes" name="primes" type="number" min="0" step="0.01" value="0"></div>
  <div><label for="retenues">Retenues</label><input id="retenues" name="retenues" type="number" min="0" step="0.01" value="0"></div>
  <div><label for="paie">Date de paiement</label><input id="paie" name="paie" type="date"></div>
  <div><label for="net">Net à payer</label><input id="net" readonly></div>
  <div><label for="statut">Statut</label><select id="statut" name="statut"><option>En attente</option><option>Payé</option></select></div></div>
  <div class="err"><?=e($err)?></div><div class="actions"><a class="btn" href="salaires.php">Annuler</a><button class="btn p">Enregistrer le salaire</button></div></form>
<?php }else{$l=q("SELECT s.*,e.nom,e.prenom FROM salaires s JOIN employes e ON e.id=s.emp_id ORDER BY s.id DESC")->fetchAll();?>
  <div class="head"><h2>Gestion des salaires</h2><a class="btn p" href="?form=1">+ Enregistrer un salaire</a></div>
  <?php if(isset($_GET['ok']))echo '<div class="msg">Salaire enregistré avec succès.</div>';?>
  <div class="card"><table><thead><tr><th>Employé</th><th>Mois</th><th>Montant net</th><th>Statut</th></tr></thead><tbody>
  <?php foreach($l as $r):?><tr><td><?=e($r['prenom'].' '.$r['nom'])?></td><td><?=e($r['mois'])?></td><td><?=money($r['base']+$r['primes']-$r['retenues'])?></td><td><?=tag($r['statut'])?>
  <?php if($r['statut']!=='Payé'):?><form class="in" method="post"><?=tok()?><button class="btn s a" name="payer" value="<?=$r['id']?>">Marquer payé</button></form><?php endif;?></td></tr>
  <?php endforeach;if(!$l)echo '<tr><td colspan="4">Aucun salaire enregistré.</td></tr>';?></tbody></table></div>
<?php } include 'footer.php';
