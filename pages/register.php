<!doctype html>
<html lang="fr">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Créer un compte | Espace Membre</title>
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
        <span class="eyebrow">Rejoignez-nous</span>
        <h1>Créez votre espace membre</h1>
        <p>
          Inscrivez-vous pour accéder à votre espace personnel et suivre votre
          formation.
        </p>
      </div>
      <div class="layout">
        <aside class="info-panel">
          <div>
            <span
              class="eyebrow"
              style="background: rgba(255, 255, 255, 0.16); color: white"
              >Bienvenue</span
            >
            <h2>Apprenez. Progressez. Réussissez.</h2>
            <p>
              Retrouvez vos informations et votre parcours de formation dans un
              seul espace.
            </p>
            <ul class="info-list">
              <li><span class="check">✓</span> Un espace personnel sécurisé</li>
              <li><span class="check">✓</span> Le suivi de votre formation</li>
              <li>
                <span class="check">✓</span> Vos informations accessibles à tout
                moment
              </li>
            </ul>
          </div>
          <div class="panel-note">Votre parcours commence ici.</div>
        </aside>
        <section class="form-card">
          <h2>Créer un compte</h2>
          <p class="form-subtitle">Remplissez les informations ci-dessous.</p>
          <form action="#" method="post">
            <div class="form-grid">
              <div class="field">
                <label for="nom">Nom</label
                ><input
                  id="nom"
                  name="nom"
                  type="text"
                  placeholder="Ex. Martin"
                  required
                />
              </div>
              <div class="field">
                <label for="prenom">Prénom</label
                ><input
                  id="prenom"
                  name="prenom"
                  type="text"
                  placeholder="Ex. Léa"
                  required
                />
              </div>
              <div class="field full">
                <label for="email">Adresse e-mail</label
                ><input
                  id="email"
                  name="email"
                  type="email"
                  placeholder="exemple@email.com"
                  required
                />
              </div>
              <div class="field full">
                <label for="password">Mot de passe</label
                ><input
                  id="password"
                  name="password"
                  type="password"
                  placeholder="8 caractères minimum"
                  minlength="8"
                  required
                />
              </div>
              <div class="field full">
                <label for="formation">Formation suivie</label
                ><select id="formation" name="formation" required>
                  <option value="">Choisir une formation</option>
                  <option>Développement web</option>
                  <option>Design graphique</option>
                  <option>Data</option>
                  <option>Cybersécurité</option>
                </select>
              </div>
            </div>
            <div class="form-actions">
              <button class="btn" type="submit">S'inscrire</button>
              <p class="form-foot">
                Vous avez déjà un compte ? <a href="login.php">Se connecter</a>
              </p>
            </div>
          </form>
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
