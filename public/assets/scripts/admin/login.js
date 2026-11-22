function loginAdmin(action){
    var usuario = getE('usuario-txt').value
    var password = getE('password-txt').value

    if(is_empty(usuario)||is_empty(password)){
        openModalAlert({
            status:'warning',
            title:'¡No tan rápido!',
            text:"Debes escribir los datos para iniciar sesión"
        });
    }else{
        $.ajax({
            method: 'POST',
            url: base+'api/controllers/admin.php?action=login',
            data:{
                usuario:btoa(unescape(encodeURIComponent(usuario))),
                password:btoa(unescape(encodeURIComponent(password)))
            },
            success: function(response){
                var response_data = JSON.parse(response)
                if(response_data.status=='success'){
                    window.location.href = './usuarios.php';
                }else{
                    openModalAlert({
                        status:'warning',
                        title:'Datos incorrectos!',
                        text:response_data.data
                    });
                }
            },
            error: function(xhr, status, error) {
                console.log("Error de servidor");
                console.log(xhr);
            }
        })
    }
}