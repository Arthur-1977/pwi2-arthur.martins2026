<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checagem de Strings em PHP</title>
</head>
<body>
<?php
/* Checando se é uma string
Podemos utilizar a função is_string() para verificar se um dado é uma string;
A função recebe um valor como parâmetro;
Novamente receberemos true ou false, dependendo dos dados enviados;
Sempre precisamos utilizar a estrutura "if" para validar o valor;
*/

    $str = "Juliana";
    $num = 12;

    if(is_string($str)) {
        echo "$str é uma string 1<br>";
    }

    if(is_string($num)) {
        echo "$num é uma string 2<br>";
    }

    if(is_string("asd")) {
        echo "É uma string 3<br>";
    }
?>
</body>
</html>