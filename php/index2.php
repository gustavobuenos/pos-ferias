<?php
if (isset($_GET['numero1']) && isset($_GET['numero2'])) {
    $numero1 = $_GET['numero1'];
    $numero2 = $_GET['numero2'];
    $soma = $numero1 + $numero2;
    echo "esse dois numero juntos da $numero1 e $numero2 é: $soma";
}
?>  