<?php
$numero = $_GET['numero'] ?? 0;
$numero = floatval($numero);


$parte_inteira = floor($numero);


$parte_fracionaria = $numero - $parte_inteira;

echo "<h1>Resultado</h1>";
echo "Número digitado: $numero<br>";
echo "Parte inteira: $parte_inteira<br>";
echo "Parte fracionária: " . number_format($parte_fracionaria, 6);
?>
