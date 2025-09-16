

    <?php
    $senha_pre_definida = "secreta123";
    $senha_digitada = "secreta123";

    if ($senha_digitada === $senha_pre_definida) {
        echo "<p>Senha correta. Acesso permitido.</p>";
    } else {
        echo "<p>Senha incorreta. Acesso negado.</p>";
    }
    ?>
