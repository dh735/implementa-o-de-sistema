<?php

$nome = $_POST['nome'] ?? '';
$setor = $_POST['setor'] ?? '';
$problema = $_POST['problema'] ?? '';
$prioridade = $_POST['prioridade'] ?? '';

if($nome == ''){
    echo "<h2>Erro: nome é obrigatório</h2>";
}
else if($setor == ''){
    echo "<h2>Erro: setor é obrigatório</h2>";
}
else if($problema == ''){
    echo "<h2>Erro: problema é obrigatório</h2>";
}
else{

    echo "<h2>Cadastro recebido com sucesso!</h2>";

    echo "<p><b>Nome:</b> $nome</p>";
    echo "<p><b>Setor:</b> $setor</p>";
    echo "<p><b>Problema:</b> $problema</p>";
    echo "<p><b>Prioridade:</b> $prioridade</p>";

}

?>