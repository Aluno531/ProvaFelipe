<?php
session_start();
if(!isset($_SESSION['email']) || !isset($_SESSION['senha'])){
    header('Location: ../login.php');
    exit();
}
include_once('../config.php');

$id = $_GET['id'];
$conexao->query("DELETE FROM produtos WHERE id = $id");
header("Location: ./listar.php");
exit();
?>
