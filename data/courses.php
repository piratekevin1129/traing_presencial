<?php 

$courses_file = file_get_contents(__DIR__.'/db/courses.json');
$courses_file_data = json_decode($courses_file,true);
$courses = array();

$courses_dates = array();
$courses_indx = array();

for($i = 0;$i<count($courses_file_data);$i++){
    $fecha_format_amd1 = explode(" ",$courses_file_data[$i]['fechaformat']);
    $fecha_format_amd2 = explode("-",$fecha_format_amd1[0]);
    $fecha_format_amd3 = $fecha_format_amd2[0].$fecha_format_amd2[1].$fecha_format_amd2[2];
    $fecha_format_amd = (int)$fecha_format_amd3;
    array_push($courses_dates,array(
        'ind'=>$i,
        'value'=>$fecha_format_amd
    ));
}

$fecha_menor = 0;
$fecha_menor_ind = -1;

while(count($courses_indx)<count($courses_file_data)){
    $fecha_menor = $courses_dates[0]['value'];
    $fecha_menor_ind = 0;
    $fecha_menor_cut = 0;
    //echo "la fecha inicial es :".$fecha_menor."<br>";

    for($i = 0;$i<count($courses_dates);$i++){
        $course_date_amd = $courses_dates[$i]['value'];
        
        //echo "vamos a comparar: ".$course_date_amd."<br>";
        if($course_date_amd<=$fecha_menor){
            //echo "es menor a la actual, miremos si ya está <br>";
            if(in_array($courses_dates[$i]['ind'],$courses_indx,true)===false){
                $fecha_menor_ind = $courses_dates[$i]['ind'];
                $fecha_menor = $course_date_amd;
                $fecha_menor_cut = $i;
                //echo "no está en el array<br>";
            }
        }
    }
    //echo "la ganadora es: ".$fecha_menor." con el indice (".$fecha_menor_ind.")<br>";

    array_push($courses_indx,$fecha_menor_ind);
    array_splice($courses_dates,$fecha_menor_cut,1);
    //echo "asi quedó:<br>";
    //print_r($courses_indx);
    //echo "<br>";
}

//foreach($courses_file_data as $cd){
for($i = 0;$i<count($courses_file_data);$i++){
    $ii = $courses_indx[$i];
    $cd = $courses_file_data[$ii];

    if($_SESSION['role']=='admin'||$cd['facilitadorid']==$_SESSION['user_id']){
        $imgurl = dirname(__DIR__).'/public/cursos/'.$cd['img'].'/thumbnail.jpg';
        $img = 'thumbnail.jpg';
        
        if(!file_exists($imgurl)){
            $imgurl = dirname(__DIR__).'/public/cursos/'.$cd['img'].'/thumbnail.png';
            $img = 'thumbnail.png';
        }

        array_push($courses,array(
            'id'=>$cd['id'],
            'nombre'=>$cd['nombre'],
            'descripcion'=>$cd['descripcion'],
            'img'=>$cd['img'],
            'imgurl'=>$img,
            'fecha'=>$cd['fecha'],
            'fechaformat'=>$cd['fechaformat'],
            'sedeid'=>$cd['sedeid'],
            'sede'=>"",
            'aulaid'=>$cd['aulaid'],
            'aula'=>"",
            'direccion'=>"",
            'facilitadorid'=>$cd['facilitadorid'],
            'facilitador'=>"",
            'registrados'=>0,
            'certificados'=>0,
            'status'=>$cd['status'],
            'tiempo'=>$cd['tiempo'],
            'tiempo2'=>$cd['tiempo2'],
            'encargados'=>$cd['encargados']
        ));
    }
}

//print_r($courses);

function findCourse($id){
    global $courses;
    $ind = -1;
    foreach($courses as $c=>$course){
        if($course['id']==$id){
            $ind = $c;
            break;
        }
    }
    return $ind;
}
?>