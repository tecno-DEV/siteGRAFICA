document.getElementById('form-contato').addEventListener('submit', function(event) {
    // Impede a página de recarregar
    event.preventDefault();

    // Coleta os dados do formulário
    const formData = new FormData(this);

    // Envia os dados para o arquivo PHP de forma assíncrona
    fetch('enviar.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json()) // Converte a resposta do PHP para JSON
    .then(dados => {
        if (dados.sucesso) {
            alert(dados.mensagem);
            document.getElementById('form-contato').reset(); // Limpa os campos do formulário
        } else {
            alert('Erro: ' + dados.mensagem);
        }
    })
    .catch(error => {
        console.error('Erro na requisição:', error);
        alert('Ocorreu um erro ao enviar a solicitação. Tente novamente.');
    });
});
