
    <?php
    $numero = 24;
    echo "<p>Divisores de $numero: ";
    for ($i = 1; $i <= $numero; $i++) {
        if ($numero % $i == 0) {
            echo "$i ";
        }
    }
    echo "</p>";
    ?>
