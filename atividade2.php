<?php
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["nota"])) {
    $nota = floatval($_POST["nota"]);

    function classificar($nota) {
        if ($nota >= 7) {
            return "Aprovado";
        } elseif ($nota >= 5) {
            return "Recuperação";
        } else {
            return "Reprovado";
        }
    }

    echo "<h3>Resultado: " . classificar($nota) . "</h3>";

    echo "<h4>Notas de 0 até $nota:</h4>";

    for ($i = 0; $i <= floor($nota); $i++) {
        echo $i . "<br>";
    }
}
?>