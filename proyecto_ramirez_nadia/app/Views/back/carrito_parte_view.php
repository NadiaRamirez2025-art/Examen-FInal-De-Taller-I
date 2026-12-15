<?php
$exito = session()->getFlashdata('success');
$aviso = session()->getFlashdata('mensaje');
?>

<?php if ($exito): ?>
    <div class="container-fluid mt-3">
        <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm" role="alert">
            <i class="fas fa-check-circle me-2"></i> <?= esc($exito) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    </div>
<?php endif; ?>

<?php if ($aviso): ?>
    <div class="container-fluid mt-3">
        <div class="alert alert-warning alert-dismissible fade show border-0 shadow-sm" role="alert">
            <i class="fas fa-exclamation-circle me-2"></i> <?= esc($aviso) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    </div>
<?php endif; ?>

<div class="container-fluid p-0 my-4">
    <div class="card shadow-sm border-0 rounded-0">
        <div class="card-header bg-white py-5 border-0">
            <h2 class="fw-bold text-center mb-0 text-uppercase" style="letter-spacing: 4px;">Mi Carrito de Compras</h2>
        </div>

        <div class="card-body p-0">
            <?php
            $cart = \Config\Services::cart();
            $contents = $cart->contents();
            ?>

            <?php if (empty($contents)): ?>
                <div class="text-center py-5">
                    <i class="fas fa-shopping-cart fa-4x text-light mb-3"></i>
                    <?php if (!$exito): ?>
                        <p class="h4 text-muted">Tu carrito está actualmente vacío.</p>
                    <?php endif; ?>
                    <a href="<?= base_url('categoria') ?>" class="btn btn-dark rounded-0 px-5 mt-3">SEGUIR COMPRANDO</a>
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-dark">
                            <tr>
                                <th class="py-4" style="width: 35%;">Descripción del Producto</th>
                                <th class="py-4 text-center" style="width: 15%;">Precio Unitario</th>
                                <th class="py-4 text-center" style="width: 10%;">Cantidad</th>
                                <th class="py-4 text-center" style="width: 15%;">Subtotal</th>
                                <th class="py-4 text-center" style="width: 10%;">Acción</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $gran_total = 0;
                            foreach ($contents as $item):
                                $gran_total += $item['subtotal'];
                            ?>
                                <tr>
                                    <td>
                                        <span class="fw-bold text-uppercase d-block" style="font-size: 1rem; color: #333;"><?= esc($item['name']) ?></span>
                                        <small class="text-muted">SKU: <?= $item['id'] ?></small>
                                    </td>
                                    <td class="text-center text-muted">$ <?= number_format($item['price'], 2) ?></td>
                                    <td class="text-center">
                                        <div class="d-inline-flex align-items-center border bg-light px-3 py-2 fw-bold">
                                            <?= $item['qty'] ?>
                                        </div>
                                    </td>
                                    <td class="text-center fw-bold text-dark" style="font-size: 1.1rem;">
                                        $ <?= number_format($item['subtotal'], 2) ?>
                                    </td>
                                    <td class="text-center">
                                        <a href="<?= base_url('carrito_elimina/' . $item['rowid']) ?>"
                                           class="btn btn-link text-danger p-0"
                                           onclick="return confirm('¿Deseas quitar este producto de tu carrito?');"
                                           title="Eliminar">
                                            <i class="fas fa-trash-alt fa-lg"></i>
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <div class="row g-0 border-top bg-light">
                    <div class="col-md-7 p-5">
                        <a href="<?= base_url('categoria') ?>" class="btn btn-outline-dark rounded-0 px-4 text-uppercase fw-bold" style="font-size: 0.8rem; letter-spacing: 1px;">
                            <i class="fas fa-arrow-left me-2"></i> Continuar Comprando
                        </a>
                    </div>
                    <div class="col-md-5 p-5 bg-white border-start shadow-sm">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <span class="text-muted text-uppercase fw-bold" style="letter-spacing: 1px;">Total Estimado:</span>
                            <h2 class="fw-bold mb-0" style="color: #000;">$ <?= number_format($gran_total, 2) ?></h2>
                        </div>

                        <form action="<?= base_url('carrito_comprar') ?>" method="post">
                            <?= csrf_field() ?>
                            <label for="forma_pago" class="text-muted text-uppercase fw-bold small mb-2">Forma de pago:</label>
                            <select name="forma_pago" id="forma_pago" class="form-select">
                                <option value="efectivo">Efectivo</option>
                                <option value="transferencia">Transferencia</option>
                                <option value="tarjeta_credito">Tarjeta de Crédito</option>
                                <option value="tarjeta_debito">Tarjeta de Débito</option>
                            </select>
                            <button type="submit" class="btn btn-dark w-100 mt-3">CONFIRMAR COMPRA</button>
                        </form>

                        <div class="text-center mt-3">
                            <a href="<?= base_url('borrar') ?>"
                               class="btn btn-link text-muted text-decoration-none small text-uppercase fw-bold"
                               style="letter-spacing: 1px;"
                               onclick="return confirm('¿Estás seguro de que deseas vaciar todo el carrito?');">
                                Vaciar Carrito
                            </a>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>