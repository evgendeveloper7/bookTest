<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 mb-0">Перегляд контакту #<?= (int) $contact['id'] ?></h1>
    <a class="btn btn-outline-secondary" href="/contacts">Назад</a>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        <div class="row">
            <div class="col-md-4">
                <?php if (!empty($contact['image'])): ?>
                    <img src="<?= e($contact['image']) ?>" alt="contact image" class="img-fluid rounded border">
                <?php else: ?>
                    <div class="border rounded p-5 text-center text-muted">Немає зображення</div>
                <?php endif; ?>
            </div>
            <div class="col-md-8">
                <dl class="row mb-0">
                    <dt class="col-sm-4">Ім'я</dt>
                    <dd class="col-sm-8"><?= e($contact['first_name']) ?></dd>

                    <dt class="col-sm-4">Прізвище</dt>
                    <dd class="col-sm-8"><?= e($contact['last_name']) ?></dd>

                    <dt class="col-sm-4">Телефон</dt>
                    <dd class="col-sm-8"><?= e($contact['phone']) ?></dd>

                    <dt class="col-sm-4">Email</dt>
                    <dd class="col-sm-8"><?= e($contact['email'] ?? '') ?></dd>
                </dl>
            </div>
        </div>
    </div>
</div>
