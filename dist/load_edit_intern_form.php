<?php
if (!isset($_GET['id'])) {
    http_response_code(400);
    exit('Invalid request');
}

require 'connection.php';

$id = (int)$_GET['id'];

$stmt = $pdo->prepare("SELECT * FROM interns WHERE intern_id = ?");
$stmt->execute([$id]);
$intern = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$intern) {
    http_response_code(404);
    exit('Intern not found');
}

require 'edit_intern_form.php';
