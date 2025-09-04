<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>
    <title>Catálogo</title>
    <link rel="stylesheet" href="/assets/styles.css">
</head>

<body>
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container-fluid">
            <h1 class="ms-4">CATÁLOGO</h1>
            <div class="collapse navbar-collapse text-center" id="navbarNav">
                <ul class="navbar-nav ms-auto me-4">
                    <li class="nav-item">
                        <a class="nav-link text-white" href="catalogo_serie.php">Séries</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-white" href="catalogo_filme.php">Filmes</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <h3>Filmes:</h3>

    <div class="container mt-4">
        <div class="row g-4">
            <?php
            require_once "src/FilmeDAO.php";
            $filmes = FilmeDAO::listar();

            foreach ($filmes as $index => $filme) {
                $modalId = "modalFilme" . $index; // id único para cada filme
            ?>
                <div class="col-6 col-md-3">
                    <div class="filme-card text-center">

                        <img src="uploads/<?= $filme['imagem'] ?>"
                            alt="<?= $filme['titulo'] ?>"
                            class="img-fluid"
                            style="cursor:pointer;"
                            data-bs-toggle="modal"
                            data-bs-target="#<?= $modalId ?>">
                        <div class="filme-titulo mt-2"><?= $filme['titulo'] ?></div>
                    </div>
                </div>

                <!-- Modal de cada filme -->
                <div class="modal fade" id="<?= $modalId ?>" tabindex="-1" aria-labelledby="<?= $modalId ?>Label" aria-hidden="true">
                    <div class="modal-dialog modal-xl">
                        <div class="modal-content bg-dark text-light butao">
                            <div class="modal-header border-secondary">
                                <h1 class="modal-title fs-5" id="<?= $modalId ?>Label"><?= $filme['titulo'] ?></h1>
                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Fechar"></button>
                            </div>
                            <div class="modal-body text-center row">
                                <div class="col-6">
                                    <img src="uploads/<?= $filme['imagem'] ?>"
                                        alt="<?= $filme['titulo'] ?>"
                                        class="img-fluid mb-3 rounded"
                                        style="max-width:300px; height:auto;">
                                </div>
                                <div class="col-6">
                                    <p><strong>Título:</strong> <?= $filme['titulo'] ?></p>
                                    <p><strong>Descrição:</strong> <?= $filme['sinopse'] ?></p>
                                    <p><strong>Diretor:</strong> <?= $filme['diretor'] ?></p>
                                    <p><strong>Elenco:</strong> <?= $filme['elenco'] ?></p>
                                    <p><strong>Ano de Lançamento:</strong> <?= $filme['ano'] ?></p>
                                    <p><strong>Oscar's:</strong> <?= $filme['oscar'] ?></p>
                                    <p><strong>Categoria:</strong> <?= $filme['nomecategoria'] ?></p>
                                    <p><strong>Classificação Indicativa:</strong> <?= $filme['nomeclassificacao'] ?></p>
                                </div>
                                
                            </div>
                            <div class="modal-footer border-secondary">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fechar</button>
                            </div>
                        </div>
                    </div>
                </div>



            <?php
            }
            ?>
        </div>
    </div>

    <div class="text-center my-4">
        <a href="form_cadastro.php" class="btn btn-warning px-4 py-2">Voltar ao cadastro</a>
    </div>

</body>

</html>