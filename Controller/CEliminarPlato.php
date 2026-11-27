<?php
require_once __DIR__ . '/../Repository/PlatoRepository.php';

if (!isset($_GET['id'])) {
    header("Location: ../View/VListarPlatos.php?error=missing_id");
    exit;
}

$id = intval($_GET['id']);
$repo = new PlatoRepository();

try {
    $repo->deletePlato($id);
    header("Location: ../View/VListarPlatos.php?msg=deleted");
    exit;
} catch (Exception $e) {
    $error = urlencode($e->getMessage());
    header("Location: ../View/VListarPlatos.php?error=$error");
    exit;
}
