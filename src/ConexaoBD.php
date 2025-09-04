<?php
class ConexaoBD
{

    public static function conectar():PDO
    {        
        return new PDO("pgsql:host=localhost;dbname=metflix", "postgres", "postgres");
    }
}