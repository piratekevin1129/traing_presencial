<?php 
//$base = 'https://dev.traing.co/presencial_v2/';
$base = 'http://localhost/traing_presencial/project/';
//$path = '/var/www/html/traing_presencial_v2/';
$path = '../../';

function exitPage(){
    global $base;
    //echo __DIR__;
    header("Location: ".$base."views/student/prelogin.php");
    exit();
}
function exitLogin(){
    global $base;
    header("Location: ".$base."views/admin/login.php");
    exit();
}
?>