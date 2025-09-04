<?php
require_once "src/FilmeDAO.php";
FilmeDAO::inserir($_POST);
header("location:form_cadastro.php");