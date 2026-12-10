<?php
require_once __DIR__.'/../src/functions.php';
ini_set('display_errors',getenv('APP_ENV')==='local'?'1':'0');
$errors=[];$values=[];$success=false;$employees=[];$loadError='';
$version='1.0';$limit=60;$isTraining=true;
try { $employees=loadEmployees(__DIR__.'/../data/employees.csv'); } catch(Throwable $ex){$loadError='Не удалось загрузить сотрудников';}
if($_SERVER['REQUEST_METHOD']==='POST') {
    foreach(['name','email','department','experience'] as $key) $values[$key]=field($_POST,$key);
    $errors=validateInput($values); $success=!$errors;
}
$department=field($_GET,'department');
$departments=array_unique(array_column($employees,'department'));
if($department!=='') $employees=array_values(array_filter($employees,fn($row)=>$row['department']===$department));
?><!doctype html><html lang="ru"><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Заявка сотрудника</title><link rel="stylesheet" href="style.css">
<header><strong>Команда / Практическая 4</strong><p>Версия <?=e($version)?> · <?=e(date('d.m.Y'))?> · <?= $isTraining?'Учебный режим':''?></p></header><main><h1>Заявка сотрудника</h1><p>Заполните данные сотрудника. Допустимый стаж: 0–<?=e($limit)?> лет.</p>
<?php if($loadError):?><p class="error"><?=e($loadError)?></p><?php endif?>
<?php if($success):?><p class="success">Заявка принята: <?=e($values['name'])?>, <?=e($values['email'])?>, <?=e($values['department'])?>, стаж <?=e($values['experience'])?>. В этой работе данные формы не сохраняются в CSV.</p><?php endif?>
<section><form method="post"><div class="grid"><?php foreach(['name'=>'ФИО','email'=>'Email','department'=>'Отдел','experience'=>'Стаж, лет'] as $key=>$label):?><label><?=e($label)?><input name="<?=e($key)?>" value="<?=e($values[$key]??'')?>" <?= $key==='experience'?'type="number" min="0" max="60"':($key==='email'?'type="email"':'maxlength="100"')?> required><?php if(isset($errors[$key])):?><span class="error"><?=e($errors[$key])?></span><?php endif?></label><?php endforeach?></div><button>Отправить</button></form></section>
<section><h2>Сотрудники</h2><form method="get"><label>Отдел<select name="department"><option value="">Все</option><?php foreach($departments as $item):?><option <?= $item===$department?'selected':''?>><?=e($item)?></option><?php endforeach?></select></label><button>Фильтровать</button></form><div class="scroll"><table><tr><th>ФИО</th><th>Email</th><th>Отдел</th><th>Стаж</th></tr><?php foreach($employees as $row):?><tr><td><?=e($row['name'])?></td><td><?=e($row['email'])?></td><td><?=e($row['department'])?></td><td><?=e($row['experience'])?></td></tr><?php endforeach?></table></div><?php if(!$employees):?><p>Сотрудники не найдены</p><?php endif?></section></main></html>
