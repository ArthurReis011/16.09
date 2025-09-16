
    <?php
    function verificarParImpar($numero) {
        return ($numero % 2 == 0) ? "par" : "ímpar";
    }
    echo "<p>O número 7 é " . verificarParImpar(7) . "</p>";
    echo "<p>O número 8 é " . verificarParImpar(8) . "</p>";
    ?>
