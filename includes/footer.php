<?php
date_default_timezone_set('America/Panama');
$fechaHoy = date('d/m/Y');
$horaHoy  = date('H:i:s');
?>
<footer class="footer">
    <p>Universidad Tecnológica de Panamá &mdash; Facultad de Ingeniería en Sistemas Computacionales</p>
    <p>Desarrollo Web VII &mdash; Mini Proyecto #2 &mdash; Instructor: Ing. Irina Fong</p>
    <p>Desarrollado por: <strong>Arthur Prescod y Abdiel Ortega</strong></p>
    <p>Fecha de ejecución: <strong><?= $fechaHoy ?></strong> &mdash; Hora: <strong><?= $horaHoy ?></strong></p>
</footer>
