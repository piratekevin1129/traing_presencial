<?php 

$courses_file = file_get_contents('../data/db/courses.json');
$courses_file_data = json_decode($courses_file,true);

$users_file = file_get_contents('../data/db/users.json');
$users_file_data = json_decode($users_file,true);

$courses_users_file = file_get_contents('../data/db/courses_users.json');
$courses_users_file_data = json_decode($courses_users_file,true);

//////////////////////////////

require_once 'plugins/excel/SimpleXLSXGen.php';

if($_GET['course_id']){
    $courses_ids = array_column($courses_file_data, 'id');
    $courses_ind = array_search((int)$_GET['course_id'], $courses_ids);

    /*header("Content-Type: application/vnd.ms-excel; charset=utf-8");
    header("Content-Disposition: attachment; filename=\"$filename\"");
    header("Cache-Control: max-age=0");
    echo "\xEF\xBB\xBF";*/

    $excel = array(
        array(
            '<b>Id</b>',
            '<b>Nombre completo</b>',
            '<b>Documento</b>',
            '<b>Correo electrónico</b>',
            '<b>Ciudad</b>',
            '<b>Empresa</b>',
            '<b>Hora de registro</b>',
            '<b>Estado</b>',
            '<b>Hora de entrada</b>',
            '<b>Hora de salida</b>'
        )
    );

    $courses_users_ids = array_column($courses_users_file_data, 'id');
    $courses_users_ind = array_search((int)$_GET['course_id'], $courses_users_ids);

    if($courses_users_ind !== false){
        $filename = "reporte_curso_".$courses_file_data[$courses_ind]['nombre'].".xlsx";
        $lista_usuarios = $courses_users_file_data[$courses_users_ind]['users'];
        
        $users_ids = array_column($users_file_data, 'id');

        foreach($lista_usuarios as $u){
            $users_ind = array_search((int)$u['id'], $users_ids);
    
            if($users_ind !== false){
                $user_data = $users_file_data[$users_ind];

                $status = "";
                if($u['status']==0){
                    $status = 'Sin iniciar';
                }else if($u['status']==1){
                    $status = 'Ingresó';
                }else if($u['status']==2){
                    $status = 'Finalizó';
                }

                array_push($excel,array(
                    $user_data['id'],
                    $user_data['nombre'].' '.$user_data['apellido'],
                    $user_data['documento'],
                    $user_data['correo'],
                    $user_data['ciudad'],
                    $user_data['empresa'],
                    $u['horaregistro'],
                    $status,
                    $u['horaentrada'],
                    $u['horasalida'],
                ));
            }

        }

        $xlsx = Shuchkin\SimpleXLSXGen::fromArray($excel);
        //$xlsx->saveAs('usuarios.xlsx'); // Guarda en el servidor
        $xlsx->downloadAs($filename);

    }else{
        echo '<table style="font-family: Arial;" border="1" cellspacing="0"><tr><td>No se encontró el curso</td></tr></table>';
    }

}else{
    echo '<table style="font-family: Arial;" border="1" cellspacing="0"><tr><td>No hay un curso definido</td></tr></table>';
}



?>