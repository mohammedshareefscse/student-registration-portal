<?php
require __DIR__.'/includes/validation.php';
if($_SERVER['REQUEST_METHOD']!=='POST'){
 header('Location: ./'); exit;
}
if(!is_string($_POST['token']??null) || !hash_equals($_SESSION['token'],$_POST['token'])){
 http_response_code(403);
 $errors=['token'=>'This form has expired or was already submitted. Review the current application before submitting again.'];
}elseif(isset($_POST['fresh'])){
 $_SESSION=[];
 session_regenerate_id(true);
 header('Location: ./',true,303); exit;
}else{
 [$data,$errors]=validate($_POST);
 if($errors) http_response_code(422);
 else{
   // Rotate the token after success to reject replayed submissions.
   session_regenerate_id(true);
   $_SESSION=['data'=>$data,'token'=>bin2hex(random_bytes(32))];
   $receipt='REG-'.date('Y').'-'.strtoupper(bin2hex(random_bytes(5)));
 }
}
require __DIR__.'/index.php';
