<?php 
$menu = array(
    array(
        'id'=>1,
        'name'=>'Usuarios',
        'icon'=>'usuarios-icon.svg',
        'link'=>'',
        'items'=>array(
            array(
                'id'=>1,
                'name'=>'Lista de usuarios',
                'icon'=>"",
                'link'=>'./usuarios.php'
            )
        )
    ),
    array(
        'id'=>2,
        'name'=>'Cursos',
        'icon'=>'cursos-icon.svg',
        'link'=>'',
        'items'=>array(
            array(
                'id'=>1,
                'name'=>'Lista de cursos',
                'icon'=>"",
                'link'=>'./cursos.php'
            ),
            array(
                'id'=>2,
                'name'=>'Crear curso',
                'icon'=>"",
                'link'=>'./cursos-crear.php'
            )
        )
    ),
    array(
        'id'=>3,
        'name'=>'Sedes',
        'icon'=>'sedes-icon.svg',
        'link'=>'',
        'items'=>array(
            array(
                'id'=>1,
                'name'=>'Lista de sedes',
                'icon'=>"",
                'link'=>'./sedes.php'
            )
        )
    ),
    array(
        'id'=>4,
        'name'=>'Aulas',
        'icon'=>'aulas-icon.svg',
        'link'=>'',
        'items'=>array(
            array(
                'id'=>1,
                'name'=>'Lista de aulas',
                'icon'=>"",
                'link'=>'./aulas.php'
            )
        )
    ),
    array(
        'id'=>5,
        'name'=>'Facilitadores',
        'icon'=>'usuarios-icon.svg',
        'link'=>'',
        'items'=>array(
            array(
                'id'=>1,
                'name'=>'Lista de facilitadores',
                'icon'=>"",
                'link'=>'./facilitadores.php'
            )
        )
    ),
    array(
        'id'=>6,
        'name'=>'Reportes',
        'icon'=>'reportes-icon.svg',
        'link'=>'',
        'items'=>array(
            array(
                'id'=>1,
                'name'=>'Lista de reportes',
                'icon'=>"",
                'link'=>'./reportes-cursos.php'
            )
        )
    )
);
?>

<div id="menu-container" class="menu-contaniner-opened">
    <?php for($i = 0;$i<count($menu);$i++){?>
        <?php 
        $render_item = false;
        
        if($_SESSION['role']=='admin'){
            $render_item = true;
        }else{
            if($menu[$i]['id']==2||$menu[$i]['id']==6){
                $render_item = true;
            }
        }
        ?>

        <?php if($render_item){ ?>
            <?php if($menu_active[0]==$menu[$i]['id']){ ?>
                <div class="menu-item menu-item-opened">
            <?php }else{ ?>
                <div class="menu-item menu-item-closed">
            <?php } ?>
                <div class="menu-item-head" onclick="clickItemMenu(this)">
                    <img src="<?php echo $base ?>public/assets/images/menu/<?php echo $menu[$i]['icon']?>" />
                    <p><?php echo $menu[$i]['name']?></p>
                    <div></div>
                </div>
                <div class="menu-item-submenu">
                    <?php for($j = 0;$j<count($menu[$i]['items']);$j++){?>
                        <?php 
                        $render_subitem = false;
                        if($_SESSION['role']=='admin'){
                            $render_subitem = true;
                        }else{
                            if($menu[$i]['id']==2&&$menu[$i]['items'][$j]['id']==1){
                                $render_subitem = true;
                            }else if($menu[$i]['id']==6&&$menu[$i]['items'][$j]['id']==1){
                                $render_subitem = true;
                            }
                        }
                        ?>

                        <?php if($render_subitem){?>
                            <?php if($menu_active[1]==$menu[$i]['items'][$j]['id']&&$menu_active[0]==$menu[$i]['id']){ ?>
                                <div class="submenu-item submenu-item-active">
                            <?php }else{ ?>
                                <div class="submenu-item">
                            <?php } ?>
                                <div></div>
                                <a href="<?php echo $menu[$i]['items'][$j]['link']?>"><?php echo $menu[$i]['items'][$j]['name']?></a>
                            </div>
                        <?php } ?>
                    <?php } ?>
                </div>
            </div>
        <?php } ?>
    <?php } ?>
</div>

<script>
    function clickItemMenu(head_item){
        var item_parent = head_item.parentNode
        if(item_parent.className.indexOf('opened')==-1){
            //abrir
            item_parent.className = 'menu-item-opened'
        }else{
            //cerrar
            item_parent.className = 'menu-item-closed'
        }
    }
</script>