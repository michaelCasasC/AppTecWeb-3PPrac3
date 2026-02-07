<?php
$title = "Eliminar enlace";

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /links');
    exit;
}

$id = isset($_POST['id']) ? intval($_POST['id']) : 0;
if ($id <= 0) {
    header('Location: /links');
    exit;
}

$db->query('DELETE FROM links WHERE id = :id', ['id' => $id]);

header('Location: /links');
exit;
