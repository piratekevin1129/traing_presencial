<div id="confirm" class="confirm-off">
    <div id="confirm-dialog">
        <div class="confirm-icon">
            <div></div>
        </div>
        <h1 id="confirm-alert-title"></h1>
        <div id="confirm-alert-text"></div>
        <div class="confirm-botones-col">
            <button id="confirm-ok-btn" onclick="closeModalConfirm()">
                <div></div>
                <span>Aceptar</span>
            </button>
            <button id="confirm-ko-btn" onclick="closeModalConfirm()">
                <div></div>
                <span>Cancelar</span>
            </button>
        </div>
    </div>
</div>

<script>
    function openModalConfirm(data){
        if(data.title!=undefined&&data.title!=null){
            getE('confirm-alert-title').innerHTML = data.title
        }else{
            getE('confirm-alert-title').innerHTML = '¿Está seguro?'
        }
        
        getE('confirm-alert-text').innerHTML = data.text
    
        if(data.actionok!=undefined&&data.actionok!=null){
            if(data.paramsok!=undefined&&data.paramsok!=null){
                getE('confirm-ok-btn').setAttribute('onclick',String(data.actionok+'('+data.paramsok+')'))
            }else{
                getE('confirm-ok-btn').setAttribute('onclick',String(data.actionok+'()'))
            }
        }else{
            getE('confirm-ok-btn').setAttribute('onclick','closeModalConfirm()')
        }

        if(data.actionko!=undefined&&data.actionko!=null){
            getE('confirm-ko-btn').setAttribute('onclick',String(data.actionko+'()'))
        }else{
            getE('confirm-ko-btn').setAttribute('onclick','closeModalConfirm()')
        }
    
        getE('confirm').className = 'confirm-on'
    }
    
    function closeModalConfirm(){
        getE('confirm').className = 'confirm-off'
    }
</script>