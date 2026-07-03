function buscar() {
    const input = document.getElementById('campoBusca').value.toLowerCase().trim();
    const cards = document.querySelectorAll('.card-item');
    const mensagem = document.getElementById('mensagemNaoEncontrado');
    
    // variável que conta quantos itens foram encontrados
    let totalVisiveis = 0;

    cards.forEach(card => {
        const nome = card.querySelector('h3').innerText.toLowerCase();

        if (nome.includes(input)) {
            card.style.display = "";
            totalVisiveis++;
        } 
        else {
            card.style.display = "none"; // esconde
        }
    });

    if (totalVisiveis === 0) {
        mensagem.style.display = "block";
    } 
    else {
        mensagem.style.display = "none";
    }
}