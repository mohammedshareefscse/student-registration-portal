<?php
require_once __DIR__.'/includes/validation.php';
$data ??= $_SESSION['data']??[];
$errors ??= [];
$options['branch']=$courses[$data['course']??'']??[];
$icons=['user','address-book','graduation-cap','list-check','file-signature'];
?>
<!doctype html>
<html lang="en"><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Student Registration Portal</title>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
<link rel="stylesheet" href="css/style.css"><link rel="stylesheet" href="css/responsive.css">
<link rel="stylesheet" href="css/print.css" media="print">
</head><body>
<header><nav><a class="brand" href="./"><i class="fa-solid fa-graduation-cap"></i> Student Registration Portal</a>
<a href="./">Home</a><a class="active" href="./#registration">Registration</a>
<button id="help"><i class="fa-regular fa-circle-question"></i> Help</button></nav></header>
<main>
<?php if(isset($receipt)): ?>
<section class="success">
<i class="fa-solid fa-check"></i>
<h1>Application Submitted Successfully!</h1>
<p>Your application details have been successfully processed. Please review your information below. You may print or save a copy for your reference.</p>
<strong><?=e($receipt)?></strong> &nbsp; <?=date('d M Y · h:i A')?> IST
</section>
<div class="actions"><button onclick="window.print()">Print Application</button>
<button id="pdf">Save as PDF</button><a href="./#registration">Edit Application</a>
<form method="post" action="submit.php"><input type="hidden" name="token" value="<?=$_SESSION['token']?>"><button class="primary" name="fresh" value="1">New Registration</button></form></div>
<?php foreach($sections as $title=>$fields): ?>
<table><caption><?=$title?></caption>
<?php foreach($fields as $key=>$label):
$value=$data[$key]??'';
if(is_array($value)) $value=implode(', ',$value);
if($value!=='' && in_array($key,['mobile','alternate'])) $value='+91 '.$value;
?>
<tr><th scope="row"><?=$label?></th><td><?= $value===''?'Not provided':e($value)?></td></tr>
<?php endforeach ?></table>
<?php endforeach ?>
<p class="signature">Applicant signature ____________________</p>
<?php else: ?>
<section class="hero">
<small>ONLINE ADMISSIONS &nbsp; / &nbsp; <?=date('Y')?></small>
<h1>Student Registration Form</h1>
<p>Complete your application by providing the required personal, academic and contact information.</p>
<img src="assets/images/campus.svg" alt="">
</section>
<form id="registration" method="POST" action="submit.php" novalidate>
<input type="hidden" name="token" value="<?=$_SESSION['token']?>">
<div class="status"><span>Fields marked with <b>*</b> are mandatory.</span>
<label>Form progress <progress max="100" value="0"></progress> <output>0%</output></label></div>
<?php if($errors): ?><p role="alert"><?=e($errors['token']??'Please correct the highlighted fields.')?></p><?php endif ?>
<?php $i=0; foreach($sections as $title=>$fields): ?>
<fieldset><legend><i class="fa-solid fa-<?=$icons[$i++]?>"></i><?=$title?></legend>
<div class="grid">
<?php foreach($fields as $key=>$label):
$v=$data[$key]??'';
$required=!in_array($key,$optional);
$type=$types[$key]??'text';
$many=in_array($key,$multi);
$group=$many||in_array($key,['gender','agree']);
$attrs='id="'.$key.'" name="'.$key.'" aria-describedby="'.$key.'Error" '.($required?'required':'');
?>
<div class="field <?=in_array($key,['address','comments','institution','hobbies'])||$many||$key==='agree'?'wide':''?>" data-key="<?=$key?>" data-label="<?=$label?>">
<div class="label" id="<?=$key?>Label"><label <?=!$group?'for="'.$key.'"':''?>><?=$label?></label><?=$required?' <b>*</b>':($key==='age'?'':' <em>(optional)</em>')?></div>
<?php if($group): ?>
<div class="choices" role="group" aria-labelledby="<?=$key?>Label" aria-describedby="<?=$key?>Error">
<?php foreach($options[$key] as $item): ?>
<label><input type="<?=$key==='gender'?'radio':'checkbox'?>" name="<?=$key.($many?'[]':'')?>" value="<?=e($item)?>" <?=in_array($item,(array)$v,true)?'checked':''?> <?=$required?'required':''?>> <?=e($item)?></label>
<?php endforeach ?></div>
<?php elseif(isset($options[$key])): ?>
<select <?=$attrs?>><option value="">Select <?=strtolower($label)?></option>
<?php foreach($options[$key] as $item): ?><option <?=$v===$item?'selected':''?>><?=e($item)?></option><?php endforeach ?></select>
<?php elseif(in_array($key,['address','comments'])): ?>
<textarea <?=$attrs?> maxlength="500" rows="3"><?=e($v)?></textarea>
<?php if($key==='comments'): ?><span id="count"></span><?php endif ?>
<?php else: ?>
<div class="control"><?php if($type==='tel'): ?><span>+91</span><?php endif ?>
<input <?=$attrs?> type="<?=$type?>" value="<?=e($v)?>" maxlength="<?=$limits[$key]??150?>"
placeholder="<?=e($key==='age'?'Auto-calculated':'Enter '.strtolower($label))?>"
<?=isset($patterns[$key])?'pattern="'.e($patterns[$key]).'"':''?>
<?=$key==='age'?'readonly':($key==='dob'?'max="'.date('Y-m-d').'"':($key==='marks'?'min="0" step="any"':($key==='pin'?'inputmode="numeric"':'')))?>></div>
<?php endif ?>
<div class="error" id="<?=$key?>Error" aria-live="polite"><?=e($errors[$key]??'')?></div>
</div>
<?php endforeach ?></div></fieldset>
<?php endforeach ?>
<div class="actions"><button type="button" id="reset">Reset Form</button><button type="button" id="preview">Preview Application</button><button class="primary">Submit Application <i class="fa-solid fa-arrow-right"></i></button></div>
</form>
<script>const courses=<?=json_encode($courses)?>;</script>
<?php endif ?>
<p class="notice">This is an academic demonstration application. Please use sample information only.</p>
</main>
<footer><strong>Student Registration Portal</strong><p>Online Student Application and Registration System</p>
Developed by Mohammed Shareef S · USN: 1BI25CS416<br>Computer Science and Engineering · Bangalore Institute of Technology
<p>© <?=date('Y')?> Mohammed Shareef S · Academic demonstration project.</p></footer>
<dialog aria-labelledby="heading"><h2 id="heading"></h2><div id="content"></div><form method="dialog"><button class="primary">Close</button></form></dialog>
<script src="js/jquery.min.js"></script><script src="js/script.js"></script></body></html>
