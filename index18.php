
    <?php
    $num1 = 10;
    $num2 = 5;
    $operacao = '+';

    switch ($operacao) {
        case '+': echo "<p>$num1 + $num2 = " . ($num1 + $num2) . "</p>"; break;
        case '-': echo "<p>$num1 - $num2 = " . ($num1 - $num2) . "</p>"; break;
        case '*': echo "<p>$num1 * $num2 = " . ($num1 * $num2) . "</p>"; break;
        case '/': echo "<p>$num1 / $num2 = " . ($num1 / $num2) . "</p>"; break;
        default: echo "<p>Operação inválida</p>"; break;
    }
    ?>
