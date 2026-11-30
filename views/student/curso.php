<?php 
require('../../api/env.php');

if(!isset($_GET['courseid'])){
    //exit("sesion invalida ".$_SESSION['document'].'-'.$_SESSION['user_id'].'-'.$_SESSION['name'].'-'.$_SESSION['document'].'-'.$_SESSION['course_id']);
    exit("curso no definido!");
}else{
    require('../../data/courses.php');
    require('../../data/courses_materials.php');

    $c = findCourse($_GET['courseid']);
    $course = array();
    $course_materials = array();

    //if($c>=0){
        //$course = $courses[$c];
        $course = array('id'=>1,'nombre'=>'Demo');
        $cc = -1;
        foreach($courses_materials as $indx => $cm){
            if($cm['id']==$course['id']){
                $cc = $indx;
                break;
            }
        }

        if($cc>=0){
            $course_materials = $courses_materials[$cc];
        }else{
            //exitPage();
            exit("No se encontraron materiales");
        }
    //}else{
        //exitPage();
        //exit("No se encontro el curso");
    //}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <?php include '../../layouts/css.php'; ?>

    <link href="<?php echo $base ?>public/assets/css/course.css" rel="stylesheet" type="text/css" />
    <link href="<?php echo $base ?>components/loader/loader.css" rel="stylesheet" type="text/css" />
    
    <title>Traing Presencial - Curso <?php echo $course['nombre']?></title>
</head>
<body>
    
    <div id="curso-container">
        <div id="curso-view">
            <iframe src="#" id="curso-iframe" scrolling="no" border="0"></iframe>
        </div>
        <div id="curso-menu" class="curso-menu-on">
            <div class="curso-menu-toggle">
                <button type="button" onclick="toggleMenu()">
                    <img src="<?php echo $base?>public/assets/images/button-menu-icon.svg" />
                </button>
            </div>
            <div id="curso-menu-items">
                <?php foreach($course_materials['temas'] as $indx=>$material){?>
                <div class="curso-menu-item">
                    <button id="item-<?php echo $material['id']?>" type="button" onclick="clickTema(<?php echo $indx?>,this)">
                        <span><?php echo $material['nombre']?></span>
                    </button>
                </div>
                <?php } ?>
            </div>
        </div>
    </div>

    <!--modales-->
    <?php include '../../components/loader/loader.php'; ?>

    <script>
        var curso_folder = "<?php echo $course_materials['folder']?>"
        var materials = []
        <?php foreach($course_materials['temas'] as $material){?>
            materials.push({
                id:Number(<?php echo $material['id']?>),
                nombre:"<?php echo $material['nombre']?>",
                folder:"<?php echo $material['folder']?>"
            })
        <?php } ?>

        var item_activo = null
        function clickTema(ind,btn){
            getE('curso-iframe').setAttribute("src",base+"public/cursos/"+curso_folder+"/content/"+materials[ind].folder)
            if(item_activo!=null){
                item_activo.className = 'curso-menu-item'
            }
            btn.className = 'curso-menu-item active'
        }

        var menu_suffle = true
        function toggleMenu(){
            if(menu_suffle){
                getE('curso-menu').className = 'curso-menu-off'
                menu_suffle = false
            }else{
                getE('curso-menu').className = 'curso-menu-on'
                menu_suffle = true
            }
        }

        window.onload = function(){
            clickTema(0,getE('item-'+materials[0].id))
        }
    </script>
</body>
</html>

<?php } ?>