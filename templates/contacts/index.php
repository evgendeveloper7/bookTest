<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 mb-0">Моя телефонна книга</h1>
</div>

<?php if (!empty($flash)): ?>
    <div class="alert alert-info"><?= e($flash) ?></div>
<?php endif; ?>

<div class="card mb-4 shadow-sm">
    <div class="card-body">
        <h2 class="h5 mb-3">Додати контакт</h2>
        <form id="createContactForm" action="/contacts" method="post" enctype="multipart/form-data" class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Ім'я</label>
                <input type="text" name="first_name" class="form-control" minlength="2" required>
                <div class="invalid-feedback"></div>
            </div>
            <div class="col-md-6">
                <label class="form-label">Прізвище</label>
                <input type="text" name="last_name" class="form-control" minlength="2" required>
                <div class="invalid-feedback"></div>
            </div>
            <div class="col-md-6">
                <label class="form-label">Телефон</label>
                <input type="text" name="phone" class="form-control" placeholder="+380 (XX) XXX-XX-XX" maxlength="19" inputmode="numeric" pattern="^\+380 \(\d{2}\) \d{3}-\d{2}-\d{2}$" autocomplete="tel" required>
                <div class="invalid-feedback"></div>
            </div>
            <div class="col-md-6">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" required>
                <div class="invalid-feedback"></div>
            </div>
            <div class="col-md-6">
                <label class="form-label">Зображення (jpg/png до 5MB)</label>
                <input type="file" name="image" accept=".jpg,.jpeg,.png" class="form-control">
                <div class="invalid-feedback"></div>
            </div>
            <div class="col-12">
                <button class="btn btn-primary">Додати (AJAX)</button>
            </div>
        </form>
        <div id="createContactMessage" class="mt-3"></div>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        <h2 class="h5 mb-3">Список абонентів</h2>

        <?php if (empty($contacts)): ?>
            <p class="text-muted mb-0">Поки немає жодного контакту.</p>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table align-middle" id="contactsTable">
                    <thead>
                    <tr>
                        <th>ID</th>
                        <th>Фото</th>
                        <th>Ім'я</th>
                        <th>Прізвище</th>
                        <th>Телефон</th>
                        <th>Email</th>
                        <th>Дії</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($contacts as $contact): ?>
                        <tr data-id="<?= (int) $contact['id'] ?>">
                            <td><?= (int) $contact['id'] ?></td>
                            <td>
                                <?php if (!empty($contact['image'])): ?>
                                    <img src="<?= e($contact['image']) ?>" alt="avatar" class="avatar-sm">
                                <?php else: ?>
                                    <span class="text-muted">—</span>
                                <?php endif; ?>
                            </td>
                            <td><?= e($contact['first_name']) ?></td>
                            <td><?= e($contact['last_name']) ?></td>
                            <td><?= e($contact['phone']) ?></td>
                            <td><?= e($contact['email'] ?? '') ?></td>
                            <td class="d-flex gap-2">
                                <a class="btn btn-sm btn-outline-primary" href="/contacts/<?= (int) $contact['id'] ?>">Перегляд</a>
                                <a class="btn btn-sm btn-outline-secondary" href="/contacts/<?= (int) $contact['id'] ?>/edit">Редагувати</a>
                                <button class="btn btn-sm btn-outline-danger btn-delete-contact" data-id="<?= (int) $contact['id'] ?>">Видалити</button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>
