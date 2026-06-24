<?php

$email = $_POST['email'] ?? '';
$senha = $_POST['senha'] ?? '';

$emailCorreto = "admin@teste.com";
$senhaCorreta = "123456";

if ($email == "" || $senha == "") {

    echo "<h2>Erro no login</h2>";
    echo "<p>Preencha o e-mail e a senha.</p>";

}
else if ($email == $emailCorreto && $senha == $senhaCorreta) {

    echo "<h2>Login realizado com sucesso!</h2>";
    echo "<p>Bem-vindo ao sistema.</p>";

}
else {

    echo "<h2>Acesso negado</h2>";
    echo "<p>E-mail ou senha incorretos.</p>";

}

?>