<?php
require_once __DIR__ . '/../utilities/Utilidades.php';
require_once __DIR__ . '/../models/problema2model.php';

$suma = Problema2Model::calcularSuma(1000);

require_once __DIR__ . '/../views/problema2view.php';
