<?php
session_start();
$_SESSION['usuario'] = 'Jean';
$_SESSION['email'] = 'jean@gmail.com';
echo 'Usuário: ' . $_SESSION['usuario'];
?>