<?php
require('../env.php');

$teachers_file = file_get_contents('../../data/db/teachers.json');
$teachers_file_data = json_decode($teachers_file,true);

session_start();

if(isset($_GET['action'])){
    $action = $_GET['action'];

    if($action=='login'){
        if(
            isset($_POST['usuario'])&&
            isset($_POST['password'])
        ){
            $usuario = (string)base64_decode($_POST['usuario']);
            $password = (string)base64_decode($_POST['password']);
            
            if($usuario=='admin'&&$password=='123'){
                $_SESSION['user_id'] = 'admin';
                $_SESSION['role'] = 'admin';
                $_SESSION['document'] = 'admin';
                $_SESSION['user'] = 'Admin';
                exit('{"status":"success","data":""}');
            } else {
                //mirar si es facilitador
                $teachers_docs = array_column($teachers_file_data, 'documento');
                $teachers_ind = array_search($usuario,$teachers_docs);

                if($teachers_ind!==false){
                    $teacher_data = $teachers_file_data[$teachers_ind];
                    if($password==$teacher_data['documento']){
                        $_SESSION['user_id'] = $teacher_data['id'];
                        $_SESSION['role'] = 'facilitador';
                        $_SESSION['document'] = $teacher_data['documento'];
                        $_SESSION['user'] = $teacher_data['nombre'];
                        exit('{"status":"success","data":""}');
                    }else{
                        exit('{"status":"error","data":"facilitador con datos incorrectos"}');
                    }
                }else{
                    exit('{"status":"error","data":"usuario o password incorrectos"}');
                }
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