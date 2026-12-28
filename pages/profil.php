<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

require_once "../backend/config.php";


$user_id = $_SESSION['user_id'];
$lastdate = $_SESSION['lastdate'] ?? '';

$sql = "SELECT nom, prenom, email, id_formation 
        FROM Members WHERE id = :id";

$stmt = connection->prepare($sql);
$stmt->bindParam(':id', $user_id, PDO::PARAM_INT);
$stmt->execute();

$member = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$member) {
    exit('Membre introuvable.');
}

?>



<!doctype html>
<html lang="fr">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Mon profil | Espace Membre</title>
  <link rel="stylesheet" href="../css/style.css">
</head>

<body>
  <header class="site-header">
    <div class="nav-wrap">
      <a class="brand" href="register.php"><span class="brand-mark">E</span> Espace Membre</a>
      <nav class="nav-links" aria-label="Navigation principale">
        <a href="register.php">Accueil</a>
        <a href="register.php">Inscription</a>
        <a href="login.php">Connexion</a>
        <a href="profil.php">Mon profil</a>
      </nav>
      <a class="nav-cta" href="register.php">Créer un compte</a>
    </div>
  </header>
  <main class="page">
    <div class="page-heading"><span class="eyebrow">Espace personnel</span>
      <h1>Mon profil</h1>
      <p>Consultez et mettez à jour vos informations personnelles.</p>
    </div>
    <div class="layout profile-layout">
      <aside class="profile-side">
        <div class="avatar">
            <?= htmlspecialchars(mb_strtoupper(
                mb_substr($member['prenom'], 0, 1) .
                mb_substr($member['nom'], 0, 1)
            )) ?>
        </div>

        <h3>
            <?= htmlspecialchars($member['prenom'] . ' ' . $member['nom']) ?>
        </h3>

        <p><?= htmlspecialchars($member['email']) ?></p>
        <nav class="side-links"><a class="active" href="profil.php">Informations personnelles</a><a href="login.php">Déconnexion</a><a href="supprimer.php">Supprimer mon compte</a></nav>
        <div class="last-login">✓ Dernière connexion<br><strong><?= htmlspecialchars($lastdate) ?></strong></div>
      </aside>
      <section class="form-card">
        <h2>Informations personnelles</h2>
        <p class="form-subtitle">Modifiez les champs souhaités puis enregistrez.</p>
        <form action="" method="post">
          <div class="form-grid">
            <div class="field"><label for="nom">Nom</label><input id="nom" name="nom" type="text" value="<?= htmlspecialchars($member['nom']) ?>" ></div>
            <div class="field"><label for="prenom">Prénom</label><input id="prenom" name="prenom" type="text" value="<?= htmlspecialchars($member['prenom']) ?>"></div>
            <div class="field full"><label for="email">Adresse e-mail</label><input id="email" name="email" type="email" value="<?= htmlspecialchars($member['email']) ?>"></div>
            <div class="field full"><label for="formation">Formation</label>
                <select id="formation" name="formation" required>
                    <option value="1" <?= $member['id_formation'] == 1 ? 'selected' : '' ?>>Développement web</option>
                    <option value="2" <?= $member['id_formation'] == 2 ? 'selected' : '' ?>>Design graphique</option>
                    <option value="3" <?= $member['id_formation'] == 3 ? 'selected' : '' ?>>Data</option>
                    <option value="4" <?= $member['id_formation'] == 4 ? 'selected' : '' ?>>Cybersécurité</option>
                </select>
            </div>
          </div>
          <div class="form-actions"><button class="btn" type="submit">Modifier mon profil</button><button type="button" class="btn btn-outline" id="deleteBtn">Supprimer mon compte</button></div>
        </form>
        <div class="last-login">✓ Dernière connexion<br><strong><?= htmlspecialchars($lastdate) ?></strong></div>
      </section>
    </div>
  </main>
  <div class="modal" id="deleteModal">
    <div class="modal-content">

        <h2>Supprimer mon compte</h2>
        <p>Voulez-vous vraiment supprimer votre compte ?</p>

        <form action="supprimer.php?id=<?= $user_id ?>" method="post">

            <input type="hidden" name="csrf_token"
                value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">

            <button type="submit" class="btn">Confirmer</button>

            <button type="button" class="btn btn-outline" id="cancelBtn">
                Annuler
            </button>

        </form>
    </div>
  </div>
  <footer class="site-footer">
    <div class="footer-wrap">
      <span class="footer-brand">Espace Membre</span>
      <span>Votre espace de formation, simplement.</span>
      <span>© 2026 · Centre de formation</span>
    </div>
  </footer>

  <script src="../js/main.js"></script>
</body>

</html>
