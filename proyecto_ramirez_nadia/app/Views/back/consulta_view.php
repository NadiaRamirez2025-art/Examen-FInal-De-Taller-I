<?php if (session()->getFlashdata('success')): ?>
    <div class="container mt-4">
        <div class="alert alert-success alert-dismissible fade show shadow-sm border-0" role="alert">
            <i class="fas fa-check-circle me-2"></i> <?= session()->getFlashdata('success') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    </div>
<?php endif; ?>

<div class="container py-5">
    <div class="row g-5">
        
        <div class="col-lg-5">
            <h2 class="fw-bold text-uppercase mb-4">Contacto</h2>
            <p class="text-muted mb-4">
                En <strong>Tienda GLOW UP</strong>, valoramos tu opinión y estamos comprometidos a proporcionarte la mejor atención. Escríbenos y resolveremos tus dudas a la brevedad.
            </p>

            <div class="mb-4">
                <div class="d-flex align-items-center mb-3">
                    <div class="btn-dark btn-sm rounded-circle me-3"><i class="fas fa-envelope"></i></div>
                    <span>tiendaOnline@gmail.com</span>
                </div>
                <div class="d-flex align-items-center mb-4">
                    <div class="btn-dark btn-sm rounded-circle me-3"><i class="fas fa-map-marker-alt"></i></div>
                    <span>Corrientes, Argentina (3400)</span>
                </div>
            </div>

            <div class="rounded overflow-hidden shadow-sm border" style="height: 300px;">
                <iframe 
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d113248.97017056686!2d-58.8340455!3d-27.4692131!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x94456b79d5bed36b%3A0xfa999f513b90546f!2sCorrientes!5e0!3m2!1ses-419!2sar!4v1705760000000!5m2!1ses-419!2sar" 
                    width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy">
                </iframe>
            </div>
        </div>

        <div class="col-lg-7">
            <div class="card border-0 shadow-lg p-4 p-md-5 rounded-4">
                <h3 class="fw-bold mb-4">Formulario de Consulta</h3>
                
                <form method="post" action="<?= base_url('enviar_consulta') ?>">
                    <div class="mb-3">
                        <label for="inputEmail" class="form-label fw-semibold">Tu Correo Electrónico</label>
                        <input type="email" class="form-control form-control-lg bg-light border-0" id="inputEmail" name="email" placeholder="ejemplo@correo.com" required>
                    </div>

                    <div class="mb-3">
                        <label for="inputmotivoconsulta" class="form-label fw-semibold">Motivo de la Consulta</label>
                        <input type="text" class="form-control form-control-lg bg-light border-0" id="inputmotivoconsulta" name="motivo" placeholder="Ej: Información de producto" required>
                    </div>

                    <div class="mb-4">
                        <label for="inputMensaje1" class="form-label fw-semibold">Mensaje</label>
                        <textarea class="form-control bg-light border-0" id="inputMensaje1" name="mensaje" rows="4" style="resize: none;" placeholder="Escribe tu consulta aquí..." required></textarea>
                    </div>

                    <div class="d-grid gap-2 d-md-flex justify-content-md-start">
                        <button type="submit" class="btn btn-dark btn-lg px-5 rounded-pill shadow-sm">
                            <i class="fas fa-paper-plane me-2"></i>Enviar
                        </button>
                        <a href="<?= base_url('/') ?>" class="btn btn-outline-secondary btn-lg px-4 rounded-pill">
                            Cancelar
                        </a>
                    </div>
                </form>
            </div>
        </div>

    </div>
</div>