
    <?php
    $n = 10;
    $fib = [0, 1];
    for ($i = 2; $i < $n; $i++) {
        $fib[$i] = $fib[$i-1] + $fib[$i-2];
    }
    echo "<p>Sequência de Fibonacci até $n termos:</p>";
    echo "<p>" . implode(", ", $fib) . "</p>";
    ?>
