<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

require_once '../backend/config.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$erreur = '';

if ($id !== (int)$_SESSION['user_id']) {
    exit('Accès interdit.');
}

if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $token = $_POST['csrf_token'] ?? '';

    if (!is_string($token) || !hash_equals($_SESSION['csrf_token'], $token)) {
        exit('Requête invalide.');
    }

    try {
        $sql = "DELETE FROM Members WHERE id = :id";

        $stmt = $connection->prepare($sql);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();

        session_unset();
        session_destroy();

        header('Location: register.php');
        exit();

    } catch (PDOException $e) {
        $erreur = 'Erreur lors de la suppression du compte.';
    }
}
?>