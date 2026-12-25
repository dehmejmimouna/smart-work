const $=id=>document.getElementById(id);
// Recherche instantanée dans les tableaux
document.querySelectorAll('[data-filter]').forEach(i=>i.oninput=()=>{const v=i.value.toLowerCase();
  document.querySelectorAll('tbody tr:not(.det)').forEach(r=>r.hidden=!r.textContent.toLowerCase().includes(v))});
// Net à payer = base + primes - retenues
function net(){$('net').value=(+$('base').value||0)+(+$('primes').value||0)-(+$('retenues').value||0)}
['base','primes','retenues'].forEach(i=>$(i)&&($(i).oninput=net));
// Nombre de jours du congé
function jours(){const d=new Date($('fin').value)-new Date($('debut').value);$('jours').value=isNaN(d)||d<0?0:Math.round(d/864e5)+1}
['debut','fin'].forEach(i=>$(i)&&($(i).onchange=jours));
// Solde restant / salaire de base selon l'employé choisi
const se=$('emp_id');
if(se)se.onchange=se.onfocus=function(){const o=se.selectedOptions[0]||{dataset:{}};
  if($('solde'))$('solde').value=(o.dataset.solde??0)+' jours';
  if($('base')&&o.dataset.salaire){$('base').value=o.dataset.salaire;net()}};
if(se&&se.onchange)se.onchange();
