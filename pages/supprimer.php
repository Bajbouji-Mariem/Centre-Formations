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

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Supprimer mon compte</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

    <main class="page">
        <section class="form-card">

            <h2>Supprimer mon compte</h2>

            <p>Voulez-vous vraiment supprimer votre compte ?</p>

            <p><?= htmlspecialchars($erreur) ?></p>

            <form action="supprimer.php?id=<?= $id ?>" method="post">

                <input type="hidden" name="csrf_token"
                    value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">

                <button class="btn" type="submit">
                    Confirmer la suppression
                </button>

                <a class="btn btn-outline" href="profil.php">
                    Annuler
                </a>

            </form>

        </section>
    </main>

</body>
</html>