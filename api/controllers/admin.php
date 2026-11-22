<?php
require('../env.php');

if(isset($_GET['action'])){
    $action = $_GET['action'];

    if($action=='login'){
        if(
            isset($_POST['usuario'])&&
            isset($_POST['password'])
        ){
            $usuario = base64_decode($_POST['usuario']);
            $password = base64_decode($_POST['password']);
            
            if($usuario=='admin'&&$password=='123'){
                exit('{"status":"success","data":""}');
            } else {
                exit('{"status":"error","data":"usuario o password incorrectos"}');
            }
        }else{
            exit('{"status":"error","data":"curso no definido"}');
        }
    }else{
        exit('{"status":"error","data":"action not found"}');
    }
}else{
    exit('{"status":"error","data":"action not defined"}');
}