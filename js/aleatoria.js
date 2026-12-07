// Botão "Não sei o que comer": abre uma receita escolhida ao calhas.
// Quando houver uma receita nova, basta juntar a página a esta lista.
const paginasReceitas = [
    'receita.html',
    'wrap-frango.html',
    'arroz-salteado.html'
];

const botaoAleatoria = document.getElementById('receita-aleatoria');

if (botaoAleatoria) {
    botaoAleatoria.addEventListener('click', function (evento) {
        evento.preventDefault(); // não seguir o link normal (receitas.html)
        const indice = Math.floor(Math.random() * paginasReceitas.length);
        window.location.href = paginasReceitas[indice];
    });
}
