<?php
$title = "Editar enlace";

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($id <= 0) {
    header('Location: /links');
    exit;
}

$db->query('SELECT * FROM links WHERE id = :id', ['id' => $id]);
$results = $db->get();
if (empty($results)) {
    header('Location: /links');
    exit;
}

$link = $results[0];

require __DIR__ . '/../../resources/links-edit.template.php';
