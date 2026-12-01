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
    
    var nombre_val = getE('nombre-inp').value
    var descripcion_val = getE('descripcion-inp').value
    var tiempo_inp = getE('tiempo-inp').value
    var tiempo2_sel = getE('tiempo2-sel').value
    var encargados_list = getDropdownItems('dropdown-encargado')
    var curso_ids = getE('curso_ids').value
    
    if(
        is_empty(nombre_val)||
        charlas_data.length==0
    ){
        openModalAlert({
            status:'warning',
            title:'Campos sin diligenciar',
            text:'Por favor asegúrate de diligenciar:<br>• Un nombre<br>Fecha para el curso'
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
                    actualizarFinal()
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
    
    //mirar si eliminó contenidos
    if(contenidos_data_originales!=contenidos_data){
        //verificar si hay contenidos nuevos
        var contenidos_nuevos = 0
        for(i = 0;i<contenidos_data.length;i++){
            if(!contenidos_data[i].heredado){
                contenidos_nuevos++
            }
        }
    
        if(contenidos_nuevos>0){
            //mirar si hay contenidos editados
            var contenidos_editados = 0
            for(i = 0;i<contenidos_data.length;i++){
                if(contenidos_data[i].heredado){
                    if(contenidos_data[i].file){
                        //es heredado y hay un archivo nuevo
                        contenidos_editados++
                    }
                }
            }

            if(contenidos_editados>0){
                actualizarCurso5()
            }else{
                actualizarFinal()
            }
        }else{
            actualizarFinal()
        }
    }else{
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
        text:'Ya puedes ir a la sección de curso y descargar los códigos QR para la asistencia y finalización'
    })
}
