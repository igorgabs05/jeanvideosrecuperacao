

<form method="POST">
    <label for="nome">Nome:</label>
    <input type="text" name="nome" id="nome" required>
    <button type="submit">Enviar</button>
</form>

<?php
echo 'Nome enviado: ' . ($_POST['nome'] ?? '');
?>
