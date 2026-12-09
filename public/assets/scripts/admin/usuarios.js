var usuarios_json = []
var charlas_data = []

function updateCursoFile(event){
    var inpu = getE('lista-usuarios-txt')
    updateFileInput(inpu)

    // Tomar el primer archivo seleccionado [0]
    const archivo = event.target.files[0];
    if (archivo){
        const lector = new FileReader();
    
        lector.onload = function(e) {
            const datos = new Uint8Array(e.target.result);
            const libro = XLSX.read(datos, { type: 'array' });
    
            // Tomar el nombre de la primera hoja [0]
            const primeraHoja = libro.SheetNames[0];
            const hoja = libro.Sheets[primeraHoja];

            // 2. Convertir la hoja a un arreglo de objetos JSON
            // defval: "" asegura que las celdas vacías aparezcan como texto vacío en vez de omitirse
            usuarios_json = XLSX.utils.sheet_to_json(hoja, { defval: "" });

            // Ver el arreglo resultante en la consola del navegador (F12)
            //console.log(usuarios_json);
            if(usuarios_json.length>0){
                if(
                    usuarios_json[0].tipo_trabajador!=null&&usuarios_json[0].tipo_trabajador!=undefined&&
                    usuarios_json[0].tipo_documento!=null&&usuarios_json[0].tipo_documento!=undefined&&
                    usuarios_json[0].nombre!=null&&usuarios_json[0].nombre!=undefined&&
                    usuarios_json[0].apellido!=null&&usuarios_json[0].apellido!=undefined&&
                    usuarios_json[0].documento!=null&&usuarios_json[0].documento!=undefined&&
                    usuarios_json[0].ciudad!=null&&usuarios_json[0].ciudad!=undefined&&
                    usuarios_json[0].empresa!=null&&usuarios_json[0].empresa!=undefined&&
                    usuarios_json[0].correo_electronico!=null&&usuarios_json[0].correo_electronico!=undefined
                ){
                    var h = ''
                    usuarios_json.forEach((user,indx) =>{
                        //mirar si ya existe
                        if(checkDocument(user.documento,user.correo_electronico)){
                            h+='<tr class="tr-error">'
                            usuarios_json[indx].correct = false
                        }else{
                            h+='<tr>'
                            usuarios_json[indx].correct = true
                        }
                            h+='<td>'+getTipoTrabajador(user.tipo_trabajador)+'</td>'
                            h+='<td>'+user.nombre+' '+user.apellido+'</td>'
                            h+='<td>'+user.documento+'</td>'
                            h+='<td>'+user.ciudad+'</td>'
                            h+='<td>'+user.empresa+'</td>'
                            h+='<td>'+user.correo_electronico+'</td>'
                        h+='</tr>'
                    })
                    getE('tabla-usuarios-tdbody').innerHTML = h
                }else{
                    openModalAlert({
                        status:'warning',
                        title:'Excel incorrecto',
                        text:'El excel no está construido de forma correcta<br>Por favor descarga el archivo guía de excel y vuelve a intentarlo'
                    })
                    getE('lista-usuarios-form').reset()
                    getE('lista-usuarios-name').innerHTML = 'Subir archivo excel'
                }
            }else{
                openModalAlert({
                    status:'warning',
                    title:'Excel incorrecto',
                    text:'El archivo excel no contiene ningún dato o está mal construido<br>Por favor descarga el archivo guía de excel y vuelve a intentarlo'
                })
                getE('lista-usuarios-form').reset()
                getE('lista-usuarios-name').innerHTML = 'Subir archivo excel'
            }
            
        };
    
        lector.readAsArrayBuffer(archivo);
        getE('modal-tabla-preview-tab').className = 'modal-preview-tabla modal-preview-tabla-on'
    }
}

function addCursoList(ind,list){
    var course_div = document.createElement('div')
    course_div.className = 'modal-curso-preview'
    course_div.id = 'modal-curso-preview-'+cursos_data[ind].id+'_'+list
    var h = ''
    h+='<div class="modal-curso-preview-img">'
        h+='<img src="'+base+'public/cursos/'+cursos_data[ind].img+'/'+cursos_data[ind].imgurl+'" />'
    h+='</div>'
    h+='<div class="modal-curso-preview-info">'
        h+='<p id="modal-curso-name-txt">'+cursos_data[ind].nombre+'</p>'
        h+='<div>'
            //h+='<button><img src="'+base+'public/assets/images/modal/time-modal-icon.svg" /></button>'
            h+='<button><img src="'+base+'public/assets/images/modal/fecha-modal-icon.svg" /></button>'
            h+='<p>'+cursos_data[ind].fecha+'</p>'
        h+='</div>'
    h+='</div>'
    //h+='<div class="modal-curso-preview-close">'
        //h+='<button type="button" onclick="removeCurso(this,'+1+')"></button>'
    //h+='</div>'
    
    course_div.innerHTML = h
    getE('modal-cursos-preview-'+list).appendChild(course_div)
}

