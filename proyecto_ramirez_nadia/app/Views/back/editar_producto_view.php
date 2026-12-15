<div class="container mt-5 mb-5">
    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white text-center py-3">
            <h4 class="mb-0">Editar Producto</h4>
        </div>
        
        <div class="card-body p-4">
            <?php if (session()->getFlashdata('success')): ?>
                <div class='alert alert-success alert-dismissible fade show text-center' role='alert'>
                    <?= session()->getFlashdata('success') ?>
                    <button type='button' class='btn-close' data-bs-dismiss='alert'></button>
                </div>
            <?php endif; ?>

            <?php $validation = \Config\Services::validation(); ?>

            <form method="post" action="<?= base_url('modifica/' . $old['id_producto']); ?>" enctype="multipart/form-data">
                <?= csrf_field(); ?>

                <div class="row g-4">
                    <div class="col-md-8">
                        <div class="row g-3">
                            <div class="col-sm-12">
                                <label class="form-label fw-bold">Descripción del producto</label>
                                <input name="nombre-prod" type="text" class="form-control <?= $validation->hasError('nombre-prod') ? 'is-invalid' : '' ?>" value="<?= $old['nombre_prod']; ?>">
                                <div class="invalid-feedback"><?= $validation->getError('nombre-prod'); ?></div>
                            </div>

                            <div class="col-md-12">
                                <label class="form-label fw-bold">Código de categoría</label>
                                <select name="cod_categoria" class="form-select <?= $validation->hasError('cod_categoria') ? 'is-invalid' : '' ?>">
                                    <option value="<?= $categoria_producto['id_categoria'] ?>" selected>
                                        MANTENER ACTUAL: <?= $categoria_producto['id_categoria'] ?> - <?= $categoria_producto['descripcion'] ?>
                                    </option>
                                    <?php foreach ($categorias as $categoria) : ?>
                                        <option value="<?= $categoria['id_categoria'] ?>">
                                            <?= $categoria['id_categoria'] ?> - <?= $categoria['descripcion'] ?>
                                        </option>
                                    <?php endforeach ?>
                                </select>
                                <div class="invalid-feedback"><?= $validation->getError('cod_categoria'); ?></div>
                            </div>
                           <div class="col-sm-6">
                                <label class="form-label fw-bold">Precio Costo</label>
                                <div class="input-group has-validation">
                                    <span class="input-group-text">$</span>
                                    <input name="precio" type="number" step="0.01" min="0.01" required
                                        class="form-control <?= $validation->hasError('precio') ? 'is-invalid' : '' ?>"
                                        value="<?= set_value('precio', $old['precio']) ?>">
                                    <div class="invalid-feedback"><?= $validation->getError('precio') ?></div>
                                </div>
                            </div>

                            <div class="col-sm-6">
                                <label class="form-label fw-bold">Precio de Venta</label>
                                <div class="input-group has-validation">
                                    <span class="input-group-text">$</span>
                                    <input name="precio-venta" type="number" step="0.01" min="0.01" required
                                        class="form-control <?= $validation->hasError('precio-venta') ? 'is-invalid' : '' ?>"
                                        value="<?= set_value('precio-venta', $old['precio_vta']) ?>">
                                    <div class="invalid-feedback"><?= $validation->getError('precio-venta') ?></div>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <label class="form-label fw-bold">Stock Actual</label>
                                <input name="stock" type="number" min="1" step="1" required
                                    class="form-control <?= $validation->hasError('stock') ? 'is-invalid' : '' ?>"
                                    value="<?= set_value('stock', $old['stock']) ?>">
                                <div class="invalid-feedback"><?= $validation->getError('stock') ?></div>
                            </div>
                            <div class="col-sm-6">
                                <label class="form-label fw-bold">Stock Mínimo</label>
                                <input name="stock-min" type="number" min="1" step="1" required
                                    class="form-control <?= $validation->hasError('stock-min') ? 'is-invalid' : '' ?>"
                                    value="<?= set_value('stock-min', $old['stock_min']) ?>">
                                <div class="invalid-feedback"><?= $validation->getError('stock-min') ?></div>
                            </div>
                    <div class="col-md-4 text-center border-start">
                        <label class="form-label fw-bold mb-3 d-block">Imagen Actual</label>
                        <div class="mb-3">
                            <img class="img-thumbnail shadow-sm" style="max-height: 200px; width: auto;" src="<?= base_url('assets/img/' . $old['imagen']) ?>" alt="Producto">
                        </div>
                        <div class="mb-3 px-2 text-start">
                            <label class="form-label small text-muted">Cambiar imagen (opcional):</label>
                            <input type="file" name="imagen" class="form-control form-control-sm <?= $validation->hasError('imagen') ? 'is-invalid' : '' ?>">
                            <div class="invalid-feedback"><?= $validation->getError('imagen'); ?></div>
                        </div>
                    </div>
                </div>

                <hr class="my-4">

                <div class="d-flex justify-content-center gap-3">
                    <button class="btn btn-danger px-4" type="reset">
                        <i class="bi bi-arrow-counterclockwise"></i> Reiniciar
                    </button>
                    <button class="btn btn-success px-4" type="submit">
                        <i class="bi bi-save"></i> Guardar Cambios
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>