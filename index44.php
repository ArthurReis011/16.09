
    <?php
    function calcularFatorial($n) {
        if ($n == 0) return 1;
        $fatorial = 1;
        for ($i = 1; $i <= $n; $i++) {
            $fatorial *= $i;
        }
        return $fatorial;
    }
    echo "<p>O fatorial de 5 é: " . calcularFatorial(5) . "</p>";
    ?>
