<?php

require_once('../include/conn.php');
require_once('../model/Usuario.php');
require_once('../model/Funcionario.php');

$conn = new Connection();
$usuario = new Usuario('','','','');

$sql = "SELECT * FROM USUARIO";

$result = $conn->conn->query($sql);
$rows = $result->fetchALL();
print_r($rows);

$conn->conn = NULL;
?>