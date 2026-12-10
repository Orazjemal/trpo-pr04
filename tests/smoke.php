<?php
declare(strict_types=1);
$root=dirname(__DIR__);
function check(bool $value,string $message):void{if(!$value)throw new RuntimeException($message);echo "OK $message\n";}
require $root.'/src/functions.php';
check(count(loadEmployees($root.'/data/employees.csv'))===5,'CSV');
foreach(readJson($root.'/data/form_cases.json') as $case){$input=array_merge(['email'=>'ivan@example.test','department'=>'Разработка'],$case);check((validateInput($input)===[])===$case['valid'],$case['case']);}
check(e('<script>')==='&lt;script&gt;','escape');
