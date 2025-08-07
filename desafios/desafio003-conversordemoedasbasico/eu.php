<?php
$cotação = 5.59;
$real = 1000;
$dólar = $real / $cotação;
echo "seus R\$". number_format($real, 2) . " equivalem a US\$" . number_format($dólar, 2);
