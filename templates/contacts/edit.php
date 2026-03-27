<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 mb-0">Редагування контакту #<?= (int) $contact['id'] ?></h1>
    <a class="btn btn-outline-secondary" href="/contacts/<?= (int) $contact['id'] ?>">Скасувати</a>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        <form action="/contacts/<?= (int) $contact['id'] ?>/update" method="post" enctype="multipart/form-data" class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Ім'я</label>
                <input type="text" name="first_name" class="form-control <?= !empty($errors['first_name']) ? 'is-invalid' : '' ?>" value="<?= e($contact['first_name']) ?>" required>
                <?php if (!empty($errors['first_name'])): ?>
                    <div class="invalid-feedback"><?= e($errors['first_name']) ?></div>
                <?php endif; ?>
            </div>
            <div class="col-md-6">
                <label class="form-label">Прізвище</label>
                <input type="text" name="last_name" class="form-control <?= !empty($errors['last_name']) ? 'is-invalid' : '' ?>" value="<?= e($contact['last_name']) ?>" required>
                <?php if (!empty($errors['last_name'])): ?>
                    <div class="invalid-feedback"><?= e($errors['last_name']) ?></div>
                <?php endif; ?>
            </div>
            <div class="col-md-6">
                <label class="form-label">Телефон</label>
                <input type="text" name="phone" class="form-control <?= !empty($errors['phone']) ? 'is-invalid' : '' ?>" value="<?= e($contact['phone']) ?>" placeholder="+380 (XX) XXX-XX-XX" maxlength="19" inputmode="numeric" pattern="^\+380 \(\d{2}\) \d{3}-\d{2}-\d{2}$" autocomplete="tel" required>
                <?php if (!empty($errors['phone'])): ?>
                    <div class="invalid-feedback"><?= e($errors['phone']) ?></div>
                <?php endif; ?>
            </div>
            <div class="col-md-6">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control <?= !empty($errors['email']) ? 'is-invalid' : '' ?>" value="<?= e($contact['email'] ?? '') ?>" required>
                <?php if (!empty($errors['email'])): ?>
                    <div class="invalid-feedback"><?= e($errors['email']) ?></div>
                <?php endif; ?>
            </div>
            <div class="col-md-6">
                <label class="form-label">Нове зображення</label>
                <input type="file" name="image" accept=".jpg,.jpeg,.png" class="form-control <?= !empty($errors['image']) ? 'is-invalid' : '' ?>">
                <?php if (!empty($errors['image'])): ?>
                    <div class="invalid-feedback"><?= e($errors['image']) ?></div>
                <?php endif; ?>
            </div>
            <div class="col-md-6">
                <?php if (!empty($contact['image'])): ?>
                    <img src="<?= e($contact['image']) ?>" alt="contact image" class="avatar-lg border rounded">
                <?php endif; ?>
            </div>
            <div class="col-12">
                <button class="btn btn-success">Зберегти</button>
            </div>
        </form>
    </div>
</div>
