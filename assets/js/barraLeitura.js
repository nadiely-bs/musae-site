window.onscroll = function() {
    calcularProgressoLeitura();
};

function calcularProgressoLeitura() {
    // pega a quantidade de pixels já rolada para baixo
    var elementoRolado = document.documentElement.scrollTop || document.body.scrollTop;
    
    // calcula a altura total rolável da página. scrollHeight é a altura total e o outro é a altura visível
    var alturaTotal = document.documentElement.scrollHeight - document.documentElement.clientHeight;
    
    // transforma em porcentagem de 0 a 100
    var porcentagem = (elementoRolado / alturaTotal) * 100;
    
    // aplica a porcentagem na largura da barrinha
    document.getElementById("barraLeitura").style.width = porcentagem + "%";
}