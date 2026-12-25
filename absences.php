<?php require 'config.php';need(true);$page='absences';
if($_SERVER['REQUEST_METHOD']==='POST'&&(int)$_POST['emp_id']&&$_POST['date']){
  q("INSERT INTO absences(emp_id,date,motif) VALUES(?,?,?)",[(int)$_POST['emp_id'],$_POST['date'],$_POST['motif']==='Justifiée'?'Justifiée':'Non justifiée']);
  header('Location: absences.php');exit;
}
include 'header.php';
$emps=q("SELECT * FROM employes ORDER BY nom")->fetchAll();
$l=q("SELECT a.*,e.nom,e.prenom FROM absences a JOIN employes e ON e.id=a.emp_id ORDER BY a.date DESC")->fetchAll();?>
<div class="head"><h2>Gestion des absences</h2></div>
<form method="post" class="card inline"><?=tok()?>
<div><label for="emp_id">Employé</label><select id="emp_id" name="emp_id"><?php foreach($emps as $x)echo "<option value='{$x['id']}'>".e($x['prenom'].' '.$x['nom'])."</option>";?></select></div>
<div><label for="date">Date</label><input id="date" name="date" type="date" value="<?=date('Y-m-d')?>" required></div>
<div><label for="motif">Motif</label><select id="motif" name="motif"><option>Justifiée</option><option>Non justifiée</option></select></div>
<button class="btn p">Enregistrer</button></form>
<h3>Historique des absences</h3>
<div class="card"><table><thead><tr><th>Employé</th><th>Date</th><th>Motif</th></tr></thead><tbody>
<?php foreach($l as $r):?><tr><td><?=e($r['prenom'].' '.$r['nom'])?></td><td><?=d($r['date'])?></td><td><?=tag($r['motif'])?></td></tr><?php endforeach;if(!$l)echo '<tr><td colspan="3">Aucune absence enregistrée.</td></tr>';?></tbody></table></div>
<?php include 'footer.php';
