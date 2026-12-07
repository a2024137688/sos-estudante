// Pesquisa de receitas (receitas.html):
// à medida que se escreve, esconde os cartões cujo nome não tem o texto procurado.

const campoPesquisa = document.getElementById('pesquisa');
const cartoes = document.querySelectorAll('.cartao-receita');
const semResultados = document.getElementById('sem-resultados');

// Tira acentos e maiúsculas, para "Frango" e "frango" darem o mesmo resultado
function normalizar(texto) {
    return texto.normalize('NFD').replace(/[̀-ͯ]/g, '').toLowerCase().trim();
}

if (campoPesquisa) {
    campoPesquisa.addEventListener('input', function () {
        const procura = normalizar(campoPesquisa.value);
        let visiveis = 0;

        cartoes.forEach(function (cartao) {
            const nome = normalizar(cartao.querySelector('h3').textContent);
            const mostrar = nome.includes(procura);
            cartao.hidden = !mostrar;
            if (mostrar) {
                visiveis++;
            }
        });

        // Mensagem quando nenhuma receita corresponde à pesquisa
        semResultados.hidden = visiveis > 0;
    });
}
