document.addEventListener('DOMContentLoaded', () => {
    const params = new URLSearchParams(window.location.search);
    if (params.has('erro')) {
        const mensagens = {
            senhas_diferentes: 'As senhas não coincidem!',
            email_existente: 'Este e-mail já está cadastrado.',
            invalido: 'E-mail ou senha incorretos.'
        };
        alert(mensagens[params.get('erro')] || 'Ocorreu um erro.');
    }
    if (params.has('sucesso')) {
        alert('Conta criada com sucesso! Faça seu login.');
    }
    
    const inputBusca = document.querySelector('input[type="text"]');
    const cardsLivros = document.querySelectorAll('.livro-card'); 

    if (inputBusca && cardsLivros.length > 0) {
        inputBusca.addEventListener('input', (e) => {
            const termo = e.target.value.toLowerCase();
            cardsLivros.forEach(card => {
                const texto = card.innerText.toLowerCase();
                card.style.display = texto.includes(termo) ? 'block' : 'none';
            });
        });
    }

    const btnSalvar = document.getElementById('btn-salvar-livro');
    if (btnSalvar) {
        btnSalvar.addEventListener('click', async () => {
            const livroId = btnSalvar.dataset.id;
            const resposta = await fetch('php/favoritar.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ livro_id: livroId })
            });
            const resultado = await resposta.json();
            if (resultado.status === 'nao_logado') {
                window.location.href = 'login.html';
            } else if (resultado.status === 'salvo') {
                btnSalvar.textContent = '✓ Livro salvo nos favoritos';
            } else if (resultado.status === 'removido') {
                btnSalvar.textContent = 'Salvar este livro';
            }
        });
    }
});

