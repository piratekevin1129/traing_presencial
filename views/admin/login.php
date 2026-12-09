<?php 
require('../../api/env.php');
require('../../api/session_admin.php');

if($valid_session){
    header("Location: ../admin/cursos.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <?php include '../../layouts/css.php'; ?>
    <link href="<?php echo $base ?>public/assets/css/login.css" rel="stylesheet" type="text/css" />
    <link href="<?php echo $base ?>components/sweetalert/sweetalert.css" rel="stylesheet" type="text/css" />

    <title>Traing Presencial - Login</title>
</head>
<body>
    <div class="main-container">
        
        <?php include '../../layouts/header-login.php'; ?>
        <div class="body-container body-container-login">
            <!--contenido aqui ↓↓↓-->
            <div class="login-col">
                <div class="login-row">
                    <div class="login-row-container">
                        <div class="login-row-container-col">
                            <div>
                                <img src="<?php echo $base ?>public/assets/images/logo_u.png" />
                            </div>
                            <div>
                                <h1>Bienvenidos al sistema de</h1>
                                <h2>Registro de formación presencial</h2>
                            </div>
                        </div>
                        <br>
                        <div class="login-row-container-col2">
                            <div>
                                <img src="<?php echo $base ?>public/assets/images/login/login-icon-1.svg" />
                            </div>
                            <div>
                                <h4>Registrar eventos:</h4>
                                <p>Registra cualquier tipo de capacitación, formación, o entrenamiento sin importar su duración</p>
                            </div>
                        </div>
                        <div class="login-row-container-col2">
                            <div>
                                <img src="<?php echo $base ?>public/assets/images/login/login-icon-2.svg" />
                            </div>
                            <div>
                                <h4>Asistencia:</h4>
                                <p>Registro de los trabajadores que asistieron y aprobaron un curso específico.</p>
                            </div>
                        </div>
                        <div class="login-row-container-col2">
                            <div>
                                <img src="<?php echo $base ?>public/assets/images/login/login-icon-3.svg" />
                            </div>
                            <div>
                                <h4>Documentación:</h4>
                                <p>Adjuntar el archivo de asistencia escaneado como soporte de un evento.</p>
                            </div>
                        </div>
                        <div class="login-row-container-col2">
                            <div>
                                <img src="<?php echo $base ?>public/assets/images/login/login-icon-4.svg" />
                            </div>
                            <div>
                                <h4>Informes:</h4>
                                <p>Generar informes generales y específicos por curso, usuario, equipo, etc.</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="login-row">
                    <div class="login-row-form">
                        <div class="login-row-form-head">
                            <p>Ingresar</p>
                        </div>
                        <div class="login-row-form-body">
                            <div class="login-row-form-input">
                                <input id="usuario-txt" type="text" placeholder="Usuario *" maxlength="20" autocomplete="off" />
                            </div>
                            <div class="login-row-form-input">
                                <input id="password-txt" type="password" placeholder="Contraseña *" maxlength="20" autocomplete="off" />
                            </div>

                            <button class="login-row-form-btn1" type="button" onclick="loginAdmin()">
                                Ingresar
                            </button>
                            
                            <a class="login-row-form-link">¿Olvidaste tu contraseña?</a>
                            
                            <a href="#" class="login-row-form-btn2" type="button">
                                Recuperar contraseña
                            </a>
                        </div>
                        <div class="login-row-form-foot">
                            <p>Al ingresar manifiesto que he leido y acepto, la política de tratamiento de datos personales <a>(ver aqui)</a></p>
                            <br>
                            <p style="display: flex; align-items: center;">Navegador recomendado Chrome <img src="<?php echo $base ?>public/assets/images/google-chrome-icon.svg" /></p>
                        </div>
    
                    </div>
                </div>
            </div>
    
            <!--whatsapp-->
        </div>
    </div>

    <!--modales-->
    <?php include '../../components/sweetalert/sweetalert.php'; ?>

    <script src="<?php echo $base ?>public/assets/scripts/admin/login.js"></script>
</body>
</html>