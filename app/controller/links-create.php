<?php
$title = "Proyectos";

if($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['title'] ?? '';
    $url = $_POST['url'] ?? '';
    $description = $_POST['description'] ?? '' ;
    $errors = [];
}
if (empty($title)) {
    $errors[] = "El título es obligatorio.";
}
if (empty($url)) {
    $errors[] = "La URL es obligatoria.";
}elseif (!filter_var($url, FILTER_VALIDATE_URL)) {
    $errors[] = "La URL no es válida.";
}
if (empty($description)) {
    $errors[] = "La descripción es obligatoria.";
}
if (empty($errors)){
    //estas ':title', ':url', ':description' son variables sql que luego se reemplazan con los valores reales
    $db->query('INSERT INTO links (title, url, description) VALUES (:title, :url, :description)', [
        'title' => $title,
        'url' => $url,
        'description' => $description
    ]);
    //Este método redirige al usuario a la página de enlaces después de crear uno nuevo
    header('Location: /links');
}



require __DIR__ . '/../../resources/links-create.template.php';
