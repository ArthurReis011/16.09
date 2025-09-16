
    <?php
    function somaArray($arr) {
        return array_sum($arr);
    }
    $numeros = [1, 2, 3, 4, 5];
    echo "<p>A soma dos elementos do array é: " . somaArray($numeros) . "</p>";
    ?>
