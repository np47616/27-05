<?php
echo "Hello World <BR>";
if($_SERVER["REQUEST_METHOD"]=="POST"){
    $teste = $_POST["teste"] ?? "";
    $nome = $_POST["nome"] ?? "";
    $idade = $_POST["idade"] ?? "";
    echo "meu nome e $nome e tenho $idade anos";


}
?>










<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form method="post">
<input type="text" name="teste">
<input type="text" name="nome">
<input type="text" name="idade">

<button>
    enviar
</button>
</body>
</html>