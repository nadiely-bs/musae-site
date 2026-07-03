document.addEventListener("DOMContentLoaded", () => {
    const botoesAbrirModal = document.querySelectorAll('.abrirModalLogin'); 
    const modal = document.getElementById('modalLogin');
    const fecharModal = document.getElementById('fecharModalLogin');

    // monitora cliques para abrir o modal
    if (botoesAbrirModal.length > 0 && modal) {
        botoesAbrirModal.forEach(botao => {
            botao.addEventListener('click', function(event) {
                event.preventDefault();
                modal.style.display = 'flex';
            });
        });
    }

    // monitora cliques no botão de fechar
    if (fecharModal && modal) {
        fecharModal.addEventListener('click', function() {
            modal.style.display = 'none';
        });
    }

    // monitora cliques fora da área do modal para fechar
    window.addEventListener('click', function(event) {
        if (event.target === modal) {
            modal.style.display = 'none';
        }
    });

    // ativação automática em casos de erro
    if (modal && modal.dataset.abrir === "true") {
        modal.style.display = 'flex';

        // se o login teve sucesso, fecha o modal automaticamente após 2 segundos
        if (modal.dataset.tipo === 'sucesso') {
            setTimeout(() => {
                modal.style.display = 'none';
            }, 2000);
        }
    }
});