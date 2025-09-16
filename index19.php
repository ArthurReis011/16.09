
    <?php
    $letra = 'b';
    $vogais = ['a', 'e', 'i', 'o', 'u'];
    if (in_array(strtolower($letra), $vogais)) {
        echo "<p>A letra '$letra' é uma vogal.</p>";
    } else {
        echo "<p>A letra '$letra' é uma consoante.</p>";
    }
    ?>
