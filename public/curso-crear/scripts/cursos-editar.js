function createCharlas(){
    current_charla = 0
    for(i = 0;i<charlas_data.length;i++){
        getE('calendario-date-'+charlas_data[i].fecha).className = 'dia-escogido'

        for(j = 0;j<charlas_data[i].estudiantes.length;j++){
            var u_inpu = getE('usuario-check-'+charlas_data[i].estudiantes[j])
            u_inpu.checked = true
            //matricularUsuario(u_inpu)
        }

        getE('calendario-date-'+charlas_data[i].fecha).className = 'dia-seleccionado'
    }
}

/************************************************/

function actualizarCurso(btn){
    //btn.disabled = true
    //mirar nombres de los contenidos
    for(i = 0;i<contenidos_data.length;i++){
        contenidos_data[i].nombre = String(getE('contenido-inp-'+contenidos_data[i].id).value)
    }
    
    var nombre_val = getE('nombre-inp').value
    var descripcion_val = getE('descripcion-inp').value
    var tiempo_inp = getE('tiempo-inp').value
    var tiempo2_sel = getE('tiempo2-sel').value
    var encargados_list = getDropdownItems('dropdown-encargado')
    var curso_ids = getE('curso_ids').value
    
    var errores = new Array()

    if(is_empty(nombre_val)){
        errores.push("Escribe un nombre para el curso")
    }
    if(charlas_data.length==0){
        errores.push("Asigna una fecha del calendario para el curso")
    }

    if(tiempo2_sel=='horas'){
        if(tiempo_inp<1||tiempo_inp>12){
            errores.push("El campo de duración del curso debe ser entre 1 y 12 horas")
        }
    }else{
        if(tiempo_inp<1||tiempo_inp>99){
            errores.push("El campo de duración del curso debe ser entre 1 y 99 minutos")
        }
    }

    if(contenidos_data.length==0){
        //nunca va a llegar aqui, pero por si acaso
        errores.push("Debes subir al menos 1 contenido (Imagen, PDF o video)")
    }else{
        //validar contenidos
        var archivos_vacios = 0
        for(i = 0;i<contenidos_data.length;i++){
            if(is_empty(contenidos_data[i].nombre)){
                archivos_vacios++
            }else{
                if(!contenidos_data[i].file){
                    if(!contenidos_data[i].heredado){
                        archivos_vacios++
                    }
                }
            }
        }
        if(archivos_vacios>0){
            errores.push("Verifica que todos los temas en la sección de <span>Contenidos</span> tengan su respectivo material de estudio (pdf, video, excel, otro) y nombre")
        }
    }


    if(errores.length>0){
        var errores_txt = errorsToString(errores)
        
        openModalAlert({
            status:'warning',
            title:'Antes de guardar...',
            text:errores_txt
        })
    }else{
        setLoader()
        $.ajax({
            method: 'POST',
            url: base+'api/controllers/courses.php?action=updateCourse',
            data: {
                courseid:curso_ids,
                nombre:nombre_val,
                descripcion:descripcion_val,
                tiempo:parseInt(tiempo_inp),
                tiempo2:tiempo2_sel,
                encargados:JSON.stringify(encargados_list),
                charlas:JSON.stringify(charlas_data)
            },
            success: function(response){
                var response_data = JSON.parse(response)
                if(response_data.status=='success'){
                    //guardar usuarios registrados
                    actualizarCurso2()
                }else{
                    unsetLoader()
                    openModalAlert({
                        status:'warning',
                        title:'Algo salió mal',
                        text:'No se pudo actualizar el curso'
                    })
                }
            },
            error: function(xhr, status, error){
                unsetLoader()
                openModalAlert({
                    status:'warning',
                    title:'Algo salió mal',
                    text:'Ocurrió un error tratando de actualizar el curso'
                })
            }
        })
    }
}

