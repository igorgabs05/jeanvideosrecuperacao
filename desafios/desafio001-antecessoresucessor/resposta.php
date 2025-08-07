<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>desafio php</title>
   <link rel="stylesheet" href="style.css">
<body>
    <main>
        <h1>Resultado Final</h1>
        <p>
            <?php
            $n = $_REQUEST["num"] ?? 0;
            $a = $n - 1;
            $s = $n + 1;
            echo "O número escolhido foi <strong>$n</strong>";
            echo "<br>O seu antecessor  </em> é $a";
            echo "<br>O seu sucessor  </em> é $s";
            ?>
        </p>
        <button onclick="javascript:window.location.href='exercicioguanabarA.html'">&#x2B05; VOLTAR</button>
    </main>
</body>
</html>
