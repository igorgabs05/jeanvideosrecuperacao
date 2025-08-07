<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Segundos</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php 
        $segundos = $_GET['segundos'] ?? "";
    ?>

    <main>
        <form action="<?=$_SERVER['PHP_SELF']?>" method="get">
            <label for=""><strong>Qual é o total de segundos?</strong></label>
            <input type="number" name="segundos" id="segundos" min=1 value="<?=$segundos?>">
            <input type="submit" value="Calcular Valor">
        </form>
    </main>

    <?php 
        if ($segundos <> ""){
            $semanas = array(
                0 => intdiv($segundos, 604800),
                1 => $segundos % 604800
            );
            
            $dias = array(
                0 => intdiv($semanas[1], 86400),
                1 => $semanas[1] % 86400
            );
           
            $horas = array(
                0 => intdiv($dias[1], 3600),
                1 => $dias[1] % 3600
            );
            
            $minutos = array(
                0 => intdiv($horas[1], 60),
                1 => $horas[1] % 60
            );
            
            $sobraSegundos = $minutos[1];

            echo "<section>
                    <h2><strong>Resultado</strong></h2>
                    <p>O total de <strong>" . $segundos . " segundos</strong> é equivalente a: </p>
                    <ul>
                        <li><strong>" . $semanas[0] . "</strong> semanas.            
                        <li><strong>" . $dias[0] . "</strong> dias.            
                        <li><strong>" . $horas[0] . "</strong> horas.            
                        <li><strong>" . $minutos[0] . "</strong> minutos.            
                        <li><strong>" . $sobraSegundos . "</strong> segundos.            
                    </ul>
                 </section>";
        };
    ?>
</body>
</html>