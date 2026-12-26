<?php
date_default_timezone_set('Asia/Kolkata');
ini_set('session.use_strict_mode','1');
session_start(['cookie_httponly'=>true,'cookie_samesite'=>'Lax',
 'cookie_secure'=>isset($_SERVER['HTTPS']) || getenv('RENDER')==='true']);
header('Cache-Control: no-store');
header('X-Frame-Options: DENY');
header('Referrer-Policy: no-referrer');
$_SESSION['token'] ??= bin2hex(random_bytes(32));
function e($s){ return htmlspecialchars((string)$s, ENT_QUOTES|ENT_SUBSTITUTE,'UTF-8'); }
function choices($s){ return explode('|',$s); }
$engineering=choices('Computer Science and Engineering|Artificial Intelligence and Machine Learning|Artificial Intelligence and Data Science|Information Science and Engineering|Electronics and Communication Engineering|Electrical and Electronics Engineering|Mechanical Engineering|Civil Engineering');
$courses=[
 'Bachelor of Engineering (B.E.)'=>$engineering,
 'Bachelor of Technology (B.Tech)'=>$engineering,
 'Bachelor of Computer Applications (BCA)'=>choices('General|Web Development|Data Analytics'),
 'Bachelor of Science (B.Sc)'=>choices('Physics|Chemistry|Mathematics|Computer Science'),
 'Bachelor of Commerce (B.Com)'=>choices('Accounting|Finance|Taxation'),
 'Bachelor of Business Administration (BBA)'=>choices('Marketing|Finance|Human Resources'),
 'Master of Computer Applications (MCA)'=>choices('Software Engineering|Cloud Computing|Data Science'),
 'Master of Technology (M.Tech)'=>array_merge($engineering,['Structural Engineering','VLSI Design'])];
$states=choices('Andaman and Nicobar Islands|Andhra Pradesh|Arunachal Pradesh|Assam|Bihar|Chandigarh|Chhattisgarh|Dadra and Nagar Haveli and Daman and Diu|Delhi|Goa|Gujarat|Haryana|Himachal Pradesh|Jammu and Kashmir|Jharkhand|Karnataka|Kerala|Ladakh|Lakshadweep|Madhya Pradesh|Maharashtra|Manipur|Meghalaya|Mizoram|Nagaland|Odisha|Puducherry|Punjab|Rajasthan|Sikkim|Tamil Nadu|Telangana|Tripura|Uttar Pradesh|Uttarakhand|West Bengal');
$declaration='I hereby declare that all the information provided in this application is true and correct to the best of my knowledge.';
// Shared field definitions keep the form, validation and receipt consistent.
$sections=[
'Personal Information'=>[
 'name'=>'Full Name','dob'=>'Date of Birth','age'=>'Age','gender'=>'Gender','nationality'=>'Nationality','blood'=>'Blood Group'],
'Contact Information'=>[
 'email'=>'Email Address','mobile'=>'Mobile Number','alternate'=>'Alternate Mobile Number','address'=>'Residential Address','city'=>'City','state'=>'State','pin'=>'PIN Code'],
'Academic Information'=>[
 'institution'=>'Institution Name','course'=>'Course Applying For','branch'=>'Branch or Specialization','qualification'=>'Previous Qualification','previous'=>'Previous Institution Name','year'=>'Year of Passing','result'=>'Result Type','marks'=>'Marks or CGPA'],
'Additional Information'=>['languages'=>'Languages Known','interests'=>'Areas of Interest','hobbies'=>'Hobbies','comments'=>'Additional Comments'],
'Declaration'=>['agree'=>'Declaration']];
$options=['gender'=>choices('Male|Female|Other|Prefer not to say'),'blood'=>choices('A+|A-|B+|B-|AB+|AB-|O+|O-'),
'state'=>$states,'course'=>array_keys($courses),'branch'=>[],
'qualification'=>choices('SSLC|PUC|Diploma|Undergraduate Degree'),'year'=>array_map('strval',range(date('Y'),1950)),
'result'=>['Percentage','CGPA'],'languages'=>choices('English|Kannada|Hindi|Tamil|Telugu|Malayalam|Other'),
'interests'=>choices('Artificial Intelligence|Machine Learning|Web Development|Cybersecurity|Cloud Computing|Data Science|Mobile Application Development|Other'),'agree'=>[$declaration]];
$multi=['languages','interests'];
$optional=['age','blood','alternate','languages','interests','hobbies','comments'];
$types=['dob'=>'date','email'=>'email','mobile'=>'tel','alternate'=>'tel','marks'=>'number'];
$patterns=['name'=>"[\\p{L}][\\p{L}\\p{M} .’'\\-]*",'mobile'=>'[6-9][0-9]{9}','alternate'=>'[6-9][0-9]{9}','pin'=>'[1-9][0-9]{5}'];
$limits=['mobile'=>10,'alternate'=>10,'pin'=>6,'address'=>500,'comments'=>500,'email'=>254];
$today=new DateTimeImmutable('today');
function validate($post){
 global $sections,$options,$courses,$optional,$multi,$patterns,$limits,$today;
 $data=$errors=[];
 foreach($sections as $fields) foreach($fields as $key=>$label){
   if($key==='age') continue;
   if(in_array($key,$multi)){
     $items=$post[$key]??[];
     $data[$key]=[];
     if(!is_array($items)){ $errors[$key]='Invalid selection.'; continue; }
     foreach($items as $item){
       if(in_array($item,$options[$key],true)) $data[$key][]=$item;
       else $errors[$key]='Choose only listed values.';
     }
     $data[$key]=array_unique($data[$key]);
     continue;
   }
   $raw=$post[$key]??'';
   $v=$data[$key]=is_string($raw)?trim($raw):'';
   if(!is_string($raw)) $errors[$key]='Invalid input.';
   if($v===''){
     if(!in_array($key,$optional)) $errors[$key]='This field is required.';
     continue;
   }
   if($key==='branch') $options['branch']=$courses[$data['course']]??[];
   if(isset($options[$key]) && !in_array($v,$options[$key],true)) $errors[$key]='Choose a listed option.';
   if(!preg_match('/^.{1,'.($limits[$key]??150).'}$/usD',$v)) $errors[$key]='Invalid or too long.';
   if(isset($patterns[$key]) && !preg_match('/^'.$patterns[$key].'$/uD',$v)) $errors[$key]="Check your $label.";
   if($key==='email' && !filter_var($v,FILTER_VALIDATE_EMAIL)) $errors[$key]='Enter a valid email.';
   if($key==='dob'){
     $birth=DateTimeImmutable::createFromFormat('!Y-m-d',$v);
     if(!$birth || $birth->format('Y-m-d')!==$v || $birth>$today || $v<'0001-01-01') $errors[$key]='Enter a valid birth date up to today.';
     else $data['age']=$birth->diff($today)->y;
   }
   if($key==='marks'){
     $max=$data['result']==='CGPA'?10:100;
     if(!preg_match('/^(?:[0-9]+(?:[.][0-9]+)?|[.][0-9]+)$/D',$v) || $v>$max) $errors[$key]="Enter a value from 0 to $max.";
   }
 }
 return [$data,$errors];
}
