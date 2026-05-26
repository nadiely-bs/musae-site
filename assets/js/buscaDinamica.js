function buscar() {
    const input = document.getElementById('campoBusca').value.toLowerCase().trim();
    const cards = document.querySelectorAll('.card_receita, .card_artigo');
    const mensagem = document.getElementById('mensagemNaoEncontrado');
    
    // variável para contar quantos itens foram encontrados
    let totalVisiveis = 0;

    cards.forEach(card => {
        const nome = card.querySelector('h3').innerText.toLowerCase();

        if (nome.includes(input)) {
            card.style.display = "";
            totalVisiveis++;
        } 
        else {
            card.style.display = "none"; // econde
        }
    });

    if (totalVisiveis === 0) {
        mensagem.style.display = "block";
    } 
    else {
        mensagem.style.display = "none";
    }
}