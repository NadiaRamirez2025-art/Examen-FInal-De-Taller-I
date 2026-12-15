
<<div class="container-fluid">
    <div class="card-body">
        <form action="<?= base_url('filtrar') ?>" method="get">
            <select name="categoria_id" class="form-select" onchange="this.form.submit()">
                <option value="">-- Buscar por categorías --</option>
                <?php foreach ($categorias as $cat): ?>
                    <option value="<?= $cat['id_categoria'] ?>"
                        <?= (isset($categoria_seleccionada) && $categoria_seleccionada == $cat['id_categoria']) ? 'selected' : '' ?>>
                        <?= esc($cat['descripcion']) ?>
                    </option>
                <?php endforeach ?>
            </select>
        </form>
    </div>
</div>

<div class="container colorF">
    <div class="row">
        <div class="col-md-1"></div> <!-- COLUMNA IZDA. GRID -->

        <div class="col"> <!-- COLUMNA CENTRAL GRID -->
            <div class="row">
                <div class="col-md-12">

                    <?php if (empty($productos)) : ?>

                        <div class="container-fluid">
                            <div class="well">
                                <h2 class="text-center tit">No hay Productos</h2>
                            </div>
                        </div>

                    <?php else : ?>

                        <div class="container-fluid mt-2 mb-3">
                            <h2 class="text-center tit">Todos los Productos</h2>
                        </div>

                        <div class="container-fluid">
                            <div class="row text-center d-flex justify-content-center">

                                <?php foreach ($productos as $row) : ?>
                                    <div class="col-md-3 col-sm-6 hero-feature card-section mb-4">
                                        <div class="thumbnail h-100 d-flex flex-column justify-content-between p-3 border rounded shadow-sm">

                                            <div class="contenedor-img d-flex align-items-center justify-content-center mb-3" style="height: 180px; overflow: hidden;">
                                                <img src="<?= base_url('assets/img/' . $row['imagen']) ?>"
                                                     class="img-fluid"
                                                     style="max-height: 100%; max-width: 100%; object-fit: contain;"
                                                     alt="<?= esc($row['nombre_prod']) ?>" />
                                            </div>

                                            <div class="caption text-center">
                                                <h4 class="subtitulo" style="min-height: 50px; display: flex; align-items: center; justify-content: center; font-size: 1.1rem;">
                                                    <?= esc($row['nombre_prod']) ?>
                                                </h4>

                                                <p class="subtitulo fw-bold text-dark">Precio: $ <?= $row['precio_vta'] ?></p>

                                                <div class="mb-3" style="height: 40px;">
                                                    <?php if ($row['stock'] == 0) : ?>
                                                        <span class="badge bg-danger">Sin Stock</span>
                                                    <?php elseif ($row['stock'] >= $row['stock_min']) : ?>
                                                        <small class="text-muted">Quedan <?= $row['stock'] ?> disponibles</small>
                                                    <?php endif ?>
                                                </div>

                                                <div class="mt-auto">
                                                    <?php if ($row['stock'] > 0) : ?>
                                                        <?php if (session()->get('logged_in')) : ?>
                                                            <?= form_open('carrito_agrega') ?>
                                                                <?= form_hidden('id_producto', $row['id_producto']) ?>
                                                                <?= form_hidden('nombre_prod', $row['nombre_prod']) ?>
                                                                <?= form_hidden('precio_vta', $row['precio_vta']) ?>
                                                                <?= form_hidden('stock', $row['stock']) ?>
                                                                <?= form_hidden('imagen', $row['imagen']) ?>
                                                                <?= form_submit([
                                                                    'class' => 'btn btn-secondary w-100 btn-sm',
                                                                    'value' => 'Agregar al Carrito',
                                                                    'name'  => 'action'
                                                                ]) ?>
                                                            <?= form_close() ?>
                                                        <?php else : ?>
                                                            <a href="<?= base_url('login') ?>" class="btn btn-outline-dark btn-sm w-100">Registrarse para comprar</a>
                                                        <?php endif ?>
                                                    <?php endif ?>
                                                </div>
                                            </div>

                                        </div>
                                    </div>
                                <?php endforeach ?>

                            </div>
                            <hr>

                            <!-- Paginación -->
                            <?php if (isset($pager)) : ?>
                                <div class="d-flex justify-content-center mt-3 mb-4">
                                    <?= $pager->links() ?>
                                </div>
                            <?php endif ?>
                        </div>

                    <?php endif ?>

                </div>
            </div>
        </div> <!-- FIN DE COLUMNA CENTRAL GRID -->

        <div class="col-md-1"></div> <!-- COLUMNA DCHA. GRID -->
    </div>
</div>