function removeCursoList(ind,list){
    //console.log(ind,list)
    var item = getE('modal-curso-preview-'+cursos_data[ind].id+'_'+list)
    getE('modal-cursos-preview-'+list).removeChild(item)
}

////////////////////////////////////////

function agregarUsuario(btn){
    openModal(btn,'modal-formulario-usuario')
}

var editing_usuario = false;
var editing_usuario_id = 0;
var editing_usuario_courses = [];

function editarUsuario(){
    var item_selected = getRadioChecked('tabla-usuarios','usuario')
    if(item_selected==0){
        openModalAlert({
            status:'warning',
            title:'¡Aún no!',
            text:"Debes seleccionar un usuario de la tabla"
        })
    }else{
        var user_data_ind = findUser(item_selected)
        var user_data = null
        if(user_data_ind!=-1){
            editing_usuario = true;
            editing_usuario_id = item_selected;

            user_data = usuarios_data[user_data_ind]
            
            setValueSWitch('tipo-trabajador-txt',user_data.tipou)
            getE('tipo-documento-txt').value = user_data.tipod

            getE('numero-documento-txt').value = user_data.documento
            getE('nombres-txt').value = user_data.nombre
            getE('apellidos-txt').value = user_data.apellido
            getE('correo-txt').value = user_data.correo
            getE('ciudad-txt').value = user_data.ciudad
            getE('empresa-txt').value = user_data.empresa

            //activar cursos en los que está inscrito
            setLoader()
            $.ajax({
                url: base+'api/controllers/courses_users.php?action=getCoursesByUser',
                method: 'POST',
                data:{
                    userid:editing_usuario_id
                },
                success: function(response){
                    var response_data = JSON.parse(response)
                    unsetLoader()
                    if(response_data.status=='success'){
                        var dropdown_box = getE('cursos-dropdown-1').getElementsByClassName('modal-dropdown-box')[0]
                        var dropdown_items = dropdown_box.getElementsByClassName('modal-dropdown-item')

                        for(i = 0;i<response_data.data.length;i++){
                            var d_id = 'modal-dropdown-item-'+response_data.data[i].id
                            var d_ind = -1
                            for(j = 0;j<dropdown_items.length;j++){
                                if(dropdown_items[j].id==d_id){
                                    d_ind = j
                                }
                            }
                            
                            if(d_ind!=-1){
                                dropdownClickItem(getE(d_id),d_ind,1)
                            }
                            editing_usuario_courses.push(response_data.data[i].id)
                        }
                    }else{
                        console.log("error obteniendo los cursos")
                        console.log(response)
                    }
                },
                error: function(xhr, status, error) {
                    unsetLoader()
                    console.log("Error de servidor");
                    console.log(xhr);
                }
            })

            openModal(null,'modal-formulario-usuario','Editar Usuario')
        }else{
            openModalAlert({
                status:'warning',
                title:'¡Aún no!',
                text:"No se encontró información del usuario"
            })
        }
    }
}

function registrarUsuario(){
    var action = base+'api/controllers/users.php?action=saveUsers';
    var id = 0;
    if(editing_usuario){
        action = base+'api/controllers/users.php?action=updateUsers';
        id = editing_usuario_id;
    }
    var usuarios_collection = []
    usuarios_collection.push({
        id:id,
        tipo_trabajador:getValueSwitch('tipo-trabajador-txt'),
        nombre:String(getE('nombres-txt').value),
        apellido:String(getE('apellidos-txt').value),
        tipo_documento:String(getE('tipo-documento-txt').value),
        documento:String(getE('numero-documento-txt').value),
        ciudad:String(getE('ciudad-txt').value),
        empresa:String(getE('empresa-txt').value),
        correo_electronico:String(getE('correo-txt').value)
    })

    setLoader()
    $.ajax({
        url: action,
        method: 'POST',
        data:{
            users:JSON.stringify(usuarios_collection)
        },
        success: function(response){
            var response_data = JSON.parse(response)
            if(response_data.status=='success'){
                //asignar cursos
                registrarUsuario2(response_data.data)
            }else{
                unsetLoader()
                openModalAlert({
                    status:'warning',
                    title:'¡Algo salió mal!',
                    text:"No se pudo guardar el usuario"
                });
            }
        },
        error: function(xhr, status, error) {
            unsetLoader()
            console.log("Error de servidor");
            console.log(xhr);
        }
    })
}

