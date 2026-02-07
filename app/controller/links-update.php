<?php
$title = "Actualizar enlace";

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /links');
    exit;
}

$id = isset($_POST['id']) ? intval($_POST['id']) : 0;
$titleInput = trim($_POST['title'] ?? '');
$url = trim($_POST['url'] ?? '');
$description = trim($_POST['description'] ?? '');

$errors = [];
if ($id <= 0) {
    $errors[] = 'ID inválido.';
}
if ($titleInput === '') {
    $errors[] = 'El título es obligatorio.';
}
if ($url === '') {
    $errors[] = 'La URL es obligatoria.';
} elseif (!filter_var($url, FILTER_VALIDATE_URL)) {
    $errors[] = 'La URL no es válida.';
}

if (!empty($errors)) {
    // Rehydrate $link for the edit view
    $link = ['id' => $id, 'title' => $titleInput, 'url' => $url, 'description' => $description];
    require __DIR__ . '/../../resources/links-edit.template.php';
    exit;
}

$db->query(
    'UPDATE links SET title = :title, url = :url, description = :description WHERE id = :id',
    [
        'title' => $titleInput,
        'url' => $url,
        'description' => $description,
        'id' => $id
    ]
);

header('Location: /links');
exit;
