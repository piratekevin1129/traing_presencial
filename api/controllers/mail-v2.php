<?php
require('../env.php');
$apiKey = '';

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

$teachers_file = file_get_contents('../../data/db/teachers.json');
$teachers_file_data = json_decode($teachers_file,true);

$courses_file = file_get_contents('../../data/db/courses.json');
$courses_file_data = json_decode($courses_file,true);

$headquarters_file = file_get_contents('../../data/db/headquarters.json');
$headquarters_file_data = json_decode($headquarters_file,true);

$rooms_file = file_get_contents('../../data/db/rooms.json');
$rooms_file_data = json_decode($rooms_file,true);

if(isset($_GET['action'])){
    $action = $_GET['action'];

    if(
        $action=='registerUsers'||
        $action=='registerTeachers'||
        $action=='suscribeUsers'
    ){
        if(isset($_POST['datos'])){
            $datos = json_decode($_POST['datos'],true);

            $teachers_ids = array_column($teachers_file_data, 'documento');
            $users_ids = array_column($users_file_data, 'documento');

            $destinatarios = array();
            foreach($datos as $d){
                if($action=='registerUsers'||$action=='suscribeUsers'){
                    $users_ind = array_search((string)$d, $users_ids);
                    if($users_ind!==false){
                        $user_data = $users_file_data[$users_ind];

                        array_push($destinatarios,array(
                            'correo'=>$user_data['correo']
                            //'nombre'=>$user_data['nombre']." ".$user_data['apellido']
                        ));
                    }
                }else if($action=='registerTeachers'){
                    $teachers_ind = array_search((string)$d, $teachers_ids);
                    if($teachers_ind!==false){
                        $teacher_data = $teachers_file_data[$teachers_ind];

                        array_push($destinatarios,array(
                            'correo'=>$teacher_data['correo']
                            //'nombre'=>$teacher_data['nombre']." ".$user_data['apellido']
                        ));
                    }
                }
            }

            $cursos_list = array();
            if(isset($_POST['cursos'])){
                $courses = json_decode($_POST['cursos'],true);

                $courses_ids = array_column($courses_file_data, 'id');
                $headquarters_ids = array_column($headquarters_file_data, 'id');
                $rooms_ids = array_column($rooms_file_data, 'id');
                $teachers_ids2 = array_column($teachers_file_data, 'id');

                foreach($courses as $c){
                    $courses_ind = array_search((int)$c, $courses_ids);
                    if($courses_ind!==false){
                        $headquarters_ind = array_search((int)$courses_file_data[$courses_ind]['sedeid'], $headquarters_ids);
                        $rooms_ind = array_search((int)$courses_file_data[$courses_ind]['aulaid'], $rooms_ids);
                        $teachers_ind2 = array_search((int)$courses_file_data[$courses_ind]['facilitadorid'], $teachers_ids2);

                        $direccion = "";
                        $facilitador = "";
                        if($headquarters_ind!==false){
                            $direccion = $headquarters_file_data[$headquarters_ind]['direccion'].". ".$headquarters_file_data[$headquarters_ind]['departamento']." - ".$headquarters_file_data[$headquarters_ind]['ciudad'].". ";
                        }
                        if($rooms_ind!==false){
                            $direccion.=$rooms_file_data[$rooms_ind]['nombre'].", ".$rooms_file_data[$rooms_ind]['extra'];
                        }
                        if($teachers_ind2!==false){
                            $facilitador = $teachers_file_data[$teachers_ind2]['nombre']." ".$teachers_file_data[$teachers_ind2]['apellido'];
                        }
                        
                        array_push($cursos_list, array(
                            'nombre'=>$courses_file_data[$courses_ind]['nombre'],
                            'fecha'=>$courses_file_data[$courses_ind]['fecha'],
                            'facilitador'=>$facilitador,
                            'direccion'=>$direccion
                        ));
                    }
                }
            }

            $textocorreo = '';
            if($action=='registerUsers'){
                $textocorreo = '<h3>Usuario Registrado</h3><p>Has sido registrado en TRAING presencial.</p>';
            }else if($action=='registerTeachers'){
                $textocorreo = '<h3>Facilitador Registrado</h3><p>Has sido registrado en TRAING presencial como facilitador.</p>';
            }else if($action=='suscribeUsers'){
                $textocorreo = '<h3>Usuario Registrado</h3><p>Has sido registrado en TRAING presencial a los siguientes cursos:</p>';
                foreach($cursos_list as $cl){
                    $textocorreo.='<p>';
                    $textocorreo.='<b>'.$cl['nombre'].'</b><br>';
                    $textocorreo.='<b>Facilitador: </b>'.$cl['facilitador'].'<br>';
                    $textocorreo.='<b>Fecha: </b>'.$cl['fecha'].'<br>';
                    $textocorreo.='<b>Dirección: </b>'.$cl['direccion'].'<br>';
                    $textocorreo.='</p>';
                }
            }

            if(count($destinatarios)>0){
                // Construir los destinatarios
                $to = [];

                foreach ($destinatarios as $destinatario) {
                    $to[] = [
                        'email' => $destinatario['correo']
                    ];
                }

                // Contenido del correo
                $contents = [
                    'personalizations' => [
                        [
                            'to' => $to
                        ]
                    ],
                    'from' => [
                        'email' => 'notificaciones@traing.co',
                        'name' => 'Notificaciones traing'
                    ],
                    'subject' => 'Notificación de registro',
                    'content' => [
                        [
                            'type' => 'text/html',
                            'value' => $textocorreo
                        ]
                    ]
                ];

                $payload = json_encode($contents);

                // Inicializar cURL
                $service = curl_init('https://api.sendgrid.com/v3/mail/send');

                // Configurar las opciones de cURL
                curl_setopt($service, CURLOPT_RETURNTRANSFER, true);
                curl_setopt($service, CURLOPT_CUSTOMREQUEST, 'POST');
                curl_setopt($service, CURLOPT_POSTFIELDS, $payload);
                curl_setopt($service, CURLOPT_HTTPHEADER, [
                    'Authorization: Bearer ' . $apiKey,
                    'Content-Type: application/json'
                ]);

                // Ejecutar la petición
                $response = curl_exec($service);
                $httpCode = curl_getinfo($service, CURLINFO_HTTP_CODE);
                $curlError = curl_error($service);

                // Cerrar la sesión de cURL
                curl_close($service);

                // Manejar la respuesta
                if ($curlError) {
                    exit('{"status":"error","data":"Error enviando los correos"}');
                } else {
                    // SendGrid responde con códigos 200 al 299 en caso de éxito (típicamente 202 Accepted)
                    if ($httpCode >= 200 && $httpCode < 300) {
                        exit('{"status":"success","data":""}');
                    } else {
                        exit('{"status":"error","data":"Error en la solicitud enviando los correos"}');
                    }
                }

            }else{
                exit('{"status":"error","data":"No se encontraron los datos"}');
            }
        }else{
            exit('{"status":"error","data":"No hay datos"}');
        }
    }else{
        exit('{"status":"error","data":"no action"}');    
    }
}else{
    exit('{"status":"error","data":"action not defined"}');
}

/*$payloadGrupal = [
    'personalizations' => [
        [
            // Destinatario principal visible (puede ser tu buzón o un correo genérico)
            'to' => [
                ['email' => 'avisos@tudominio.com', 'name' => 'Lista de difusión'],
            ],
            // Copia oculta para todos los usuarios
            'bcc' => [
                ['email' => 'usuario1@ejemplo.com'],
                ['email' => 'usuario2@ejemplo.com'],
                ['email' => 'usuario3@ejemplo.com'],
            ],
        ],
    ],
    'from' => [
        'email' => 'notificaciones@tudominio.com',
        'name'  => 'Tu Aplicación',
    ],
    'subject' => 'Aviso de mantenimiento programado',
    'content' => [
        [
            'type'  => 'text/plain',
            'value' => 'El sistema estará en mantenimiento este domingo de 2:00 a 4:00 AM.',
        ],
    ],
];*/

?>