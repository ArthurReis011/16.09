
    <?php
    function contarVogais($str) {
        $vogais = ['a', 'e', 'i', 'o', 'u'];
        $contador = 0;
        foreach (str_split(strtolower($str)) as $char) {
            if (in_array($char, $vogais)) {
                $contador++;
            }
        }
        return $contador;
    }
    echo "<p>A string 'Programação' tem " . contarVogais("Programação") . " vogais.</p>";
    ?>
