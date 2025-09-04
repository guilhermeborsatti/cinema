<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="/assets/styles.css">
    <title>Cadastro</title>
</head>
<body class="bg-dark text-light">
    <nav class="navbar navbar-expand-lg navbar-dark bg-black">
        <div class="container-fluid">
            <h1 class="text-danger display-4 fw-bold ms-4">CADASTRO DE SÉRIES</h1>
            <div class="collapse navbar-collapse text-center" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link text-white" href="form_cadastro2.php">Séries</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-white" href="form_cadastro.php">Filmes</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container my-5">
        <form action="cadastro2.php" method="POST" enctype="multipart/form-data" class="p-4 rounded">
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Título</label>
                    <input type="text" name="titulo" class="form-control">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Diretor</label>
                    <input type="text" name="diretor" class="form-control">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Elenco</label>
                    <input type="text" name="elenco" class="form-control">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Ano</label>
                    <input type="number" name="ano" class="form-control">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Emmy</label>
                    <input type="number" name="emmy" class="form-control">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Imagem</label>
                    <input type="file" name="imagem" class="form-control">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Sinopse</label>
                    <input type="text" name="sinopse" class="form-control">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Temporadas</label>
                    <input type="number" name="temporadas" class="form-control">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Episódios</label>
                    <input type="number" name="episodios" class="form-control">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Categoria</label>
                    <select name="idcategoria" class="form-select">
                        <?php
                            require_once "src/CategoriaDAO.php";
                            $categorias = CategoriaDAO::listar();
                            foreach ($categorias as $categoria) {
                        ?>
                            <option value="<?=$categoria['idcategoria']?>"><?=$categoria['nomecategoria']?></option>
                        <?php } ?>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Classificação</label>
                    <select name="idclassificacao" class="form-select">
                        <?php
                            require_once "src/ClassificacaoDAO.php";
                            $classificacoes = ClassificacaoDAO::listar();
                            foreach ($classificacoes as $classificacao) {
                        ?>
                            <option value="<?=$classificacao['idclassificacao']?>"><?=$classificacao['nomeclassificacao']?></option>
                        <?php } ?>
                    </select>
                </div>
            </div>

            <div class="text-center mt-4">
                <button type="submit" class="btn btn-warning px-4">Cadastrar</button>
                <a href="catalogo_filme.php" class="btn btn-outline-light px-4">Catálogo</a>
            </div>
        </form>
    </div>
</body>
</html>
