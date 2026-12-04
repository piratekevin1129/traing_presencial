<?php
require('../env.php');

$tipos_trabajador = array(
    'e'=>'Estudiante',
    'c'=>'Contratista'
);

$tipos_documento = array(
    'cc'=>'Cédula de ciudadanía',
    'ce'=>'Cédula extranjera'
);

$users_file = file_get_contents('../../data/db/users.json');
$users_file_data = json_decode($users_file,true);

$courses_file = file_get_contents('../../data/db/courses.json');
$courses_file_data = json_decode($courses_file,true);

$courses_users_file = file_get_contents('../../data/db/courses_users.json');
$courses_users_file_data = json_decode($courses_users_file,true);


if(isset($_GET['action'])){
    $action = $_GET['action'];

    if($action=='getUsersByCourse'){
        $course_id = (int)$_POST['courseid'];
        $usuarios = array();
        foreach($courses_users_file_data as $cu){
            if($cu['id']==$course_id){
                $course_users = $cu['users'];
                foreach($course_users as $cu2){
                    $indx = array_search($cu2['id'], array_column($users_file_data,'id'));
                    if ($indx !== false) {
                        $user_data = $users_file_data[$indx];
                        array_push($usuarios,array(
                            'tipou'=>$tipos_trabajador[$user_data['tipou']],
                            'nombre'=>$user_data['nombre'],
                            'apellido'=>$user_data['apellido'],
                            'documento'=>$user_data['documento'],
                            'ciudad'=>$user_data['ciudad'],
                            'empresa'=>$user_data['empresa'],
                            'correo'=>$user_data['correo'],
                            'estado'=>$cu2['status']
                        ));
                    }
                }
                break;
            }
        }
        
        exit('{"status":"success","data":'.json_encode($usuarios).'}');
    }else if($action=='getCoursesByUser'){
        $user_id = (int)$_POST['userid'];
        $courses = array();
        foreach($courses_users_file_data as $cu){
            foreach($cu['users'] as $cu_u){
                if($cu_u['id']==$user_id){
                    array_push($courses,array(
                        'id'=>$cu['id'],
                        'nombre'=>'',
                        'status'=>$cu_u['status'],
                        'horaentrada'=>$cu_u['horaentrada'],
                        'horasalida'=>$cu_u['horasalida']
                    ));
                    break;
                }
            }
        }

        foreach($courses as $indx => $c){
            foreach($courses_file_data as $cfd){
                if($c['id']==$cfd['id']){
                    $courses[$indx]['nombre'] = $cfd['nombre'];
                }
            }
        }

        exit('{"status":"success","data":'.json_encode($courses).'}');
    }else if($action=='saveCoursesUsers'){
        $datos = json_decode($_POST['datos'],true);

        foreach($datos as $d){
            //mirar si ya existe el curso, ya que esta funcion la usaran varias vistas
            $curso_indx = -1;
            foreach($courses_users_file_data as $cu_ind => $cu){
                if($cu['id']==$d['id']){
                    $curso_indx = $cu_ind;
                    break;
                }
            }
            
            $users = array();
            $date = new DateTime('now', new DateTimeZone('America/Bogota'));
            $fecha = $date->format('Y-m-d H:i:s');

            if($curso_indx==-1){
                foreach($d['users'] as $du){
                    array_push($users,array(
                        'id'=>(int)$du,
                        'status'=>0,
                        'horaregistro'=>$fecha,
                        'horaentrada'=>"",
                        'horasalida'=>""
                    ));
                }

                array_push($courses_users_file_data,array(
                    'id'=>$d['id'],
                    'users'=>$users
                ));
            }else{
                $users = $courses_users_file_data[$curso_indx]['users'];
                foreach($d['users'] as $du){
                    array_push($users,array(
                        'id'=>(int)$du,
                        'status'=>0,
                        'horaregistro'=>$fecha,
                        'horaentrada'=>"",
                        'horasalida'=>""
                    ));
                }
                $courses_users_file_data[$curso_indx]['users'] = $users;
            }
        }

        $courses_users_file_txt = json_encode($courses_users_file_data);
        if(file_put_contents($path.'data/db/courses_users.json',$courses_users_file_txt)){
            //guardar los estudiantes
            exit('{"status":"success","data":""}');
        }else{
            exit('{"status":"error","data":"error guardando el curso"}');
        }
    }else if($action=='updateCourseUsers'){
        $datos = json_decode($_POST['datos'],true);

        if(count($datos)>0){
            $courses_users_ids = array_column($courses_users_file_data, 'id');
            $courses_users_ind = array_search((int)$datos[0]['id'], $courses_users_ids);

            if ($courses_users_ind !== false) {
                $users = array();
                foreach($datos[0]['users'] as $du){
                    $date = new DateTime('now', new DateTimeZone('America/Bogota'));
                    $fecha = $date->format('Y-m-d H:i:s');

                    array_push($users,array(
                        'id'=>(int)$du,
                        'status'=>0,
                        'horaregistro'=>$fecha,
                        'horaentrada'=>"",
                        'horasalida'=>""
                    ));
                }
    
                $courses_users_file_data[$courses_users_ind]['users'] = $users;

                $courses_users_file_txt = json_encode($courses_users_file_data);
                if(file_put_contents($path.'data/db/courses_users.json',$courses_users_file_txt)){
                    //guardar los estudiantes
                    exit('{"status":"success","data":""}');
                }else{
                    exit('{"status":"error","data":"error actualizando el curso y los usuarios"}');
                }
            }else{
                exit('{"status":"error","data":"No se encontró la tabla de usuarios con este curso"}');
            }
        }else{
            exit('{"status":"error","data":"No cargaron los datos de los usuarios de este curso"}');
        }
    }else if($action=='updateCoursesUser'){
        $datos = json_decode($_POST['datos'],true);

        foreach($datos as $d){
            //mirar si ya existe el curso, ya que esta funcion la usaran varias vistas
            $curso_indx = -1;
            foreach($courses_users_file_data as $cu_ind => $cu){
                if($cu['id']==$d['id']){
                    $curso_indx = $cu_ind;
                    break;
                }
            }
            
            $users = array();
            $date = new DateTime('now', new DateTimeZone('America/Bogota'));
            $fecha = $date->format('Y-m-d H:i:s');

            if($curso_indx==-1){
                //solo agregamos uno, el de la posición 0
                if($d['selected']=='si'){
                    array_push($courses_users_file_data,array(
                        'id'=>$d['id'],
                        'users'=>array(
                            'id'=>(int)$d['users'][0],
                            'status'=>0,
                            'horaregistro'=>$fecha,
                            'horaentrada'=>"",
                            'horasalida'=>""
                        )
                    ));
                }
            }else{
                //si el curso ya esta registrado en courses_users, hay 2 caminos
                
                //primero sacamos la lista de usuarios sin el usuario a editar
                $new_users = array();
                foreach($courses_users_file_data[$curso_indx]['users'] as $uu){
                    if($uu['id']!=$d['users'][0]){
                        array_push($new_users,array(
                            'id'=>$uu['id'],
                            'status'=>$uu['status'],
                            'horaregistro'=>$uu['horaregistro'],
                            'horaentrada'=>$uu['horaentrada'],
                            'horasalida'=>$uu['horasalida']
                        ));
                    }
                }
                //si esta seleccionado, lo registramos, si no pues nada
                if($d['selected']=='si'){
                    //agregar
                    array_push($new_users,array(
                        'id'=>$d['users'][0],
                        'status'=>0,
                        'horaregistro'=>$fecha,
                        'horaentrada'=>"",
                        'horasalida'=>""
                    ));
                }

                $courses_users_file_data[$curso_indx]['users'] = $new_users;
            }
        }

        $courses_users_file_txt = json_encode($courses_users_file_data);
        if(file_put_contents($path.'data/db/courses_users.json',$courses_users_file_txt)){
            //guardar los estudiantes
            exit('{"status":"success","data":""}');
        }else{
            exit('{"status":"error","data":"error guardando el curso"}');
        }
    }else{
        exit('{"status":"error","data":"action not loaded"}');
    }
}else{
    exit('{"status":"error","data":"action not defined"}');
}