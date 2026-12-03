
<?php
session_start();

$_SESSION["usuario"] = "Sophia Karoline de Oliveira";
$_SESSION["plano"] = "Premium";

echo "<h2>Primeiro PRINT</h2>";
echo "<pre>";
print_r($_SESSION);
echo "</pre>";

$_SESSION["playlist"] = [
    [
        "musica" => "Amor de fim de noite",
        "artista" => "Orochi",
        "duracao" => 5.20
    ],
    [
        "musica" => "Mitsubishi",
        "artista" => "Orochi",
        "duracao" => 4.56
    ],
    [
        "musica" => "Champagne",
        "artista" => "Orochi",
        "duracao" => 5.00
    ]
];

// Segundo PRINT
echo "<h2>Segundo PRINT</h2>";
echo "<pre>";
print_r($_SESSION);
echo "</pre>";

// Remover a música da posição 1
unset($_SESSION["playlist"][1]);

// Terceiro PRINT
echo "<h2>Terceiro PRINT</h2>";
echo "<pre>";
print_r($_SESSION);
echo "</pre>";

// Link para o relatório
echo '<a href="view_relatorio.php">Ver relatório</a>';

?>
