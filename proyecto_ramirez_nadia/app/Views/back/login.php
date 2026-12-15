
<?php $errores = session()->getFlashdata('errores') ?? []; ?>

<div class="container mt-5 mb-5 d-flex justify-content-center">
  <div class="card" style="width: 50%;">
    <div class="card-header text-center">
      <h2>Iniciar sesión</h2>
    </div>

    <div class="card-body">

      <!-- Mensaje de error general -->
      <?php if (session()->getFlashdata('msg')): ?>
        <div class="alert alert-danger text-center">
          <?= esc(session()->getFlashdata('msg')) ?>
        </div>
      <?php endif ?>

      <!-- Formulario de login -->
      <form method="post" action="<?= base_url('enviarlogin') ?>">
        <?= csrf_field() ?>

        <div class="mb-3">
          <label for="usuario" class="form-label">Usuario</label>
          <input id="usuario" name="usuario" type="text"
                 class="form-control <?= isset($errores['usuario']) ? 'is-invalid' : '' ?>"
                 value="<?= esc(old('usuario')) ?>">
          <?php if (isset($errores['usuario'])): ?>
            <div class="invalid-feedback"><?= esc($errores['usuario']) ?></div>
          <?php endif ?>
        </div>

        <div class="mb-3">
          <label for="pass" class="form-label">Contraseña</label>
          <input id="pass" name="pass" type="password"
                 class="form-control <?= isset($errores['pass']) ? 'is-invalid' : '' ?>">
          <?php if (isset($errores['pass'])): ?>
            <div class="invalid-feedback"><?= esc($errores['pass']) ?></div>
          <?php endif ?>
        </div>

        <div class="d-flex gap-2">
          <button type="submit" class="btn btn-success flex-fill">Ingresar</button>
          <a href="<?= base_url('principal') ?>" class="btn btn-danger flex-fill">Cancelar</a>
        </div>
      </form>

      <p class="text-center mt-3 mb-0">
        ¿Aún no se registró? <a href="<?= base_url('registro') ?>">Registrarse aquí</a>
      </p>
    </div>
  </div>
</div>