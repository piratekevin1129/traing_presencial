<?php 
require('../../api/env.php');
require('../../api/session_admin.php');

if(!$valid_session){
    exitLogin();
}else{
    $menu_active = [5,1];
    require('../../data/teachers.php');
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <?php include '../../layouts/css.php'; ?>
    <?php include '../../layouts/scripts.php'; ?>
    <link href="<?php echo $base ?>public/assets/css/menu.css" rel="stylesheet" type="text/css" />
    <link href="<?php echo $base ?>public/assets/css/dashboard.css" rel="stylesheet" type="text/css" />
    <link href="<?php echo $base ?>public/assets/css/tabla.css" rel="stylesheet" type="text/css" />
    <link href="<?php echo $base ?>public/assets/css/modal.css" rel="stylesheet" type="text/css" />
    <link href="<?php echo $base ?>public/assets/css/form.css" rel="stylesheet" type="text/css" />
    <link href="<?php echo $base ?>public/assets/css/dropdown.css" rel="stylesheet" type="text/css" />

    <link href="<?php echo $base ?>components/sweetalert/sweetalert.css" rel="stylesheet" type="text/css" />
    <link href="<?php echo $base ?>components/confirm/confirm.css" rel="stylesheet" type="text/css" />
    <link href="<?php echo $base ?>components/loader/loader.css" rel="stylesheet" type="text/css" />
    <title>Traing Presencial - Facilitadores</title>
</head>
<body>
    <div class="main-container">
        <?php include '../../layouts/header.php'; ?>
        <div class="body-container body-container-dashboard">
            <?php include '../../layouts/menu.php' ?>
            <div id="app" class="app-opened">
                <!--contenido aqui ↓↓↓-->
                <h1 class="main-title">Todos los facilitadores</h1>
                <div class="app-container">
                    <div class="botones-container">
                        <div class="botones-container-row">
                            <button class="boton-principal" onclick="agregarFacilitador(this)">
                                <span>Registro individual</span>
                            </button>
                            <button class="boton-upload" onclick="openModal(this,'modal-registro-usuarios-masivo')">
                                <img src="<?php echo $base ?>public/assets/images/button-upload-icon.svg" />
                                <span>Cargar facilitadores masivamente</span>
                            </button>
                        </div>
                        <div class="botones-container-row">
                            <?php if(count($teachers)>0){?>
                            <button class="boton-normal" onclick="editarFacilitador()">
                                <span>Editar</span>
                            </button>
                            <button class="boton-normal" onclick="eliminarFacilitador()">
                                <span>Eliminar</span>
                            </button>
                            <?php } ?>
                        </div>
                    </div>
                    <?php if(count($teachers)==0){?>
                    <p class="text">No hay facilitadores registrados</p>
                    <?php } else { ?>
                    <div class="tabla-container">
                        <table id="tabla-facilitadores" class="traing-tabla">
                            <thead>
                                <tr>
                                    <th style="width: 5%;">
                                        <!--input radio-->
                                    </th>
                                    <th style="width: 16%;">
                                        <span>Nombres</span>
                                        <button></button>
                                    </th>
                                    <th style="width: 16%;">
                                        <span>Apellido</span>
                                        <button></button>
                                    </th>
                                    <th style="width: 12%;">
                                        <span>Documento</span>
                                        <button></button>
                                    </th>
                                    <th style="width: 14%;">
                                        <span>Ciudad</span>
                                        <button></button>
                                    </th>
                                    <th style="width: 12%;">
                                        <span>Empresa</span>
                                        <button></button>
                                    </th>
                                    <th style="width: 25%;">
                                        <span>Correo electrónico</span>
                                        <button></button>
                                    </th>
                                    <!--<th style="width: 5%;" class="text-center">
                                        <span>Ver</span>
                                    </th>-->
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($teachers as $teacher){?>
                                <tr id="tabla-facilitadores-row-<?php echo $teacher['id']?>">
                                    <td class="td-checkbox">
                                        <label class="traing-check">
                                            <input type="radio" name="facilitador" value="<?php echo $teacher['id']?>" autocomplete="off" />
                                            <span class="traing-check-box"></span>
                                            <span class="traing-check-name"></span>
                                        </label>
                                    </td>
                                    <td><?php echo $teacher['nombre']?></td>
                                    <td><?php echo $teacher['apellido']?></td>
                                    <td><?php echo $teacher['documento']?></td>
                                    <td><?php echo $teacher['ciudad']?></td>
                                    <td><?php echo $teacher['empresa']?></td>
                                    <td><?php echo $teacher['correo']?></td>
                                    <!--<td class="td-boton">
                                        <button>
                                            <img src="<?php echo $base ?>public/assets/images/button-ver-icon.svg" />
                                        </button>
                                    </td>-->
                                </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>
                    <?php } ?>
                </div>
            </div>
        </div>
    </div>

    <?php include './modals/registrar-facilitadores.php'; ?>
    <?php include './modals/form-facilitador.php'; ?>
    <?php include '../../components/sweetalert/sweetalert.php'; ?>
    <?php include '../../components/confirm/confirm.php'; ?>
    <?php include '../../components/loader/loader.php'; ?>

    <!-- use version 0.20.3 -->
    <script type="text/javascript" src="https://cdn.sheetjs.com/xlsx-0.20.3/package/dist/xlsx.full.min.js"></script>
    <script src="<?php echo $base ?>public/assets/scripts/modal.js"></script>
    <script src="<?php echo $base ?>public/assets/scripts/form.js"></script>
    <script src="<?php echo $base ?>public/assets/scripts/dropdown.js"></script>
    <script src="<?php echo $base ?>public/assets/scripts/admin/facilitadores.js"></script>
    <script src="<?php echo $base ?>public/assets/scripts/admin/mail-v2.js"></script>

    <script>
        var facilitadores_data = []
        <?php foreach($teachers as $teacher){?>
        facilitadores_data.push({
            id:<?php echo $teacher['id']?>,
            nombre:"<?php echo $teacher['nombre']?>",
            apellido:"<?php echo $teacher['apellido']?>",
            tipod:"<?php echo $teacher['tipod']?>",
            documento:"<?php echo $teacher['documento']?>",
            ciudad:"<?php echo $teacher['ciudad']?>",
            empresa:"<?php echo $teacher['empresa']?>",
            correo:"<?php echo $teacher['correo']?>"
        })
        <?php } ?>

        function findFacilitador(id){
            var ind = -1
            for(var i = 0;i<facilitadores_data.length;i++){
                if(facilitadores_data[i].id==id){
                    ind = i
                }
            }
            return ind
        }

        function checkDocument(document,email){
            var is_repeat = false
            for(var i = 0;i<facilitadores_data.length;i++){
                if(facilitadores_data[i].documento==String(document)||facilitadores_data[i].correo==String(email)){
                    is_repeat = true
                }
            }
            return is_repeat
        }

    </script>
</body>
</html>