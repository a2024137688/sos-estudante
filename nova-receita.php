<?php
// Publicar uma receita (nova-receita.php)
// Formulário para quem tem conta partilhar uma receita sua.
// Ao gravar: valida tudo, guarda a fotografia em img/receitas/
// e grava a receita, os ingredientes, os passos e as categorias de uma vez (transação).

require __DIR__ . '/inc/sessao.php';

// Só para quem entrou
if (!$utilizador) {
    header('Location: entrar.php?voltar=nova-receita.php');
    exit;
}

const FOTO_MAX_BYTES = 2 * 1024 * 1024;              // 2 MB (o limite normal do PHP)
const PASTA_FOTOS    = __DIR__ . '/img/receitas';     // onde ficam as fotografias enviadas


// Conta as letras de um texto, contando bem os acentos ("Média" = 5 letras).
// Faz o mesmo que contarLetras(), mas não precisa da extensão mbstring.
function contarLetras(string $texto): int
{
    return preg_match_all('/./us', $texto);
}

// Categorias para as caixas de escolha
$categorias = $bd->query('SELECT * FROM categorias ORDER BY id')->fetchAll();

// Valores do formulário (vazios da primeira vez; preenchidos se houver erros)
$dados = [
    'nome' => '', 'dificuldade' => 'Fácil', 'tempo' => '', 'preco' => '',
    'ingredientes' => '', 'passos' => '', 'dica' => '', 'categorias' => [],
];
$erros = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // 1. Ler o que veio do formulário
    $dados['nome']         = trim($_POST['nome'] ?? '');
    $dados['dificuldade']  = $_POST['dificuldade'] ?? '';
    $dados['tempo']        = trim($_POST['tempo'] ?? '');
    $dados['preco']        = trim($_POST['preco'] ?? '');
    $dados['ingredientes'] = trim($_POST['ingredientes'] ?? '');
    $dados['passos']       = trim($_POST['passos'] ?? '');
    $dados['dica']         = trim($_POST['dica'] ?? '');
    $dados['categorias']   = array_map('intval', $_POST['categorias'] ?? []);

    // Ingredientes e passos: um por linha → lista sem linhas vazias
    $listaIngredientes = array_values(array_filter(array_map('trim', explode("\n", $dados['ingredientes']))));
    $listaPassos       = array_values(array_filter(array_map('trim', explode("\n", $dados['passos']))));

    // Aceitar "3,50" e "3.50"
    $preco = filter_var(str_replace(',', '.', $dados['preco']), FILTER_VALIDATE_FLOAT);
    $tempo = filter_var($dados['tempo'], FILTER_VALIDATE_INT);

    // 2. Validar cada campo
    if (contarLetras($dados['nome']) < 3 || contarLetras($dados['nome']) > 80) {
        $erros['nome'] = 'O nome tem de ter entre 3 e 80 caracteres.';
    }
    if (!in_array($dados['dificuldade'], ['Fácil', 'Média', 'Difícil'], true)) {
        $erros['dificuldade'] = 'Escolhe a dificuldade.';
    }
    if ($tempo === false || $tempo < 1 || $tempo > 300) {
        $erros['tempo'] = 'Indica o tempo em minutos (de 1 a 300).';
    }
    if ($preco === false || $preco <= 0 || $preco > 50) {
        $erros['preco'] = 'Indica o preço em euros, por exemplo 3,50.';
    }
    if (count($listaIngredientes) === 0) {
        $erros['ingredientes'] = 'Escreve pelo menos um ingrediente.';
    }
    if (count($listaPassos) === 0) {
        $erros['passos'] = 'Escreve pelo menos um passo.';
    }
    if (contarLetras($dados['dica']) > 300) {
        $erros['dica'] = 'A dica pode ter no máximo 300 caracteres.';
    }
    // Só aceitar ids de categorias que existem mesmo
    $idsValidos = array_column($categorias, 'id');
    $dados['categorias'] = array_values(array_intersect($dados['categorias'], $idsValidos));

    // 3. Validar a fotografia (como o professor faz no admin)
    $foto = $_FILES['fotografia'] ?? null;
    $extensao = null;
    if (!$foto || $foto['error'] === UPLOAD_ERR_NO_FILE) {
        $erros['fotografia'] = 'Escolhe uma fotografia da receita.';
    } elseif ($foto['error'] === UPLOAD_ERR_INI_SIZE || $foto['error'] === UPLOAD_ERR_FORM_SIZE
              || $foto['size'] > FOTO_MAX_BYTES) {
        $erros['fotografia'] = 'A fotografia tem mais de 2 MB. Reduz o tamanho (por exemplo no Paint).';
    } elseif ($foto['error'] !== UPLOAD_ERR_OK || !is_uploaded_file($foto['tmp_name'])) {
        $erros['fotografia'] = 'Não foi possível receber a fotografia. Tenta outra vez.';
    } else {
        // getimagesize lê o tipo REAL do conteúdo (não confia no nome do ficheiro)
        $info = getimagesize($foto['tmp_name']);
        $tipos = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
        if ($info === false || !isset($tipos[$info['mime']])) {
            $erros['fotografia'] = 'A fotografia tem de ser JPEG, PNG ou WebP.';
        } else {
            $extensao = $tipos[$info['mime']];
        }
    }

    // 4. Tudo certo: guardar a fotografia e a receita
    if (!$erros) {
        // Nome do ficheiro inventado pelo site (nunca o nome enviado): u<id>-<aleatório>.jpg
        if (!is_dir(PASTA_FOTOS)) {
            mkdir(PASTA_FOTOS, 0775, true);
        }
        $nomeFicheiro = 'u' . $utilizador['id'] . '-' . bin2hex(random_bytes(6)) . '.' . $extensao;
        $caminhoFoto  = PASTA_FOTOS . '/' . $nomeFicheiro;

        if (!move_uploaded_file($foto['tmp_name'], $caminhoFoto)) {
            $erros['fotografia'] = 'Não foi possível guardar a fotografia.';
        } else {
            // Transação: ou fica tudo gravado (receita + ingredientes + passos + categorias),
            // ou não fica nada. Nunca uma receita a meio.
            $bd->beginTransaction();
            try {
                $consulta = $bd->prepare(
                    'INSERT INTO receitas (utilizador_id, nome, dificuldade, tempo, preco, imagem, imagem_alt, dica)
                     VALUES (?, ?, ?, ?, ?, ?, ?, ?)'
                );
                $consulta->execute([
                    $utilizador['id'],
                    $dados['nome'],
                    $dados['dificuldade'],
                    $tempo,
                    round($preco, 2),
                    'receitas/' . $nomeFicheiro,   // relativo à pasta img/
                    $dados['nome'],                // texto alternativo da imagem
                    $dados['dica'] !== '' ? $dados['dica'] : null,
                ]);
                $novaReceita = (int) $bd->lastInsertId();

                $consulta = $bd->prepare('INSERT INTO ingredientes (receita_id, ordem, texto) VALUES (?, ?, ?)');
                foreach ($listaIngredientes as $i => $texto) {
                    $consulta->execute([$novaReceita, $i + 1, $texto]);
                }

                $consulta = $bd->prepare('INSERT INTO passos (receita_id, ordem, texto) VALUES (?, ?, ?)');
                foreach ($listaPassos as $i => $texto) {
                    $consulta->execute([$novaReceita, $i + 1, $texto]);
                }

                $consulta = $bd->prepare('INSERT INTO receita_categoria (receita_id, categoria_id) VALUES (?, ?)');
                foreach ($dados['categorias'] as $idCategoria) {
                    $consulta->execute([$novaReceita, $idCategoria]);
                }

                $bd->commit(); // tudo certo: fica gravado

                header('Location: receita.php?id=' . $novaReceita);
                exit;
            } catch (PDOException $erro) {
                $bd->rollBack();        // desfaz o que já tinha sido gravado
                unlink($caminhoFoto);   // e apaga a fotografia, que ficou sem receita
                $erros['geral'] = 'Não foi possível gravar a receita. Tenta outra vez.';
            }
        }
    }
}

