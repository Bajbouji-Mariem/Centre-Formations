<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

require_once '../backend/config.php';

$erreur = '';




if ($_SERVER['REQUEST_METHOD'] === 'POST') {

  

    

    try {
        $id= $_SESSION["user_id"];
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