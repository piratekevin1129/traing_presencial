<?php 

$courses_materials_file = file_get_contents(__DIR__.'/db/courses_materials.json');
$courses_materials_file_data = json_decode($courses_materials_file,true);

$courses_materials = array();

foreach($courses_materials_file_data as $cmd){
    $cmd_temas = array();
    foreach($cmd['temas'] as $cmd_tema){
        array_push($cmd_temas,array(
            'id'=>$cmd_tema['id'],
            'nombre'=>$cmd_tema['nombre'],
            'path'=>$cmd_tema['path']
        ));
    }
    array_push($courses_materials,array(
        'id'=>$cmd['id'],
        'folder'=>$cmd['folder'],
        'temas'=>$cmd_temas
    ));
}

?>