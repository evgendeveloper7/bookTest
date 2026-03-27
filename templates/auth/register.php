<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card shadow-sm">
            <div class="card-body p-4">
                <h1 class="h4 mb-3">Реєстрація</h1>

                <?php if (!empty($errors['common'])): ?>
                    <div class="alert alert-danger"><?= e($errors['common']) ?></div>
                <?php endif; ?>

                <form method="post" action="/register" novalidate>
                    <div class="mb-3">
                        <label class="form-label">Логін</label>
                        <input type="text" name="login" maxlength="16" class="form-control <?= !empty($errors['login']) ? 'is-invalid' : '' ?>" value="<?= e($old['login'] ?? '') ?>" required>
                        <?php if (!empty($errors['login'])): ?>
                            <div class="invalid-feedback"><?= e($errors['login']) ?></div>
                        <?php endif; ?>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control <?= !empty($errors['email']) ? 'is-invalid' : '' ?>" value="<?= e($old['email'] ?? '') ?>" required>
                        <?php if (!empty($errors['email'])): ?>
                            <div class="invalid-feedback"><?= e($errors['email']) ?></div>
                        <?php endif; ?>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Пароль</label>
                        <input type="password" name="password" class="form-control <?= !empty($errors['password']) ? 'is-invalid' : '' ?>" required>
                        <div class="form-text">Мінімум 6 символів, великі/малі літери та цифри.</div>
                        <?php if (!empty($errors['password'])): ?>
                            <div class="invalid-feedback"><?= e($errors['password']) ?></div>
                        <?php endif; ?>
                    </div>
                    <button class="btn btn-success w-100">Створити акаунт</button>
                </form>

                <div class="mt-3 text-center">
                    Вже є обліковий запис? <a href="/login">Увійти</a>
                </div>
            </div>
        </div>
    </div>
</div>
