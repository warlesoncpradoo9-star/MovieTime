<?php

require_once 'model/Produto.php';
require_once 'model/Contato.php';
require_once 'model/Post.php';

$postModel = new Post();
$posts = $postModel->listar();

$produtoModel = new Produto();
$produtos = $produtoModel->listar();

$ingressos = [];
$combos = [];
$doces = [];

foreach ($produtos as $produto) {

    if ($produto['categoria'] == 'Ingresso') {
        $ingressos[] = $produto;
    }

    if ($produto['categoria'] == 'Combo') {
        $combos[] = $produto;
    }

    if ($produto['categoria'] == 'Doces & Lanches') {
        $doces[] = $produto;
    }
}

?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>MovieTime | Cinema & Entretenimento</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- CSS personalizado -->
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

    <!-- NAVBAR -->
    <nav class="navbar navbar-expand-lg navbar-dark navbar-movietime fixed-top">
        <div class="container">
            <a class="navbar-brand" href="#">🎬 MovieTime</a>
            <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#menu">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="menu">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="#home">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="#sobre">Sobre</a></li>
                    <li class="nav-item"><a class="nav-link" href="#servicos">Serviços</a></li>
                    <li class="nav-item"><a class="nav-link" href="#produtos">Produtos</a></li>
                    <li class="nav-item"><a class="nav-link" href="#blog">Blog</a></li>
                    <li class="nav-item"><a class="nav-link" href="#cadastro">Cadastro</a></li>
                    <li class="nav-item"><a class="nav-link" href="#contato">Contato</a></li>
                    <li class="nav-item"><a class="nav-link" href="#endereco">Endereço</a></li>
                    <li class="nav-item">
                        <a class="nav-link" href="view/meu_carrinho.php">
                            🛒 Meu Carrinho
                        </a>
                    </li>
                    </li>
                    <li class="nav-item ms-3">
                        <a href="view/login.php" class="btn-dashboard-nav">
                            🔐 Dashboard
                        </a>
                    </li>

                </ul>
            </div>
        </div>
    </nav>

    <!-- HOME / CAROUSEL -->
    <section id="home" class="pt-4">
        <div id="carouselCinema" class="carousel slide" data-bs-ride="carousel" data-bs-interval="1500">
            <div class="carousel-inner">
                <div class="carousel-item active">
                    <img src="assets/img/banner1.jpg" class="d-block w-100" alt="Banner 1">
                </div>
                <div class="carousel-item">
                    <img src="assets/img/banner2.jpg" class="d-block w-100" alt="Banner 2">
                </div>
                <div class="carousel-item">
                    <img src="assets/img/banner3.jpg" class="d-block w-100" alt="Banner 3">
                </div>
            </div>
        </div>
    </section>


    <!-- SOBRE -->
    <section id="sobre" class="container py-5">
        <h2 class="text-center mb-4"><b>🎥 Quem Somos</b></h2>

        <p class="text-center">
            O <strong>MovieTime</strong> nasceu da paixão pelo cinema e pela magia que só a
            telona pode proporcionar. Criado com o objetivo de transformar cada sessão
            em uma experiência inesquecível, o MovieTime vai além da exibição de filmes:
            ele conecta pessoas através de histórias. Desde os grandes clássicos que marcaram gerações até os
            lançamentos mais
            aguardados do ano, buscamos oferecer entretenimento de qualidade,
            conforto e tecnologia de ponta para nossos clientes. Acreditamos que o cinema é mais do que diversão — é
            emoção, cultura e
            momentos especiais compartilhados. Por isso, trabalhamos todos os dias
            para que cada visita ao MovieTime seja única.
        </p>


    </section>

    <!-- SERVIÇOS -->
    <section id="servicos" class="py-5">
        <div class="container">
            <h2 class="text-center mb-4"><b>🎟️ Serviços</b></h2>
            <div class="row">

                <!-- Serviço 1 -->
                <div class="col-md-4">
                    <div class="card text-dark h-100">
                        <div class="card-body">
                            <h5><b>Exibição Premium</b></h5>
                            <p>Salas modernas com som e imagem de alta qualidade.</p>
                            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalServico">
                                Saiba mais
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Serviço 2 -->
                <div class="col-md-4">
                    <div class="card text-dark h-100">
                        <div class="card-body">
                            <h5><b>Acesso ao Catálogo de Filmes</b></h5>
                            <p>Explore nosso catálogo completo com filmes em cartaz, lançamentos e clássicos.</p>
                            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalCatalogo">
                                Acessar
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Serviço 3 -->
                <div class="col-md-4">
                    <div class="card text-dark h-100">
                        <div class="card-body">
                            <h5><b>Eventos e Sessões Especiais</b></h5>
                            <p>Pré-estreias, maratonas temáticas e eventos exclusivos para clientes.</p>
                            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalEventos">
                                Ver Eventos
                            </button>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- PRODUTOS -->
    <section id="produtos" class="container py-5">
        <!-- PRODUTOS -->

        <section id="produtos" class="container py-5">

            ```
            <h2 class="text-center mb-5">
                <b>🍿 Produtos MovieTime</b>
            </h2>

            <!-- INGRESSOS -->
            <h3 class="mb-4">
                <b>🎟️ Ingressos</b>
            </h3>

            <div class="row">

                <?php foreach ($ingressos as $produto): ?>

                <div class="col-md-4 mb-4">

                    <div class="card h-100 text-center">

                        <?php if (!empty($produto['imagem'])): ?>

                        <img src="assets/img/<?= $produto['imagem'] ?>" class="card-img-top">

                        <?php endif; ?>

                        <div class="card-body">

                            <h5><?= $produto['nome'] ?></h5>

                            <p><?= $produto['descricao'] ?></p>

                            <p class="fw-bold">
                                R$ <?= number_format($produto['preco'], 2, ',', '.') ?>
                            </p>

                            <a href="controller/CarrinhoController.php?acao=adicionar&id=<?= $produto['id'] ?>"
                                class="btn btn-primary">
                                Comprar
                            </a>

                        </div>

                    </div>

                </div>

                <?php endforeach; ?>

            </div>

            <!-- COMBOS -->
            <h3 class="my-4">
                <b>🍿 Combos</b>
            </h3>

            <div class="row">

                <?php foreach ($combos as $produto): ?>

                <div class="col-md-3 mb-4">

                    <div class="card h-100 text-center">

                        <?php if (!empty($produto['imagem'])): ?>

                        <img src="assets/img/<?= $produto['imagem'] ?>" class="card-img-top">

                        <?php endif; ?>

                        <div class="card-body">

                            <h5><?= $produto['nome'] ?></h5>

                            <p><?= $produto['descricao'] ?></p>

                            <p class="fw-bold">
                                R$ <?= number_format($produto['preco'], 2, ',', '.') ?>
                            </p>

                            <a href="controller/CarrinhoController.php?acao=adicionar&id=<?= $produto['id'] ?>"
                                class="btn btn-success">
                                Comprar
                            </a>

                        </div>

                    </div>

                </div>

                <?php endforeach; ?>

            </div>

            <!-- DOCES -->
            <h3 class="my-4">
                <b>🍫 Doces & Lanches</b>
            </h3>

            <div class="row">

                <?php foreach ($doces as $produto): ?>

                <div class="col-md-3 mb-4">

                    <div class="card h-100 text-center">

                        <?php if (!empty($produto['imagem'])): ?>

                        <img src="assets/img/<?= $produto['imagem'] ?>" class="card-img-top">

                        <?php endif; ?>

                        <div class="card-body">

                            <h5><?= $produto['nome'] ?></h5>

                            <p><?= $produto['descricao'] ?></p>

                            <p class="fw-bold">
                                R$ <?= number_format($produto['preco'], 2, ',', '.') ?>
                            </p>

                            <a href="controller/CarrinhoController.php?acao=adicionar&id=<?= $produto['id'] ?>"
                                class="btn btn-warning">
                                Comprar
                            </a>
                            </a>

                        </div>

                    </div>

                </div>

                <?php endforeach; ?>

            </div>
            ```

        </section>



        <!-- BLOG -->
        <section id="blog" class="py-5">
            <div class="container">

                <h2 class="text-center mb-5">
                    <b>📰 Blog</b>
                </h2>

                <div class="row g-4">

                    <?php foreach ($posts as $post): ?>

                    <?php

