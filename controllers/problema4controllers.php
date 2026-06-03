<?php
require_once __DIR__ . '/../utilities/Utilidades.php';
require_once __DIR__ . '/../models/problema4model.php';

$resultado = Problema4Model::calcularSumas();

require_once __DIR__ . '/../views/problema4view.php';
