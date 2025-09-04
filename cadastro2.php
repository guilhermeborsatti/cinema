<?php
require_once "src/SerieDAO.php";
SerieDAO::inserir($_POST);
header("location:form_cadastro2.php");