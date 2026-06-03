<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mini Proyecto #2 – Desarrollo Web VII</title>
    <link rel="stylesheet" href="includes/styles.css">
</head>
<body>
<header class="header">
    <div>
        <h1>Mini Proyecto #2 — Sentencias de Control y Clases</h1>
        <p>Universidad Tecnológica de Panamá &mdash; Desarrollo Web VII &mdash; Ing. Irina Fong</p>
    </div>
</header>

<main>
    <div class="card">
        <h2>Selecciona un Problema</h2>
        <div class="menu-grid">
            <a href="controllers/problema1controllers.php" class="menu-item">
                <span class="numero">Problema #1</span>
                <span class="titulo">Estadísticas de 5 Números</span>
                <span class="desc">Media, desviación estándar, mínimo y máximo</span>
            </a>
            <a href="controllers/problema2controllers.php" class="menu-item">
                <span class="numero">Problema #2</span>
                <span class="titulo">Suma del 1 al 1,000</span>
                <span class="desc">Resultado esperado: 500,500</span>
            </a>
            <a href="controllers/problema3controllers.php" class="menu-item">
                <span class="numero">Problema #3</span>
                <span class="titulo">Múltiplos de 4</span>
                <span class="desc">Genera los N primeros múltiplos de 4</span>
            </a>
            <a href="controllers/problema4controllers.php" class="menu-item">
                <span class="numero">Problema #4</span>
                <span class="titulo">Pares e Impares</span>
                <span class="desc">Suma independiente entre 1 y 200</span>
            </a>
            <a href="controllers/problema5controllers.php" class="menu-item">
                <span class="numero">Problema #5</span>
                <span class="titulo">Clasificación de Edades</span>
                <span class="desc">Niño / Adolescente / Adulto / Adulto Mayor + gráfica</span>
            </a>
            <a href="controllers/problema6controllers.php" class="menu-item">
                <span class="numero">Problema #6</span>
                <span class="titulo">Presupuesto Hospitalario</span>
                <span class="desc">Ginecología, Traumatología, Pediatría + gráfica</span>
            </a>
            <a href="controllers/problema7controllers.php" class="menu-item">
                <span class="numero">Problema #7</span>
                <span class="titulo">Calculadora Estadística</span>
                <span class="desc">N notas: promedio, desviación, mínima y máxima</span>
            </a>
            <a href="controllers/problema8controllers.php" class="menu-item">
                <span class="numero">Problema #8</span>
                <span class="titulo">Estación del Año</span>
                <span class="desc">Ingresa una fecha → obtén la estación</span>
            </a>
            <a href="controllers/problema9controllers.php" class="menu-item">
                <span class="numero">Problema #9</span>
                <span class="titulo">Potencias</span>
                <span class="desc">15 primeras potencias de un número (1–9)</span>
            </a>
        </div>
    </div>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
</body>
</html>
