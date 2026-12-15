<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Título de la pestaña: muestra el nombre de la sección -->
<title><?= isset($titulo) ? esc($titulo) . ' | Glow Up' : 'Glow Up' ?></title>
    <!-- Favicon (el ícono de la pestaña) -->
    <link rel="icon" type="image/png" href="<?= base_url('assets/img/nuevoIcono.png') ?>">

    <link href="<?= base_url('assets/css/bootstrap.min.css') ?>" rel="stylesheet" />
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet"/>
    <link href="<?= base_url('assets/css/estilo.css') ?>" rel="stylesheet"/>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <ul class="nav justify-content-center navbar-black bg-black">
        <li class="nav-item">
            <h1 class="nav-link active text-light font-weight-bold" aria-current="page">BIENVENIDO A TIENDA GLOW UP</h1>
        </li>
    </ul>