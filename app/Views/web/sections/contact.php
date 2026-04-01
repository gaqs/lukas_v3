<?= $this->extend('web/layout/app') ?>

<?= $this->section('title') ?>Inicio <?= $this->endSection() ?>

<?= $this->section('main') ?>

<section id="contact" class="bg-primary bg-gradient pb-5">
    <div class="container">
        <div class="d-flex flex-row">
            <div class="flex-fill pe-3" style="width:40%">
                <iframe src="https://www.google.com/maps/embed?pb=!1m14!1m12!1m3!1d1583.8611429246084!2d-72.93737723726674!3d-41.46239721118022!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!5e0!3m2!1ses!2scl!4v1774445686705!5m2!1ses!2scl" width="100%" height="100%" style="border:0;" allowfullscreen></iframe>
            </div>
            <div class="flex-fill" style="width:60%">
                
                <div class="card shadow-lg border-0 rounded-lg">
                    <div class="card-header pt-4 pb-3">
                        <h1 class="display-6 fw-boldest text-primary">Dudas? Consultas? Escribenos...</h1>
                        <p>Concurso Lukas para Emprender</p>
                    </div>

                    <div class="card-body">
                        <form action="<?= base_url('contact/helpme'); ?>" method="post">
                            <?= csrf_field() ?>
                            <div class="row">   
                                <div class="col-md-12">
                                    <?php showFlashMessage(); ?>
                                </div>
                                <div class="col-md-7">
                                    <div class="form-floating mb-3">
                                        <input type="text" class="form-control" id="input_name" name="name" placeholder="">
                                        <label for="input_name">Nombre Completo</label>
                                    </div>
                                </div>
                                <div class="col-md-5">
                                    <div class="form-floating mb-3">
                                        <input type="text" class="form-control" id="input_phone" name="phone" placeholder="">
                                        <label for="input_phone">Teléfono</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-floating mb-3">
                                        <input type="email" class="form-control" id="input_email" name="email" placeholder="">
                                        <label for="input_email">Correo electrónico</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-floating mb-3">
                                        <input type="text" class="form-control" id="input_subject" name="subject" placeholder="">
                                        <label for="input_subject">Asunto</label>
                                    </div>
                                </div>
                                <div class="col-md-12 mb-3">
                                    <div class="form-floating">
                                        <textarea class="form-control" placeholder="" id="textarea_message" name="message" style="height:100px;" maxlength="500"></textarea>
                                        <label for="textarea_message">Mensaje</label>
                                    </div>
                                </div>
                            </div>
                            <?php if (isset($validation)): ?>
                                <div class="col-12 mb-3">
                                    <?= $validation->listErrors('custom') ?>
                                </div>
                            <?php endif ?>
                            <div class="mt-4 mb-0">
                                <div class="d-grid">
                                    <button type="submit" class="btn btn-primary btn-block btn-lg submit_something">
                                        <i class="fa-solid fa-paper-plane"></i> Enviar mensaje
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>

                </div>
            </div>
        </div>

    </div>
</section>

<?= $this->endSection() ?>