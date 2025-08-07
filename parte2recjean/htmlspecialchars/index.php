<?php
$texto = '<script>alert("oi")</script>';
$textoSeguro = htmlspecialchars($texto);
echo 'Texto seguro: ' . $textoSeguro;
?>