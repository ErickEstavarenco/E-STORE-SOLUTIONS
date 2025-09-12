document.querySelector('.loginform').addEventListener('submit', function(event) {
    event.preventDefault(); // Impede o envio do formulário

    const email = document.getElementById('email').value;
    const senha = document.getElementById('senha').value;
    const mensagem = document.getElementById('mensagem-login');

    // Exemplo de login fictício (você pode substituir por validação real)
    const emailCorreto = 'admin@email.com';
    const senhaCorreta = '1234';

    if (email === emailCorreto && senha === senhaCorreta) {
        mensagem.textContent = 'Login realizado com sucesso!';
        mensagem.style.color = 'green';

        // Aqui você pode redirecionar o usuário, se quiser:
        // window.location.href = '/pagina-protegida.html';
    } else {
        mensagem.textContent = 'E-mail ou senha incorretos.';
        mensagem.style.color = 'red';
    }
});
