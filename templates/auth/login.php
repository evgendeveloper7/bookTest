<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card shadow-sm">
            <div class="card-body p-4">
                <h1 class="h4 mb-3">Авторизація</h1>

                <?php if (!empty($flash)): ?>
                    <div class="alert alert-success"><?= e($flash) ?></div>
                <?php endif; ?>

                <?php if (!empty($errors['common'])): ?>
                    <div class="alert alert-danger"><?= e($errors['common']) ?></div>
                <?php endif; ?>

                <form method="post" action="/login" novalidate>
                    <div class="mb-3">
                        <label class="form-label">Логін або Email</label>
                        <input type="text" name="login" class="form-control <?= !empty($errors['login']) ? 'is-invalid' : '' ?>" value="<?= e($old['login'] ?? '') ?>" required>
                        <?php if (!empty($errors['login'])): ?>
                            <div class="invalid-feedback"><?= e($errors['login']) ?></div>
                        <?php endif; ?>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Пароль</label>
                        <input type="password" name="password" class="form-control <?= !empty($errors['password']) ? 'is-invalid' : '' ?>" required>
                        <?php if (!empty($errors['password'])): ?>
                            <div class="invalid-feedback"><?= e($errors['password']) ?></div>
                        <?php endif; ?>
                    </div>
                    <button class="btn btn-primary w-100">Увійти</button>
                </form>

                <div class="mt-3 text-center">
                    Немає облікового запису? <a href="/register">Зареєструватися</a>
                </div>
            </div>
        </div>
    </div>
</div>
