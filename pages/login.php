<?php 
    session_start();
    require_once "../backend/config.php";
  
   $message="";
    if($_SERVER["REQUEST_METHOD"]==="POST"){

        $message="";
        $email=trim($_POST["email"] ?? "");
        $password=trim($_POST["password"] ?? "");
      
          

           if(empty($email) || empty($password))

            {
               $message='Remplir les champs ';
            }
          else if (!filter_var($email,FILTER_VALIDATE_EMAIL))
            {
               $message=' email pas valide  ';
            }
          else
            {
              try
             {
               $sql= "select * from Members where email=? ";
              $stmt=$connection ->prepare($sql);
              $stmt -> execute([$email]);
              $users= $stmt->fetch(PDO::FETCH_ASSOC);
             
                if($users === false)
                 {
                   $message='Utilisateur pas trouver';
                  
                 }  
                 else if(password_verify($password,$users["password"]))                  
                  {
                   
                     $message="mot de passe Incorrect ";
                  }
                  else
                  {
                      
                        $_SESSION["user_id"]= $users["id"];
                        date_default_timezone_set("Africa/Casablanca");
                        $_SESSION["lastdate"]=date("Y-m-d H:i:s");
                       
                        header("Location:profil.php");
                        exit;
                  }
          
            }

      
      catch(PDOException $e)
      {
           echo "<script> console.log(".$e->getMessage()."); </script>";

      }
 
    }
    }
?>




<!doctype html>
<html lang="fr">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Connexion | Espace Membre</title>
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
        <span class="eyebrow">Ravi de vous revoir</span>
        <h1>Connectez-vous à votre espace</h1>
        <p>
          Accédez à votre profil et retrouvez les informations de votre
          formation.
        </p>
      </div>
      <div class="layout login-layout">
        <aside class="info-panel">
          <div>
            <span
              class="eyebrow"
              style="background: rgba(255, 255, 255, 0.16); color: white"
              >Espace personnel</span
            >
            <h2>Votre formation vous attend.</h2>
            <p>
              Connectez-vous avec votre adresse e-mail et votre mot de passe
              pour continuer.
            </p>
            <ul class="info-list">
              <li><span class="check">✓</span> Retrouvez vos informations</li>
              <li><span class="check">✓</span> Consultez votre formation</li>
              <li><span class="check">✓</span> Gérez votre profil</li>
            </ul>
          </div>
          <div class="panel-note">Un compte · Un espace · Votre parcours.</div>
        </aside>
        <section class="form-card">
          <h2>Se connecter</h2>
          <p class="form-subtitle">Entrez vos identifiants pour continuer.</p>
          <form action="#" method="post">
            <div class="form-grid">
              <div class="field full">
                <label for="email">Adresse e-mail</label
                ><input
                  id="email"
                  name="email"
                  type="text"
                  placeholder="exemple@email.com"
                 value="<?=htmlspecialchars($_POST["email"] ?? '') ?>"
                />
              </div>
              <div class="field full">
                <label for="password">Mot de passe</label
                ><input
                  id="password"
                  name="password"
                  type="password"
                  placeholder="Votre mot de passe"
                  
                />
                <?php if(!empty($message)) : ?>
                <div class="Error"><?= $message ?></div>
                <?php endif; ?>
              </div>
            </div>
            <div class="form-actions">
              <button class="btn" type="submit">Se connecter</button>

              <p class="form-foot">
                Pas encore de compte ?
                <a href="register.php">Créer un compte</a>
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
