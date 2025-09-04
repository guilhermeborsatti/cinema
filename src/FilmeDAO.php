<?php
require_once "ConexaoBD.php";
require "src/Util.php";

class FilmeDAO
{    
    public static function inserir($filme)
    {
        $conexao = ConexaoBD::conectar();

        $titulo = $filme['titulo'];
        $diretor = $filme['diretor'];
        $elenco = $filme['elenco'];
        $ano = $filme['ano'];
        $oscar = $filme['oscar'];
        $imagem = Util::salvarArquivo();
        $sinopse = $filme['sinopse'];
        $idcategoria = $filme['idcategoria'];
        $idclassificacao = $filme['idclassificacao'];

        $sql = "INSERT INTO filme (titulo, diretor, elenco, ano, oscar, imagem, sinopse, idcategoria, idclassificacao) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $conexao->prepare($sql);
        $stmt->bindParam(1, $titulo);
        $stmt->bindParam(2, $diretor);
        $stmt->bindParam(3, $elenco);
        $stmt->bindParam(4, $ano);
        $stmt->bindParam(5, $oscar);
        $stmt->bindParam(6, $imagem);
        $stmt->bindParam(7, $sinopse);
        $stmt->bindParam(8, $idcategoria);
        $stmt->bindParam(9, $idclassificacao);
        $stmt->execute();
    }

    public static function listar()
    {
        $conexao = ConexaoBD::conectar();
        $sql = "SELECT * FROM filme";
        $sql = "SELECT * FROM filme, classificacao, categoria where filme.idclassificacao=classificacao.idclassificacao and filme.idcategoria=categoria.idcategoria;";
        $stmt = $conexao->prepare($sql);
        $stmt->execute();
        $categoria = $stmt->fetchAll(PDO::FETCH_ASSOC);
        return $categoria;
    }

}