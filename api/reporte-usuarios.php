<?php 
$tipos_trabajador = array(
    'e'=>'Estudiante',
    'c'=>'Contratista'
);

$tipos_documento = array(
    'cc'=>'Cédula de ciudadanía',
    'ce'=>'Cédula extranjera'
);

$users_file = file_get_contents('../data/db/users.json');
$users_file_data = json_decode($users_file,true);

//////////////////////////////

require_once 'plugins/excel/SimpleXLSXGen.php';

$filename = "reporte_usuarios".date('Y-m-d').".xlsx";
/*header("Content-Type: application/vnd.ms-excel; charset=utf-8");
header("Content-Disposition: attachment; filename=\"$filename\"");
header("Cache-Control: max-age=0");
echo "\xEF\xBB\xBF";*/

$excel = array(
    array(
        '<b>Id</b>',
        '<b>Tipo de usuario</b>',
        '<b>Nombres</b>',
        '<b>Apellidos</b>',
        '<b>Tipo de documento</b>',
        '<b>Documento</b>',
        '<b>Ciudad</b>',
        '<b>Empresa</b>',
        '<b>Correo</b>',
        '<b>Fecha de registro</b>',
        '<b>Estado</b>',
    )
);


foreach($users_file_data as $user_data){
    $estado = '';
    if($user_data['status']==0){
        $estado = 'Activo';
    }else{
        $estado = 'Eliminado';
    }
    array_push($excel,array(
        $user_data['id'],
        $tipos_trabajador[$user_data['tipou']],
        $user_data['nombre'],
        $user_data['apellido'],
        $tipos_documento[$user_data['tipod']],
        $user_data['documento'],
        $user_data['ciudad'],
        $user_data['empresa'],
        $user_data['correo'],
        $user_data['fecharegistro'],
        $estado
    ));

}
$xlsx = Shuchkin\SimpleXLSXGen::fromArray($excel);
//$xlsx->saveAs('usuarios.xlsx'); // Guarda en el servidor
$xlsx->downloadAs($filename);

?>