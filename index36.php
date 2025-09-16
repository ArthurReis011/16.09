
    <?php
    $numeros = [1, 2, 3, 4, 5, 6, 7, 8, 9, 10];
    $contador = 0;
    foreach ($numeros as $numero) {
        if ($numero % 2 == 0) {
            $contador++;
        }
    }
    echo "<p>O array contém $contador números pares.</p>";
    ?>