// Mostra a mensagem de erro de um campo, se houver
function erroDoCampo(array $erros, string $campo): string
{
    return isset($erros[$campo])
        ? '<p class="campo-erro">' . htmlspecialchars($erros[$campo]) . '</p>'
        : '';
}

$paginaAtual = 'minhas';
?>
<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Publicar receita - SOS Estudante</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="icon" href="img/logo.png" type="image/png">
    <link rel="stylesheet" href="css/style.css">
    <script src="js/menu.js" defer></script>
</head>
<body>

<?php require __DIR__ . '/inc/header.php'; ?>

    <main>
        <section class="pagina-formulario formulario-largo">

            <h1>Publicar uma receita</h1>
            <p>Partilha uma receita tua com outros estudantes.</p>

            <!-- enctype="multipart/form-data": obrigatório para enviar ficheiros -->
            <form action="nova-receita.php" method="post" enctype="multipart/form-data"
                  class="formulario" novalidate>

                <?php if (isset($erros['geral'])): ?>
                    <p class="formulario-erro" role="alert"><?= htmlspecialchars($erros['geral']) ?></p>
                <?php elseif ($erros): ?>
                    <p class="formulario-erro" role="alert">Há campos por corrigir. Vê as mensagens a vermelho.</p>
                <?php endif ?>

                <label for="nome">Nome da receita</label>
                <input type="text" id="nome" name="nome" required maxlength="80"
                       value="<?= htmlspecialchars($dados['nome']) ?>">
                <?= erroDoCampo($erros, 'nome') ?>

                <!-- Dificuldade, tempo e preço lado a lado -->
                <div class="campos-lado-a-lado">
                    <div>
                        <label for="dificuldade">Dificuldade</label>
                        <select id="dificuldade" name="dificuldade">
                            <?php foreach (['Fácil', 'Média', 'Difícil'] as $opcao): ?>
                                <option<?= $dados['dificuldade'] === $opcao ? ' selected' : '' ?>><?= $opcao ?></option>
                            <?php endforeach ?>
                        </select>
                        <?= erroDoCampo($erros, 'dificuldade') ?>
                    </div>
                    <div>
                        <label for="tempo">Tempo (minutos)</label>
                        <input type="number" id="tempo" name="tempo" min="1" max="300" required
                               value="<?= htmlspecialchars($dados['tempo']) ?>">
                        <?= erroDoCampo($erros, 'tempo') ?>
                    </div>
                    <div>
                        <label for="preco">Preço (€)</label>
                        <input type="text" id="preco" name="preco" inputmode="decimal" required
                               placeholder="3,50" value="<?= htmlspecialchars($dados['preco']) ?>">
                        <?= erroDoCampo($erros, 'preco') ?>
                    </div>
                </div>

                <!-- Categorias: pode escolher várias (por isso name="categorias[]") -->
                <fieldset class="opcoes">
                    <legend>Categorias</legend>
                    <?php foreach ($categorias as $categoria): ?>
                        <label>
                            <input type="checkbox" name="categorias[]" value="<?= $categoria['id'] ?>"
                                <?= in_array($categoria['id'], $dados['categorias']) ? 'checked' : '' ?>>
                            <?= htmlspecialchars($categoria['nome']) ?>
                        </label>
                    <?php endforeach ?>
                </fieldset>

                <label for="ingredientes">Ingredientes (um por linha)</label>
                <textarea id="ingredientes" name="ingredientes" rows="6" required
                          placeholder="200 g de massa&#10;1 lata de atum"><?= htmlspecialchars($dados['ingredientes']) ?></textarea>
                <?= erroDoCampo($erros, 'ingredientes') ?>

                <label for="passos">Modo de preparação (um passo por linha)</label>
                <textarea id="passos" name="passos" rows="6" required
                          placeholder="Cozer a massa em água com sal.&#10;Misturar com o atum."><?= htmlspecialchars($dados['passos']) ?></textarea>
                <?= erroDoCampo($erros, 'passos') ?>

                <label for="dica">Dica económica (opcional)</label>
                <textarea id="dica" name="dica" rows="2" maxlength="300"><?= htmlspecialchars($dados['dica']) ?></textarea>
                <?= erroDoCampo($erros, 'dica') ?>

                <label for="fotografia">Fotografia (JPEG, PNG ou WebP, até 2 MB)</label>
                <input type="file" id="fotografia" name="fotografia" required
                       accept="image/jpeg,image/png,image/webp">
                <?= erroDoCampo($erros, 'fotografia') ?>

                <button type="submit" class="botao-receita">Publicar receita</button>
            </form>

        </section>
    </main>

<?php require __DIR__ . '/inc/footer.php'; ?>

</body>
</html>