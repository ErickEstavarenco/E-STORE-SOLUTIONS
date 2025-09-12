document.addEventListener('DOMContentLoaded', function()
{
    const logoutBtn = document.getElementById('logout-btn');

    if (logoutBtn){
        logoutBtn.addEventListener('click', function(event){
            //Previne o comportamento padrão do link
            event.preventDefault();

            //Lógica de logout
            const userConfirmed = confirm("Tem certeza que deseja sair?");

            if (userConfirmed){
                //Aqui redireciona o usuario para a página de login
                window.location.href = '/site/tela-de-login/login.html';
                alert("Você saiu da sua conta.");
            }
        });
    }

    //Funcionalidade para o botão de "Adicionar novo endereço"
    if (addAddressBtn && shippingAddressSection) {
        addAddressBtn.addEventListener('click', function(){
            //Cria um novo elemento div para o endereço
            const newAddresItem = document.createElement('div');
            newAddresItem.classList.add('address-item');

    //Pergunta ao usuário para inserir o endereço
    const street = prompt("Insira a rua e número: ");
    const city = prompt("Insira a cidade, estado e CEP: ");

        if(street && city){
            newAddresItem.innerHTML = `
            <p>${street}</p>
            <p>${city}</p>
            <button class="edit-address-btn" style="background: none; boreder: none; cursor: pointer;">

            <i class="material-icons" style="font-size: 20px;">edit</i>
            </button>`;

            // Encontra o elemento antes do qual o novo endereço será inserido
            const addBtnContainer = addAddressBtn.parentNode;

            //Insere o novo endereço logo antes do botão "Adicionar"
            shippingAddressSection.insertBefore(newAddressItem, addAddressBtn);

            // Adicionar um listener para o novo botão de "Editar"
            const editBtn = newAddresItem.querySelector('.edit-address-btn');

            editBtn.addEventListener('click', function(){
                alert("Função de adição do endereço ativada!");
            // Lógica para abrir um formulário de edição
            });

        }else{
            alert("Operação cancelada. Nenhuma informação foi inserida.");
        }
        });
    }
});
