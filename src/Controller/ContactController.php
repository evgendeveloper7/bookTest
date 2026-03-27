<?php

declare(strict_types=1);

namespace App\Controller;

use App\Core\View;
use App\Form\ContactForm;
use App\Repository\ContactRepository;

/**
 * Handles contact book HTTP endpoints.
 */
final class ContactController
{
    /**
     * @param array{id:int,login:string}|null $user Current authenticated user.
     * @param array{
     *     maxSize:int,
     *     allowedTypes:array<int,string>,
     *     dir:string
     * } $uploadConfig
     */
    public function __construct(
        private readonly View $view,
        private readonly ContactRepository $contacts,
        private readonly ContactForm $contactForm,
        private readonly ?array $user,
        private readonly array $uploadConfig,
    ) {}

    /**
     * Shows contact list page.
     *
     * @param array<string,mixed> $params
     */
    public function index(array $params = []): void
    {
        $userId = (int) ($this->user['id'] ?? 0);
        $items  = $this->contacts->allByUserId($userId);

        $flash = $_SESSION['flash'] ?? null;
        unset($_SESSION['flash']);

        echo $this->view->render('contacts/index', [
            'contacts' => $items,
            'user'     => $this->user,
            'flash'    => $flash,
        ]);
    }

    /**
     * Shows one contact card.
     *
     * @param array{id?:string} $params
     */
    public function show(array $params): void
    {
        $userId = (int) ($this->user['id'] ?? 0);
        $id     = (int) ($params['id'] ?? 0);
        $contact = $this->contacts->findByIdAndUserId($id, $userId);

        if ($contact === null) {
            http_response_code(404);
            echo $this->view->render('errors/404');
            return;
        }

        echo $this->view->render('contacts/show', [
            'contact' => $contact,
            'user'    => $this->user,
        ]);
    }

    /**
     * Renders edit form for one contact.
     *
     * @param array{id?:string} $params
     */
    public function edit(array $params): void
    {
        $userId = (int) ($this->user['id'] ?? 0);
        $id     = (int) ($params['id'] ?? 0);
        $contact = $this->contacts->findByIdAndUserId($id, $userId);

        if ($contact === null) {
            http_response_code(404);
            echo $this->view->render('errors/404');
            return;
        }

        echo $this->view->render('contacts/edit', [
            'contact' => $contact,
            'errors'  => [],
            'user'    => $this->user,
        ]);
    }

    /**
     * Creates new contact (supports AJAX and regular POST).
     *
     * @param array<string,mixed> $params
     */
    public function store(array $params = []): void
    {
        $this->contactForm->loadFromPost($_POST);
        $data = $this->contactForm->data();
        $isAjax = strtolower((string) ($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '')) === 'xmlhttprequest';

        if (!$this->contactForm->validate()) {
            $errors = $this->contactForm->errors();
            if ($isAjax) {
                $this->json(['success' => false, 'errors' => $errors], 422);
                return;
            }

            $_SESSION['flash'] = $errors['first_name'] ?? 'Помилка валідації.';
            header('Location: /contacts');
            exit;
        }

        $image = $this->processImageUpload();
        if (is_array($image) && isset($image['error'])) {
            if ($isAjax) {
                $this->json(['success' => false, 'errors' => ['image' => $image['error']]], 422);
                return;
            }

            $_SESSION['flash'] = $image['error'];
            header('Location: /contacts');
            exit;
        }

        $data['image'] = is_string($image) ? $image : null;

        $userId = (int) ($this->user['id'] ?? 0);
        $id = $this->contacts->create($userId, $data);
        $newContact = $this->contacts->findByIdAndUserId($id, $userId);

        if ($isAjax) {
            $this->json([
                'success' => true,
                'message' => 'Контакт успішно додано.',
                'contact' => $newContact,
            ]);
            return;
        }

        $_SESSION['flash'] = 'Контакт успішно додано.';
        header('Location: /contacts');
        exit;
    }

    /**
     * Updates contact fields.
     *
     * @param array{id?:string} $params
     */
    public function update(array $params): void
    {
        $userId = (int) ($this->user['id'] ?? 0);
        $id     = (int) ($params['id'] ?? 0);
        $existing = $this->contacts->findByIdAndUserId($id, $userId);

        if ($existing === null) {
            http_response_code(404);
            echo $this->view->render('errors/404');
            return;
        }

        $this->contactForm->loadFromPost($_POST);
        $data = $this->contactForm->data();
        if (!$this->contactForm->validate()) {
            echo $this->view->render('contacts/edit', [
                'contact' => array_merge($existing, $data),
                'errors'  => $this->contactForm->errors(),
                'user'    => $this->user,
            ]);
            return;
        }

        $image = $this->processImageUpload();
        if (is_array($image) && isset($image['error'])) {
            echo $this->view->render('contacts/edit', [
                'contact' => array_merge($existing, $data),
                'errors'  => ['image' => $image['error']],
                'user'    => $this->user,
            ]);
            return;
        }

        if (is_string($image)) {
            $data['image'] = $image;
        } else {
            $data['image'] = (string) ($existing['image'] ?? '');
        }

        $this->contacts->update($id, $userId, $data);
        $_SESSION['flash'] = 'Контакт оновлено.';
        header("Location: /contacts/{$id}");
        exit;
    }

    /**
     * Deletes user-owned contact.
     *
     * @param array{id?:string} $params
     */
    public function delete(array $params): void
    {
        $userId = (int) ($this->user['id'] ?? 0);
        $id     = (int) ($params['id'] ?? 0);
        $this->contacts->delete($id, $userId);

        $isAjax = strtolower((string) ($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '')) === 'xmlhttprequest';
        if ($isAjax) {
            $this->json(['success' => true, 'message' => 'Контакт видалено.']);
            return;
        }

        $_SESSION['flash'] = 'Контакт видалено.';
        header('Location: /contacts');
        exit;
    }

    /**
     * Validates and stores uploaded image.
     *
     * @return string|array{error:string}|null Relative file URL or error payload.
     */
    private function processImageUpload(): string|array|null
    {
        if (!isset($_FILES['image']) || (int) ($_FILES['image']['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
            return null;
        }

        $file = $_FILES['image'];
        if ((int) ($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
            return ['error' => 'Помилка під час завантаження файлу.'];
        }

        $size = (int) ($file['size'] ?? 0);
        if ($size > (int) $this->uploadConfig['maxSize']) {
            return ['error' => 'Розмір файлу не повинен перевищувати 5 МБ.'];
        }

        $tmpPath = (string) ($file['tmp_name'] ?? '');
        $mime    = mime_content_type($tmpPath) ?: '';
        $allowed = $this->uploadConfig['allowedTypes'] ?? [];
        if (!in_array($mime, $allowed, true)) {
            return ['error' => 'Дозволено тільки jpeg або png.'];
        }

        $extension = $mime === 'image/png' ? 'png' : 'jpg';
        $name = bin2hex(random_bytes(16)) . '.' . $extension;
        $destination = rtrim((string) $this->uploadConfig['dir'], DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . $name;

        if (!is_dir((string) $this->uploadConfig['dir'])) {
            mkdir((string) $this->uploadConfig['dir'], 0775, true);
        }

        if (!move_uploaded_file($tmpPath, $destination)) {
            return ['error' => 'Не вдалося зберегти файл.'];
        }

        return '/uploads/' . $name;
    }

    /**
     * Sends JSON response.
     *
     * @param array<string,mixed> $data
     */
    private function json(array $data, int $status = 200): void
    {
        http_response_code($status);
        header('Content-Type: application/json; charset=UTF-8');
        echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    }
}
