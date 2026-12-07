// Menu do telemóvel: abre e fecha a lista de links
// quando se carrega no botão "Menu" do cabeçalho.
const botaoMenu = document.getElementById('menu-botao');
const menuPrincipal = document.getElementById('menu-principal');

if (botaoMenu && menuPrincipal) {
    botaoMenu.addEventListener('click', function () {
        const aberto = menuPrincipal.classList.toggle('aberto');
        botaoMenu.setAttribute('aria-expanded', aberto);
    });
}
