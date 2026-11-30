<?php 
//$base = 'https://dev.traing.co/presencial_v2/';
$base = 'http://localhost/traing_presencial/project/';
//$path = '/var/www/html/traing_presencial_v2/';
$path = '../../';

function exitPage(){
    //echo __DIR__;
    header("Location: ../student/prelogin.php");
    exit();
}
?>