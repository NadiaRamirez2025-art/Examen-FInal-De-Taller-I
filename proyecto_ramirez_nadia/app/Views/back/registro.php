<?php $validation = $validation ?? \Config\Services::validation(); ?>

<div class="container mt-2 mb-5 d-flex justify-content-center">
  <div class="card" style="width: 50%;">
    <div class="card-header text-center">
      <h2>Registrarse</h2>
    </div>

    <form method="post" action="<?= base_url('enviar-form') ?>">
      <?= csrf_field() ?>

      <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success" role="alert">
          <?= esc(session()->getFlashdata('success')) ?>
        </div>
      <?php endif; ?>

      <div class="card-body">
        <div class="mb-3">
          <label for="nombre" class="form-label">Nombre</label>
          <input id="nombre" name="nombre" type="text" class="form-control"
                 placeholder="Ingresá tu nombre" value="<?= set_value('nombre') ?>">
          <?php if ($validation->getError('nombre')): ?>
            <div class="alert alert-danger mt-2"><?= esc($validation->getError('nombre')) ?></div>
          <?php endif; ?>
        </div>

        <div class="mb-3">
          <label for="apellido" class="form-label">Apellido</label>
          <input id="apellido" name="apellido" type="text" class="form-control"
                 placeholder="Apellido" value="<?= set_value('apellido') ?>">
          <?php if ($validation->getError('apellido')): ?>
            <div class="alert alert-danger mt-2"><?= esc($validation->getError('apellido')) ?></div>
          <?php endif; ?>
        </div>

        <div class="mb-3">
          <label for="email" class="form-label">Email</label>
          <input id="email" name="email" type="email" class="form-control"
                 placeholder="Correo@algo.com" value="<?= set_value('email') ?>">
          <?php if ($validation->getError('email')): ?>
            <div class="alert alert-danger mt-2"><?= esc($validation->getError('email')) ?></div>
          <?php endif; ?>
        </div>

        <div class="mb-3">
          <label for="usuario" class="form-label">Usuario</label>
          <input id="usuario" name="usuario" type="text" class="form-control"
                 placeholder="Usuario" value="<?= set_value('usuario') ?>">
          <?php if ($validation->getError('usuario')): ?>
            <div class="alert alert-danger mt-2"><?= esc($validation->getError('usuario')) ?></div>
          <?php endif; ?>
        </div>

        <div class="mb-3">
          <label for="pass" class="form-label">Contraseña</label>
          <input id="pass" name="pass" type="password" class="form-control" placeholder="Contraseña">
          <?php if ($validation->getError('pass')): ?>
            <div class="alert alert-danger mt-2"><?= esc($validation->getError('pass')) ?></div>
          <?php endif; ?>
        </div>

        <input type="submit" value="Guardar" class="btn btn-success">
        <a href="<?= base_url('login') ?>" class="btn btn-danger">Cancelar</a>
        <a href="<?= base_url('registro') ?>" class="btn btn-secondary">Borrar</a>
      </div>
    </form>
  </div>
</div>