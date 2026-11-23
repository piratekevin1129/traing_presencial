function enviarCorreoRegistro(p){
    closeModalConfirm()
    setLoader()
    //obtener documentos o documento
    var docs = []
    docs.push(getE('numero-documento-txt').value)

    var action = ''
    if(p==0){
        action = 'registerUsers'
    }else if(p==1){
        action = 'registerTeachers'
    }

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