function registrarUsuario2(new_id){
    var collection = []
    //lista de cursos escogidos
    charlas_data = getDropdownData('cursos-dropdown-1')
    var matricular_usuario = false
    var url = base+'api/controllers/courses_users.php?action=saveCoursesUsers'
    
    if(editing_usuario){
        url = base+'api/controllers/courses_users.php?action=updateCoursesUser'
        //mirar si modificó los cursos asignados
        var charlas_editadas = false
        if(editing_usuario_courses.length!=charlas_data.length){
            charlas_editadas = true
        }else{
            for(i = 0;i<charlas_data.length;i++){
                if(editing_usuario_courses.indexOf(charlas_data[i])==-1){
                    charlas_editadas++
                }
            }
        }
        if(!charlas_editadas){
            //no editó ni agregó ni eliminó cursos
            matricular_usuario = false
        }else{
            matricular_usuario = true
            for(i = 0;i<cursos_data.length;i++){
                if(charlas_data.indexOf(cursos_data[i].id)==-1){
                    collection.push({
                        id:cursos_data[i].id,
                        selected:'no',
                        users:new_id
                    })
                }else{
                    collection.push({
                        id:cursos_data[i].id,
                        selected:'si',
                        users:new_id
                    })
                }
            }
        }
    }else{
        if(charlas_data.length==0){
            matricular_usuario = false
        }else{
            matricular_usuario = true
            for(i = 0;i<charlas_data.length;i++){
                collection.push({
                    id:charlas_data[i],
                    users:new_id
                })
            }
        }
    }

    //console.log(matricular_usuario)
    if(matricular_usuario){
        console.log(collection)
        $.ajax({
            method: 'POST',
            url: url,
            data: {
                datos:JSON.stringify(collection),
            },
            success: function(response){
                var response_data = JSON.parse(response)
                if(response_data.status=='success'){
                    registrarUsuarioFinal(true)
                }else{
                    unsetLoader()
                    openModalAlert({
                        status:'warning',
                        title:'Algo salió mal',
                        text:'No se pudo matricular al estudiante'
                    })
                }
            },
            error: function(xhr, status, error){
                unsetLoader()
                openModalAlert({
                    status:'warning',
                    title:'Algo salió mal',
                    text:'Ocurrió un error tratando de matricular al estudiante'
                })
            }
        })
    }else{
        registrarUsuarioFinal(false)
    }
}

function registrarUsuarioFinal(inscripcion){
    unsetLoader()

    if(inscripcion){
        openModalAlert({
            status:'success',
            title:'¡Éxito!',
            text:"El usuario se ha guardado correctamente",
            action:'confirmMatricularCorreo'
        });
    }else{
        openModalAlert({
            status:'success',
            title:'¡Éxito!',
            text:"El usuario se ha guardado correctamente",
            action:'confirmEnviarCorreo'
        });
    }
}

function confirmEnviarCorreo(){//singular
    closeModalAlert()
    openModalConfirm({
        title:'Enviar correo',
        text:'¿Desea enviar un correo electrónico al usuario para notificar el registro a la plataforma?',
        actionok:'enviarCorreoRegistro',
        paramsok:0,
        actionko:'reloadPage'
    })
}

function confirmMatricularCorreo(){//singular
    closeModalAlert()
    openModalConfirm({
        title:'Enviar correo',
        text:'¿Desea enviar un correo electrónico al usuario para notificar la inscripción a los cursos?',
        actionok:'enviarCorreoMatricula',
        paramsok:0,
        actionko:'reloadPage'
    })
}

////////////////////////////////////////

function eliminarUsuario(){
    var item_selected = getRadioChecked('tabla-usuarios','usuario')
    if(item_selected==0){
        openModalAlert({
            status:'warning',
            title:'¡Aún no!',
            text:"Debes seleccionar un usuario de la tabla"
        })
    }else{
        openModalConfirm({
            text:'¿Realmente desea eliminar este usuario?',
            actionok:'eliminarUsuario2'
        })   
    }
}

