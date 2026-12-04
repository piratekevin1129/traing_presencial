function enviarCorreoRegistro(p){
    closeModalConfirm()
    setLoader()
    //obtener documentos o documento
    var docs = []
    docs.push(String(getE('numero-documento-txt').value))

    sendMailRegistro(p,docs)
}
function enviarCorreoMatricula(p){
    closeModalConfirm()
    setLoader()
    //obtener documentos o documento
    var docs = []
    docs.push(String(getE('numero-documento-txt').value))

    sendMailMatricula(p,docs)
}

function enviarCorreoRegistro2(p){
    closeModalConfirm()
    setLoader()
    //obtener documentos o documento
    var docs = []

    for(var d = 0;d<usuarios_json.length;d++){
        docs.push(String(usuarios_json[d].documento))
    }
    
    sendMailRegistro(p,docs)
    closeModalMasivo()
}
function enviarCorreoMatricula2(p){
    closeModalConfirm()
    setLoader()
    //obtener documentos o documento
    var docs = []

    for(var d = 0;d<usuarios_json.length;d++){
        docs.push(String(usuarios_json[d].documento))
    }

    sendMailMatricula(p,docs)
    closeModalMasivo()
}

//facilitador
function enviarCorreoRegistro3(p){
    closeModalConfirm()
    setLoader()
    //obtener documentos o documento
    var docs = []

    for(var d = 0;d<facilitadores_json.length;d++){
        docs.push(String(facilitadores_json[d].documento))
    }
    
    sendMailRegistro(p,docs)
    closeModalMasivo()
}

function sendMailRegistro(p,docs){
    var action = ''
    if(p==0){
        action = 'registerUsers'
    }else if(p==1){
        action = 'registerTeachers'
    }

    console.log(docs)
    $.ajax({
        method: 'POST',
        url: base+'api/controllers/mail-v2.php?action='+action,
        data:{
            datos:JSON.stringify(docs)
        },
        success: function(response){
            var response_data = JSON.parse(response)
            if(response_data.status=='success'){
                openModalAlert({
                    status:'success',
                    title:'¡Éxito!',
                    text:"El correo se ha enviado correctamente",
                    action:'reloadPage'
                });
            }else{
                openModalAlert({
                    status:'warning',
                    title:'¡Algo salió mal!',
                    text:"No se pudo enviar el correo"
                });
            }
            unsetLoader()
        },
        error: function(xhr, status, error) {
            unsetLoader()
            console.log("Error de servidor");
            console.log(xhr);
        }
    })
}

function sendMailMatricula(p,docs){
    console.log(docs)
    $.ajax({
        method: 'POST',
        url: base+'api/controllers/mail-v2.php?action=suscribeUsers',
        data:{
            datos:JSON.stringify(docs),
            cursos:JSON.stringify(charlas_data)
        },
        success: function(response){
            var response_data = JSON.parse(response)
            if(response_data.status=='success'){
                openModalAlert({
                    status:'success',
                    title:'¡Éxito!',
                    text:"El correo se ha enviado correctamente",
                    action:'reloadPage'
                });
            }else{
                openModalAlert({
                    status:'warning',
                    title:'¡Algo salió mal!',
                    text:"No se pudo enviar el correo"
                });
            }
            unsetLoader()
        },
        error: function(xhr, status, error) {
            unsetLoader()
            console.log("Error de servidor");
            console.log(xhr);
        }
    })
}