<?php
     session_start();
    require_once "../backend/config.php";
    echo  'user id :'.$_SESSION["user_id"]."\n";
    echo $_SESSION["lastdate"];
  
?>



<!doctype html>
<html lang="fr">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Mon profil | Espace Membre</title>
    <link rel="stylesheet" href="../css/style.css" />
  </head>
  <body>
    <header class="site-header">
      <div class="nav-wrap">
        <a class="brand" href="register.php"
          ><span class="brand-mark">E</span> Espace Membre</a
        >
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
      <div class="page-heading">
        <span class="eyebrow">Espace personnel</span>
        <h1>Mon profil</h1>
        <p>Consultez et mettez à jour vos informations personnelles.</p>
      </div>
      <div class="layout profile-layout">
        <aside class="profile-side">
          <div class="avatar">LM</div>
          <h3>Léa Martin</h3>
          <p>lea.martin@example.com</p>
          <nav class="side-links">
            <a class="active" href="profil.php">Informations personnelles</a
            ><a href="login.php">Déconnexion</a
            ><a href="supprimer.php">Supprimer mon compte</a>
          </nav>
          <div class="last-login">
            ✓ Dernière connexion<br /><strong>24/12/2026 à 14:30</strong>
          </div>
        </aside>
        <section class="form-card">
          <h2>Informations personnelles</h2>
          <p class="form-subtitle">
            Modifiez les champs souhaités puis enregistrez.
          </p>
          <form action="#" method="post">
            <div class="form-grid">
              <div class="field">
                <label for="nom">Nom</label
                ><input
                  id="nom"
                  name="nom"
                  type="text"
                  value="Martin"
                  required
                />
              </div>
              <div class="field">
                <label for="prenom">Prénom</label
                ><input
                  id="prenom"
                  name="prenom"
                  type="text"
                  value="Léa"
                  required
                />
              </div>
              <div class="field full">
                <label for="email">Adresse e-mail</label
                ><input
                  id="email"
                  name="email"
                  type="email"
                  value="lea.martin@example.com"
                  required
                />
              </div>
              <div class="field full">
                <label for="formation">Formation</label
                ><select id="formation" name="formation" required>
                  <option selected>Développement web</option>
                  <option>Design graphique</option>
                  <option>Data</option>
                  <option>Cybersécurité</option>
                </select>
              </div>
            </div>
            <div class="form-actions">
              <button class="btn" type="submit">Modifier mon profil</button
              ><a class="btn btn-outline" href="supprimer.php"
                >Supprimer mon compte</a
              >
            </div>
          </form>
          <div class="last-login">Dernière connexion : 24/12/2026 à 14:30</div>
        </section>
      </div>
    </main>
    <footer class="site-footer">
      <div class="footer-wrap">
        <span class="footer-brand">Espace Membre</span>
        <span>Votre espace de formation, simplement.</span>
        <span>© 2026 · Centre de formation</span>
      </div>
    </footer>
  </body>
</html>
