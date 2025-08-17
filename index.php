<?php
require_once 'vendor/autoload.php';

use App\Fibonacci;
use App\Primo;
use App\Palindromo;
use App\AssetManager;

$fibonacci = new Fibonacci(
    7 // este numero es el inicial de la serie Fibonacci
);
$secuencia = $fibonacci->generarFibonacci($fibonacci->nfibonacci);

$primo = new Primo(
    20 // ese es el numero a evaluar si es primo o no
);
$esPrimo = $primo->esPrimo($primo->nprimo);

$palindromo = new Palindromo(
    "Reconocer" // esta es la cadena a evaluar si es palindromo o no
);
$esPalindromo = $palindromo->esPalindromo($palindromo->palabra);

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tarea de Lógica PHP</title>
    <!-- Solo los CSS fueron implementados con IA -->
    <?= AssetManager::includeCss('styles.css') ?>

</head>
<body>
    <div class="container">
        <header class="main-header">
            <h1 class="main-title">Algoritmos Matemáticos</h1>
        </header>

        <!-- Seccion de la serie Fibonacci -->
        <section class="algorithm-section">
            <div class="section-header">
                <h2 class="section-title">
                    <span class="icon icon-fibonacci"></span>
                    Serie Fibonacci
                </h2>
            </div>
            <div class="section-content">
                <div class="result-container">
                    <div class="result-label">
                        <span class="icon icon-info"></span>
                        Primeros <span class="input-highlight"><?= $fibonacci->nfibonacci ?></span> términos:
                    </div>
                    <div class="fibonacci-container">
                        <div class="fibonacci-sequence">
                            <?php foreach($secuencia as $index => $numero): ?>
                                <div class="fibonacci-number" title="Posición <?= $index ?>: <?= $numero ?>">
                                    <?= $numero ?>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Aqui se evalua si el numero que se determina es primo o no -->
        <section class="algorithm-section">
            <div class="section-header">
                <h2 class="section-title">
                    <span class="icon icon-prime"></span>
                    Evaluación de Número Primo
                </h2>
            </div>
            <div class="section-content">
                <div class="result-container">
                    <div class="result-label">
                        <span class="icon icon-info"></span>
                        Análisis del número <span class="input-highlight"><?= $primo->nprimo ?></span>:
                    </div>
                    <div style="margin-top: 1rem;">
                        <span class="status-badge <?= $esPrimo ? 'badge-success' : 'badge-danger' ?>">
                            <span class="icon <?= $esPrimo ? 'icon-check' : 'icon-times' ?>"></span>
                            <?= $esPrimo ? 'SÍ es un número primo' : 'NO es un número primo' ?>
                        </span>
                    </div>
                </div>
            </div>
        </section>

        <!-- Aqui se muestra si la palabra definida es Palíndromo o no -->
        <section class="algorithm-section">
            <div class="section-header">
                <h2 class="section-title">
                    <span class="icon icon-palindrome"></span>
                    Verificación de Palíndromo
                </h2>
            </div>
            <div class="section-content">
                <div class="result-container">
                    <div class="result-label">
                        <span class="icon icon-info"></span>
                        Análisis de la cadena <span class="input-highlight">"<?= $palindromo->palabra ?>"</span>:
                    </div>
                    <div style="margin-top: 1rem;">
                        <span class="status-badge <?= $esPalindromo ? 'badge-primary' : 'badge-warning' ?>">
                            <span class="icon <?= $esPalindromo ? 'icon-check' : 'icon-warning' ?>"></span>
                            <?= $esPalindromo ? 'SÍ es un palíndromo' : 'NO es un palíndromo' ?>
                        </span>
                    </div>
                </div>
            </div>
        </section>
    </div>
</body>
</html>