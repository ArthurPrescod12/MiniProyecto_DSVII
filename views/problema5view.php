<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Problema #5 – Clasificación de Edades</title>
    <link rel="stylesheet" href="../includes/styles.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.1/chart.umd.min.js"></script>
</head>
<body>
<header class="header">
    <div>
        <h1>Problema #5 — Clasificación de Edades</h1>
        <p>Niño / Adolescente / Adulto / Adulto Mayor</p>
    </div>
</header>

<main>
    <div class="card">
        <h2>Ingresa 5 Edades</h2>
        <form method="POST" action="">
            <?php for ($i = 1; $i <= 5; $i++): ?>
            <div class="form-group">
                <label for="edad<?= $i ?>">Edad <?= $i ?>:</label>
                <input type="number" id="edad<?= $i ?>" name="edad<?= $i ?>"
                       min="1" max="120"
                       value="<?= isset($_POST["edad{$i}"]) ? (int)$_POST["edad{$i}"] : '' ?>"
                       placeholder="1 – 120" required>
            </div>
            <?php endfor; ?>
            <button type="submit" class="btn-primary">Clasificar</button>
        </form>

        <?php if (!empty($errores)): ?>
            <?php foreach ($errores as $error): ?>
                <div class="alerta-error"><?= $error ?></div>
            <?php endforeach; ?>
        <?php endif; ?>

        <?php if ($resultado): ?>
        <div class="resultado">
            <h3>Clasificaciones</h3>
            <table>
                <tr><th>#</th><th>Edad</th><th>Categoría</th></tr>
                <?php foreach ($resultado['clasificaciones'] as $idx => $fila): ?>
                <tr>
                    <td><?= $idx + 1 ?></td>
                    <td><?= $fila['edad'] ?></td>
                    <td><?= Utilidades::sanitizarTexto($fila['categoria']) ?></td>
                </tr>
                <?php endforeach; ?>
            </table>

            <div class="grafica-container">
                <canvas id="graficaEdades"></canvas>
            </div>
        </div>

        <script>
        const ctx = document.getElementById('graficaEdades').getContext('2d');
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: <?= json_encode(array_keys($resultado['conteo'])) ?>,
                datasets: [{
                    label: 'Cantidad de personas',
                    data: <?= json_encode(array_values($resultado['conteo'])) ?>,
                    backgroundColor: ['#63b3ed','#f6ad55','#68d391','#fc8181'],
                    borderRadius: 6,
                }]
            },
            options: {
                plugins: { legend: { display: false } },
                scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } }
            }
        });
        </script>
        <?php endif; ?>

        <?= Utilidades::enlaceMenu() ?>
    </div>
</main>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
</body>
</html>
