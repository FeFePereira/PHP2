<?php 
    $email = $_GET["mail"];

if ($email == "") {
    echo "Por favor, digite um e-mail.";
}

if (str_ends_with($email, "@email.com")) {
    echo "E-mail válido!";
} else {
    echo "E-mail inválido.";
}
?>