function actualizarCurso2(){
    var curso_ids = getE('curso_ids').value
    var imagen_val = getE('imagen-inp')
    var users = []
    for(j = 0;j<charlas_data[current_charla].estudiantes.length;j++){
        users.push(charlas_data[current_charla].estudiantes[j])
    }
    var collection = [{
        id:curso_ids,
        users:users
    }]

    $.ajax({
        method: 'POST',
        url: base+'api/controllers/courses_users.php?action=updateCourseUsers',
        data: {
            datos:JSON.stringify(collection),
        },
        success: function(response){
            var response_data = JSON.parse(response)
            if(response_data.status=='success'){
                //guardar imagen
                if(imagen_val.files.length<=0){
                    actualizarCurso4()
                }else{
                    actualizarCurso3()
                }
            }else{
                unsetLoader()
                openModalAlert({
                    status:'warning',
                    title:'Algo salió mal',
                    text:'No se pudo actualizar el registro a los estudiantes'
                })
            }
        },
        error: function(xhr, status, error){
            unsetLoader()
            openModalAlert({
                status:'warning',
                title:'Algo salió mal',
                text:'Ocurrió un error tratando de actualizar el registro de los estudiantes'
            })
        }
    })
}

function actualizarCurso3(){
    var datosimagen = new FormData(getE('curso-img-form'));

    $.ajax({
        url: base+'api/controllers/courses.php?action=saveCoursesImage',
        type: 'POST',
        data: datosimagen,
        contentType: false,
        processData: false,
        success: function(response) {
            var response_data = JSON.parse(response)
            if(response_data.status=='success'){
                actualizarCurso4()
            }else{
                unsetLoader()
                openModalAlert({
                    status:'warning',
                    title:'Algo salió mal',
                    text:'No se pudo actualizar la imagen del curso'
                })
            }
        },
        error: function(xhr, status, error) {
            unsetLoader()
            openModalAlert({
                status:'warning',
                title:'Algo salió mal',
                text:'Ocurrió un error actualizando la imagen del curso'
            })
        }
    });
}

function actualizarCurso4(){
    //actualizar contenidos
    
    //verificar si hay contenidos nuevos, si editó alguno o si eliminó alguno
    var contenidos_editados = 0
    for(i = 0;i<contenidos_data.length;i++){
        if(contenidos_data[i].heredado==false){
            //si o si hay nuevos
            contenidos_editados++
        }else{
            if(contenidos_data[i].file){
                //es heredado y cambió un archivo
                contenidos_editados++
            }
        }
    }
    
    if(contenidos_editados>0){
        actualizarCurso5()
    }else{
        console.log("no hay contenidos editados")
        actualizarFinal()
    }
    
}

function actualizarCurso5(){
    var arr_ids = []
    for(var c = 0;c<contenidos_data.length;c++){
        arr_ids.push(contenidos_data[c].id)
    }
    var str_ids = arr_ids.join(",")
    getE('contenidos_ids').value = String(str_ids)
    
    var datoscontenidos = new FormData(getE('contenidos-form'));

    $.ajax({
        url: base+'api/controllers/courses.php?action=updateCoursesContents',
        type: 'POST',
        data: datoscontenidos,
        contentType: false,
        processData: false,
        success: function(response) {
            var response_data = JSON.parse(response)
            if(response_data.status=='success'){
                unsetLoader()
                actualizarFinal()
            }else{
                unsetLoader()
                openModalAlert({
                    status:'warning',
                    title:'Algo salió mal',
                    text:'No se pudo actualizar los contenidos del curso'
                })
            }
        },
        error: function(xhr, status, error) {
            unsetLoader()
            openModalAlert({
                status:'warning',
                title:'Algo salió mal',
                text:'Ocurrió un error actualizando los contenidos del curso'
            })
        }
    });
}

function actualizarFinal(){
    unsetLoader()
    openModalAlert({
        status:'success',
        title:'Curso actualizado con éxito!',
        text:'Puedes ir a la sección "Lista de cursos" para ver todos los detalles'
    })
}