$textoBotao = 'Ler Matéria';

if (stripos($post['titulo'], 'Banner') !== false) {
    $textoBotao = 'Confira Agora';
} elseif (stripos($post['titulo'], 'Promo') !== false) {
    $textoBotao = 'Ver Promoções';
} elseif (stripos($post['titulo'], 'Breve') !== false) {
    $textoBotao = 'Ver Estreias';
} elseif (stripos($post['titulo'], 'Lançamento') !== false) {
    $textoBotao = 'Ver Lançamentos';
}

?>

                    <div class="col-md-4">

                        <div class="card h-100">

                            <?php if (!empty($post['imagem'])): ?>
                            <img src="assets/img/<?= $post['imagem'] ?>" class="card-img-top"
                                alt="<?= $post['titulo'] ?>">
                            <?php endif; ?>

                            <div class="card-body d-flex flex-column">

                                <h5 class="card-title">
                                    <?= $post['titulo'] ?>
                                </h5>

                                <p class="card-text">
                                    <?= substr($post['conteudo'], 0, 120) ?>...
                                </p>

                                <button class="btn btn-primary mt-auto" data-bs-toggle="modal"
                                    data-bs-target="#modalPost<?= $post['id'] ?>">
                                    <?= $textoBotao ?>
                                </button>

                            </div>

                        </div>

                    </div>

                    <?php endforeach; ?>

                </div>

            </div>
        </section>


        <!-- CADASTRO -->
        <section id="cadastro" class="container py-5">

            <h2 class="text-center mb-4">
                <b>📝 Cadastro de Clientes</b>
            </h2>

            <form action="controller/ClienteController.php?acao=cadastro_home" method="POST">

                <input type="text" name="nome" class="form-control mb-3" placeholder="Nome completo" required>

                <input type="email" name="email" class="form-control mb-3" placeholder="E-mail" required>

                <input type="text" id="telefone" name="telefone" class="form-control mb-3" placeholder="Telefone"
                    required>

                <input type="text" id="cpf" name="cpf" class="form-control mb-3" placeholder="CPF" required>

                <input type="date" name="data_nascimento" max="<?= date('Y-m-d') ?>" class="form-control mb-3">

                <input type="text" name="endereco" class="form-control mb-3" placeholder="Endereço">

                <input type="text" name="cidade" class="form-control mb-3" placeholder="Cidade">

                <select name="estado" class="form-control mb-3" required>
                    <option value="">Selecione o Estado</option>
                    <option value="AC">Acre</option>
                    <option value="AL">Alagoas</option>
                    <option value="AP">Amapá</option>
                    <option value="AM">Amazonas</option>
                    <option value="BA">Bahia</option>
                    <option value="CE">Ceará</option>
                    <option value="DF">Distrito Federal</option>
                    <option value="ES">Espírito Santo</option>
                    <option value="GO">Goiás</option>
                    <option value="MA">Maranhão</option>
                    <option value="MT">Mato Grosso</option>
                    <option value="MS">Mato Grosso do Sul</option>
                    <option value="MG">Minas Gerais</option>
                    <option value="PA">Pará</option>
                    <option value="PB">Paraíba</option>
                    <option value="PR">Paraná</option>
                    <option value="PE">Pernambuco</option>
                    <option value="PI">Piauí</option>
                    <option value="RJ">Rio de Janeiro</option>
                    <option value="RN">Rio Grande do Norte</option>
                    <option value="RS">Rio Grande do Sul</option>
                    <option value="RO">Rondônia</option>
                    <option value="RR">Roraima</option>
                    <option value="SC">Santa Catarina</option>
                    <option value="SP">São Paulo</option>
                    <option value="SE">Sergipe</option>
                    <option value="TO">Tocantins</option>
                </select>

                <button type="submit" class="btn btn-primary w-100">
                    Cadastrar
                </button>

            </form>

        </section>

        <!-- CONTATO -->
        <section id="contato" class="py-5">

            <div class="container">

                <h2 class="text-center mb-4">
                    <b>📞 Contato</b>
                </h2>

                <form action="controller/ContatoController.php?acao=cadastrar" method="POST">

                    <input type="text" name="nome" class="form-control mb-3" placeholder="Seu nome" required>

                    <input type="email" name="email" class="form-control mb-3" placeholder="Seu e-mail" required>

                    <input type="text" id="telefoneContato" name="telefone" class="form-control mb-3"
                        placeholder="Telefone">

                    <input type="text" name="assunto" class="form-control mb-3" placeholder="Assunto">

                    <select name="forma_preferida_contato" class="form-control mb-3">

                        <option value="Email">
                            Email
                        </option>

                        <option value="Telefone">
                            Telefone
                        </option>

                        <option value="WhatsApp">
                            WhatsApp
                        </option>

                    </select>

                    <textarea name="mensagem" class="form-control mb-3" rows="5" placeholder="Digite sua mensagem"
                        required></textarea>

                    <button class="btn btn-warning w-100">
                        Enviar Mensagem
                    </button>

                </form>

            </div>

        </section>

        <!-- ENDEREÇO -->
        <section id="endereco" class="container py-5">
            <h2 class="text-center mb-4"><b>📍 Onde Estamos</b></h2>
            <iframe
                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3740.708652133378!2d-40.294784!3d-20.336912!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0xb8163945193ba7%3A0x63396a0b54c48de7!2sCEET%20Vasco%20Coutinho!5e0!3m2!1spt-BR!2sbr!4v1700000000000"
                width="100%" height="300" style="border:0;" allowfullscreen="" loading="lazy"
                referrerpolicy="no-referrer-when-downgrade">
            </iframe>
        </section>

        <!-- MODAL SERVIÇOS -->
        <div class="modal fade" id="modalServico">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5>Exibição Premium</h5>
                    </div>
                    <div class="modal-body">
                        Experiência cinematográfica completa.
                    </div>
                </div>
            </div>
        </div>

        <!-- MODAL CATÁLOGO -->
        <div class="modal fade" id="modalCatalogo">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5>Acesso ao Catálogo de Filmes</h5>
                    </div>
                    <div class="modal-body">
                        Explore centenas de filmes, lançamentos recentes e clássicos disponíveis em nosso catálogo.
                    </div>
                </div>
            </div>
        </div>

        <!-- MODAL EVENTOS -->
        <div class="modal fade" id="modalEventos">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5>Eventos e Sessões Especiais</h5>
                    </div>
                    <div class="modal-body">
                        Participe de pré-estreias, maratonas temáticas e eventos exclusivos preparados para nossos
                        clientes.
                    </div>
                </div>
            </div>
        </div>

        <!-- MODAIS DO BLOG -->

        <?php foreach ($posts as $post): ?>

        <div class="modal fade" id="modalPost<?= $post['id'] ?>">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">

                    <div class="modal-header">
                        <h5 class="modal-title">
                            <?= $post['titulo'] ?>
                        </h5>

                        <button type="button" class="btn-close" data-bs-dismiss="modal">
                        </button>
                    </div>

                    <div class="modal-body">

                        <?php if (!empty($post['imagem'])): ?>

                        <img src="assets/img/<?= $post['imagem'] ?>" class="img-fluid rounded mb-3"
                            alt="<?= $post['titulo'] ?>">

                        <?php endif; ?>

                        <p>
                            <?= nl2br($post['conteudo']) ?>
                        </p>

                    </div>

                </div>
            </div>
        </div>

        <?php endforeach; ?>

        <!-- Bootstrap + jQuery -->
        <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

        <!-- JS personalizado -->
        <script src="assets/js/main.js"></script>

        <!-- FOOTER / DIREITOS RESERVADOS -->
        <footer style="background:#e5e7eb;" class="text-dark py-3 text-center">
            <div class="container">
                <small style="font-size: 18px;">
                    <b>© 2026 MovieTime. Todos os direitos reservados.</b> </small>
            </div>
        </footer>

</body>

</html>