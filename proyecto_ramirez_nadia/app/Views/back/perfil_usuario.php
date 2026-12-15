<div class="container my-5" style="max-width: 600px;">

  <?php if (session()->getFlashdata('success')): ?>
    <div class="alert alert-success text-center alerta-auto">
      <?= esc(session()->getFlashdata('success')) ?>
    </div>
  <?php endif ?>

  <!-- Nombre de usuario -->
  <div class="card mb-4 shadow-sm">
    <div class="card-header text-center"><h5 class="mb-0">Nombre de usuario</h5></div>
    <div class="card-body">
      <form method="post" action="<?= base_url('mi_perfil/usuario') ?>">
        <?= csrf_field() ?>
        <div class="mb-3">
          <label for="usuario" class="form-label">Usuario</label>
          <input id="usuario" name="usuario" type="text"
                 class="form-control <?= isset($errores['usuario']) ? 'is-invalid' : '' ?>"
                 value="<?= esc(old('usuario', $usuario_actual['usuario'])) ?>">
          <?php if (isset($errores['usuario'])): ?>
            <div class="invalid-feedback"><?= esc($errores['usuario']) ?></div>
          <?php endif ?>
        </div>
        <button type="submit" class="btn btn-dark w-100">Guardar usuario</button>
      </form>
    </div>
  </div>

  <!-- Cambiar contraseña -->
  <div class="card shadow-sm">
    <div class="card-header text-center"><h5 class="mb-0">Cambiar contraseña</h5></div>
    <div class="card-body">
      <form method="post" action="<?= base_url('mi_perfil/password') ?>">
        <?= csrf_field() ?>

        <div class="mb-3">
          <label for="pass_actual" class="form-label">Contraseña actual</label>
          <input id="pass_actual" name="pass_actual" type="password"
                 class="form-control <?= isset($errores['pass_actual']) ? 'is-invalid' : '' ?>">
          <?php if (isset($errores['pass_actual'])): ?>
            <div class="invalid-feedback"><?= esc($errores['pass_actual']) ?></div>
          <?php endif ?>
        </div>

        <div class="mb-3">
          <label for="pass_nueva" class="form-label">Nueva contraseña</label>
          <input id="pass_nueva" name="pass_nueva" type="password"
                 class="form-control <?= isset($errores['pass_nueva']) ? 'is-invalid' : '' ?>">
          <?php if (isset($errores['pass_nueva'])): ?>
            <div class="invalid-feedback"><?= esc($errores['pass_nueva']) ?></div>
          <?php endif ?>
        </div>

        <div class="mb-3">
          <label for="pass_confirmar" class="form-label">Repetir nueva contraseña</label>
          <input id="pass_confirmar" name="pass_confirmar" type="password"
                 class="form-control <?= isset($errores['pass_confirmar']) ? 'is-invalid' : '' ?>">
          <?php if (isset($errores['pass_confirmar'])): ?>
            <div class="invalid-feedback"><?= esc($errores['pass_confirmar']) ?></div>
          <?php endif ?>
        </div>

        <button type="submit" class="btn btn-dark w-100">Cambiar contraseña</button>
      </form>
    </div>
  </div>
</div>