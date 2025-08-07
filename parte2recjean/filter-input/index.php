<?php
$nome = filter_input(INPUT_GET, 'nome', FILTER_SANITIZE_STRING);
echo 'Nome filtrado: ' . $nome;
?>
