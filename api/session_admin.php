<?php 
session_start();

$valid_session = false;

if(
    isset($_SESSION['user_id'])&&
    isset($_SESSION['role'])&&
    isset($_SESSION['document'])
){
    $valid_session = true;
}
?>