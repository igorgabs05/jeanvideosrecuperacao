<?php

setcookie('usuario', 'Maria', time() + 60 * 60 * 24 * 30);


echo 'Usuário: ' . ($_COOKIE['usuario'] ?? 'Cookie não encontrado.');
?>