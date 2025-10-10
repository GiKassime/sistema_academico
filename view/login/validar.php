<?php 
require_once(__DIR__ . "/../../controller/LoginController.php");
require_once(__DIR__ . "/../../util/config.php");

$loginCont = new LoginController();
$estaLogado = $loginCont->usuarioEstaLogado();
if (!$estaLogado) {
    header("location: " . URL_BASE. "/view/login/login.php");
    exit;
}   
?>