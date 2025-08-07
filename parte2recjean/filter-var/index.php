<?php
$email = 'jean@gmail.com';
if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo 'Email válido: ' . $email;
}
?>
