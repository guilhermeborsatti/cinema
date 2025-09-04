<?php
require_once "ConexaoBD.php";
require "src/Util.php";

class SerieDAO
{    
    public static function inserir($serie)
    {
        $conexao = ConexaoBD::conectar();

        $titulo = $serie['titulo'];
        $diretor = $serie['diretor'];
        $elenco = $serie['elenco'];
        $ano = $serie['ano'];
        $emmy = $serie['emmy'];
        $imagem = Util::salvarArquivo();
        $sinopse = $serie['sinopse'];
        $idcategoria = $serie['idcategoria'];
        $idclassificacao = $serie['idclassificacao'];
        $temporadas = $serie['temporadas'];
        $episodios = $serie['episodios'];

        $sql = "INSERT INTO serie (titulo, diretor, elenco, ano, emmy, imagem, sinopse, idcategoria, idclassificacao, temporadas, episodios) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $conexao->prepare($sql);
        $stmt->bindParam(1, $titulo);
        $stmt->bindParam(2, $diretor);
        $stmt->bindParam(3, $elenco);
        $stmt->bindParam(4, $ano);
        $stmt->bindParam(5, $emmy);
        $stmt->bindParam(6, $imagem);
        $stmt->bindParam(7, $sinopse);
        $stmt->bindParam(8, $idcategoria);
        $stmt->bindParam(9, $idclassificacao);
        $stmt->bindParam(10, $temporadas);
        $stmt->bindParam(11, $episodios);
        $stmt->execute();
    }

    public static function listar()
    {
        $conexao = ConexaoBD::conectar();
        $sql = "SELECT * FROM serie";
        $sql = "SELECT * FROM serie, classificacao, categoria where serie.idclassificacao=classificacao.idclassificacao and serie.idcategoria=categoria.idcategoria;";
        $stmt = $conexao->prepare($sql);
        $stmt->execute();
        $categoria = $stmt->fetchAll(PDO::FETCH_ASSOC);
        return $categoria;
    }

}