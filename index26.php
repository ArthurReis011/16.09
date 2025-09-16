
    <?php
    $numero = 7;
    echo "<h2>Tabuada de $numero:</h2>";
    echo "<ul>";
    for ($i = 1; $i <= 10; $i++) {
        echo "<li>$numero x $i = " . ($numero * $i) . "</li>";
    }
    echo "</ul>";
    ?>
