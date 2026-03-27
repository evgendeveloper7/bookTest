$(function () {

    function applyPhoneMask(rawValue) {
        const digits = (rawValue || '').replace(/\D/g, '').replace(/^380/, '');
        const limited = digits.slice(0, 9);

        let masked = '+380';
        if (limited.length > 0) {
            masked += ' (' + limited.slice(0, 2);
        }
        if (limited.length >= 2) {
            masked += ')';
        }
        if (limited.length > 2) {
            masked += ' ' + limited.slice(2, 5);
        }
        if (limited.length > 5) {
            masked += '-' + limited.slice(5, 7);
        }
        if (limited.length > 7) {
            masked += '-' + limited.slice(7, 9);
        }

        return masked;
    }

    function bindStrictPhoneMask($inputs) {
        if ($inputs.length === 0) {
            return;
        }

        const allowedControlKeys = new Set([
            'Backspace', 'Delete', 'Tab', 'ArrowLeft', 'ArrowRight', 'Home', 'End',
        ]);

        $inputs.each(function () {
            const $input = $(this);
            const current = ($input.val() || '').toString();
            const masked = applyPhoneMask(current);
            $input.val(masked === '+380' ? '+380 (' : masked);
        });

        $inputs.on('keydown', function (e) {
            if (e.ctrlKey || e.metaKey || e.altKey) {
                return;
            }
            if (allowedControlKeys.has(e.key)) {
                return;
            }
            if (!/^\d$/.test(e.key)) {
                e.preventDefault();
            }
        });

        $inputs.on('input', function () {
            $(this).val(applyPhoneMask($(this).val()));
        });

        $inputs.on('paste', function (e) {
            e.preventDefault();
            const text = (e.originalEvent.clipboardData || window.clipboardData).getData('text') || '';
            $(this).val(applyPhoneMask(text));
        });

        $inputs.on('focus', function () {
            const val = ($(this).val() || '').toString();
            if (val.trim() === '') {
                $(this).val('+380 (');
            }
        });
    }

    bindStrictPhoneMask($('input[name="phone"]'));

    const $form = $('#createContactForm');
    if ($form.length === 0) {
        return;
    }

    function clearValidation() {
        $form.find('.is-invalid').removeClass('is-invalid');
        $form.find('.invalid-feedback').text('');
    }

    function showMessage(type, text) {
        $('#createContactMessage').html(`<div class="alert alert-${type} mb-0">${text}</div>`);
    }

    function setFieldError(field, message) {
        const $input = $form.find(`[name="${field}"]`);
        $input.addClass('is-invalid');
        $input.siblings('.invalid-feedback').text(message);
    }

    function validateClientForm() {
        const values = {
            first_name: ($form.find('[name="first_name"]').val() || '').toString().trim(),
            last_name: ($form.find('[name="last_name"]').val() || '').toString().trim(),
            phone: ($form.find('[name="phone"]').val() || '').toString().trim(),
            email: ($form.find('[name="email"]').val() || '').toString().trim(),
        };
        const errors = {};
        const nameRegex = /^[\p{L}'\-\s]+$/u;
        const phoneRegex = /^\+380 \(\d{2}\) \d{3}-\d{2}-\d{2}$/;
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

        if (!values.first_name) {
            errors.first_name = "Ім'я є обов'язковим.";
        } else if (values.first_name.length < 2) {
            errors.first_name = "Ім'я має містити мінімум 2 символи.";
        } else if (!nameRegex.test(values.first_name)) {
            errors.first_name = "Ім'я може містити тільки літери, пробіли, апостроф і дефіс.";
        }

        if (!values.last_name) {
            errors.last_name = "Прізвище є обов'язковим.";
        } else if (values.last_name.length < 2) {
            errors.last_name = "Прізвище має містити мінімум 2 символи.";
        } else if (!nameRegex.test(values.last_name)) {
            errors.last_name = "Прізвище може містити тільки літери, пробіли, апостроф і дефіс.";
        }

        if (!values.phone) {
            errors.phone = 'Телефон є обов\'язковим.';
        } else if (!phoneRegex.test(values.phone)) {
            errors.phone = 'Використовуйте формат +380 (XX) XXX-XX-XX.';
        }

        if (!values.email) {
            errors.email = 'Email є обов\'язковим.';
        } else if (!emailRegex.test(values.email)) {
            errors.email = 'Невірний формат email.';
        }

        return errors;
    }

    function contactRow(contact) {
        const img = contact.image
            ? `<img src="${contact.image}" alt="avatar" class="avatar-sm">`
            : '<span class="text-muted">—</span>';

        const safeEmail = contact.email || '';

        return `<tr data-id="${contact.id}">
            <td>${contact.id}</td>
            <td>${img}</td>
            <td>${contact.first_name}</td>
            <td>${contact.last_name}</td>
            <td>${contact.phone}</td>
            <td>${safeEmail}</td>
            <td class="d-flex gap-2">
                <a class="btn btn-sm btn-outline-primary" href="/contacts/${contact.id}">Перегляд</a>
                <a class="btn btn-sm btn-outline-secondary" href="/contacts/${contact.id}/edit">Редагувати</a>
                <button class="btn btn-sm btn-outline-danger btn-delete-contact" data-id="${contact.id}">Видалити</button>
            </td>
        </tr>`;
    }

    $form.on('submit', function (e) {
        e.preventDefault();
        clearValidation();
        const errors = validateClientForm();
        if (Object.keys(errors).length > 0) {
            Object.keys(errors).forEach((field) => setFieldError(field, errors[field]));
            showMessage('danger', 'Перевірте правильність заповнення форми.');
            return;
        }

        showMessage('info', 'Збереження...');
        const formData = new FormData(this);

        $.ajax({
            url: '/contacts',
            method: 'POST',
            data: formData,
            contentType: false,
            processData: false,
            headers: { 'X-Requested-With': 'XMLHttpRequest' },
            success: function (response) {
                if (!response.success) {
                    showMessage('danger', 'Не вдалося додати контакт.');
                    return;
                }

                showMessage('success', response.message || 'Контакт додано.');
                const $tbody = $('#contactsTable tbody');
                if ($tbody.length) {
                    $tbody.prepend(contactRow(response.contact));
                } else {
                    window.location.reload();
                }
                $form[0].reset();
            },
            error: function (xhr) {
                const response = xhr.responseJSON || {};
                const errors = response.errors || {};

                Object.keys(errors).forEach((field) => {
                    setFieldError(field, errors[field]);
                });

                showMessage('danger', 'Перевірте дані форми.');
            },
        });
    });

    $(document).on('click', '.btn-delete-contact', function () {
        const id = $(this).data('id');
        if (!confirm('Видалити цей контакт?')) {
            return;
        }

        $.ajax({
            url: `/contacts/${id}/delete`,
            method: 'POST',
            headers: { 'X-Requested-With': 'XMLHttpRequest' },
            success: function () {
                $(`#contactsTable tr[data-id="${id}"]`).remove();
            },
            error: function () {
                alert('Помилка видалення контакту.');
            },
        });
    });
});
