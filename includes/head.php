<?php
/**
 * Cabecera HTML común. Antes de incluirla, define $titulo_pagina.
 * La etiqueta <head> queda abierta para que cada página pueda añadir estilos propios.
 */
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?= e(csrf_token()) ?>">
    <title>Recuero´s libres de gluten | <?= e($titulo_pagina ?? 'Inicio') ?></title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Baloo+2:wght@600;700;800&family=Nunito:wght@400;600;700;800;900&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="<?= e(url('css/estilos.css')) ?>">