function eliminarUsuario2(){
    closeModalConfirm()
    //var tbdoy_container = getE('tabla-usuarios').getElementsByTagName('tbody')[0]
    //tbdoy_container.removeChild(getE('tabla-usuario-row-'+item_selected))
    setLoader()
    $.ajax({
        url: base+'api/controllers/users.php?action=deleteUser',
        method: 'POST',
        data:{
            id:item_selected
        },
        success: function(response){
            var response_data = JSON.parse(response)
            if(response_data.status=='success'){
                openModalAlert({
                    status:'success',
                    title:'¡Éxito!',
                    text:"El usuario se ha eliminado correctamente",
                    action:'reloadPage'
                });
                
            }else{
                console.log(response)
                openModalAlert({
                    status:'warning',
                    title:'¡Algo salió mal!',
                    text:"No se pudo eliminar el usuario"
                });
            }
            unsetLoader()
        },
        error: function(xhr, status, error) {
            console.log("Error de servidor");
            console.log(xhr);
            unsetLoader()
        }
    })
}

////////////////////////////////////////

function guardarUsuariosMasivo(){
    if(usuarios_json.length>0){
        setLoader()
        $.ajax({
            url: base+'api/controllers/users.php?action=saveUsers',
            method: 'POST',
            data:{
                users:JSON.stringify(usuarios_json)
            },
            success: function(response){
                var response_data = JSON.parse(response)
                if(response_data.status=='success'){
                    //asignar cursos
                    guardarUsuariosMasivo2(response_data.data)
                }else{
                    unsetLoader()
                    openModalAlert({
                        status:'warning',
                        title:'¡Algo salió mal!',
                        text:"No se pudo registrar los usuarios"
                    });
                }
            },
            error: function(xhr, status, error) {
                unsetLoader()
                console.log("Error de servidor");
                console.log(xhr);
                unsetLoader()
            }
        })
    }else{
        openModalAlert({
            status:'warning',
            title:'Datos incompletos',
            text:'No se ha cargado la lista de usuarios'
        })
    }
}

function guardarUsuariosMasivo2(ids_collection){
    charlas_data = getDropdownData('cursos-dropdown-2')
    if(charlas_data.length>0){
        var collection = []
        for(i = 0;i<charlas_data.length;i++){
            var users = []
            for(j = 0;j<ids_collection.length;j++){
                users.push(ids_collection[j])
            }
            collection.push({
                id:charlas_data[i],
                users:users
            })
        }
        $.ajax({
            method: 'POST',
            url: base+'api/controllers/courses_users.php?action=saveCoursesUsers',
            data: {
                datos:JSON.stringify(collection),
            },
            success: function(response){
                var response_data = JSON.parse(response)
                if(response_data.status=='success'){
                    guardarUsuariosMasivoFinal(true)
                }else{
                    unsetLoader()
                    openModalAlert({
                        status:'warning',
                        title:'Algo salió mal',
                        text:'No se pudo matricular a los estudiantes'
                    })
                }
            },
            error: function(xhr, status, error){
                unsetLoader()
                openModalAlert({
                    status:'warning',
                    title:'Algo salió mal',
                    text:'Ocurrió un error tratando de matricular a los estudiantes'
                })
            }
        })
    }else{
        guardarUsuariosMasivoFinal(false)
    }
    
}

function guardarUsuariosMasivoFinal(inscripcion){
    unsetLoader()
    
    if(inscripcion){
        openModalAlert({
            status:'success',
            title:'¡Éxito!',
            text:"Se han registrado los usuarios",
            action:'confirmMatricularCorreo2'
        });
    }else{
        openModalAlert({
            status:'success',
            title:'¡Éxito!',
            text:"Se han registrado los usuarios",
            action:'confirmEnviarCorreo2'
        });
    }
}

function confirmMatricularCorreo2(){//plural
    closeModalAlert()
    openModalConfirm({
        title:'Enviar correo',
        text:'¿Desea enviar un correo electrónico a los usuario para notificar la inscripción a los cursos?',
        actionok:'enviarCorreoMatricula2',
        paramsok:0,
        actionko:'reloadPage'
    })
}

function confirmEnviarCorreo2(){//plural
    closeModalAlert()
    openModalConfirm({
        title:'Enviar correo',
        text:'¿Desea enviar un correo electrónico a los usuarios para notificar el registro?',
        actionok:'enviarCorreoRegistro2',
        paramsok:0,
        actionko:'reloadPage'
    })
}


function closeModalMasivo(){
    //limpiar
    getE('modal-cursos-preview-2').innerHTML = ''
    cleanDropdown('cursos-dropdown-2')
    resetFileInput('lista-usuarios-txt')
    usuarios_json = []
    
    getE('modal-tabla-preview-tab').className = 'modal-preview-tabla modal-preview-tabla-off'
    closeModal()
}

function closeModalIndividual(){
    //limpiar
    getE('modal-cursos-preview-1').innerHTML = ''
    //cleanDropdown('cursos-dropdown-1')
    closeModal()
    editing_usuario = false;
    editing_usuario_id = 0;
    editing_usuario_courses = [];
}