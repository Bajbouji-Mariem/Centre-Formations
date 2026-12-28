<?php

     session_start();


    require_once "../backend/config.php";
    if(!isset($_SESSION["user_id"]) && !isset($_SESSION["lastdate"]))
      {
        header("Location:login.php");
        exit();

      }

      try
      {
        $id_membre =$_SESSION["user_id"];
        $sql= "select * from Members m inner join formations f on m.id_formation=f.id_formation 
              where m.id=?";
        $stmt = $connection->prepare($sql);
        $stmt -> execute([$id_membre]);
        $membre = $stmt ->fetch(PDO::FETCH_ASSOC);


      }
      catch(PDOException $e)
      {
          echo "<script>console.log('Erreur:',".json_encode($e->getMessage()).")</script>";
      }

   
  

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
        <a class="nav-cta" style="background-color: red;" href="logout.php">Déconnexion</a>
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
          <div class="avatar"><?= htmlspecialchars($membre["prenom"][0]).htmlspecialchars($membre["nom"][0]) ?></div>
          <h3><?=htmlspecialchars($membre["prenom"])." ".htmlspecialchars($membre["nom"])?></h3>
          <p><?=htmlspecialchars($membre["email"])  ?></p>
          <nav class="side-links">
            <a class="active" href="profil.php">Informations personnelles</a
            ><a href="login.php">Déconnexion</a
            ><a href="supprimer.php">Supprimer mon compte</a>
          </nav>
          <div class="last-login">
            ✓ Dernière connexion<br /><strong><?= htmlspecialchars(date("y/m/d à H:i",strtotime($_SESSION["lastdate"]))) ?></strong>
          </div>
        </aside>
        <section class="form-card">
          <h2>Informations personnelles</h2>
          <p class="form-subtitle">
            Modifiez les champs souhaités puis enregistrez.
          </p>
          <!-- modification  -->
<?php
   if($_SERVER["REQUEST_METHOD"]==="POST" && $_POST["action"]==="modifier")
    {
      $message="";
      $messageType="";
      $prenom=trim($_POST["prenom"] ?? '');
      $nom=trim($_POST["nom"] ?? '');
      $email=trim($_POST["email"] ?? '');
      $password=trim($_POST["password"] ?? '');
      $formation=trim($_POST["formation"] ?? '');
 
 
       if(empty($prenom) || empty($nom) || empty($email)  || empty($formation))
        {
            $message="Remplir les champs";
            $messageType="Error";
        }
        else if(!filter_var($email,FILTER_VALIDATE_EMAIL))
          {
               $message="email pas valid ";
               $messageType="Error";
          }
        else
          {
               try{
                   $id_membre =$_SESSION["user_id"];
                  $sql= "update  Members set nom=? , prenom=?,email=?,id_formation=? where id=?";
                  $stmt = $connection->prepare($sql);
                  $stmt -> execute([$nom,$prenom,$email,$formation,$id_membre]);
                  $stmt -> closeCursor();
                  $id_membre =$_SESSION["user_id"];
                  $sql= "select * from Members m inner join formations f on m.id_formation=f.id_formation 
                        where m.id=?";
                  $stmt = $connection->prepare($sql);
                  $stmt -> execute([$id_membre]);
                  $membre = $stmt ->fetch(PDO::FETCH_ASSOC);

                  $message="bien modifier";
                  $messageType="success";
                  

                  }
                  catch(PDOException $e)
                  {
                      echo "<script>console.log('Erreur:',".json_encode($e->getMessage()).")</script>";
                  }

          }
     


    }
    
    

 
?>

          <form action="#" method="post">
            <div class="form-grid">
              <div class="field">
                <label for="nom">Nom</label
                ><input
                  id="nom"
                  name="nom"
                  type="text"
                  value="<?= htmlspecialchars($membre["nom"]) ?>"
                  
                />
              </div>
              <div class="field">
                <label for="prenom">Prénom</label
                ><input
                  id="prenom"
                  name="prenom"
                  type="text"
                  value="<?= htmlspecialchars($membre["prenom"]) ?>"
                  
                />
              </div>
              <div class="field full">
                <label for="email">Adresse e-mail</label
                ><input
                  id="email"
                  name="email"
                  type="text"
                  value="<?= htmlspecialchars($membre["email"]) ?>"
                  
                />
                <input type="text" name="action" hidden  value="modifier"/>
              </div>
              <div class="field full">
                <label for="formation">Formation</label
                ><select id="formation" name="formation"  >
                  <?php
                    try
                    {
                      $requette="select * from formations";
                      $stmt=$connection->prepare($requette);
                      $stmt -> execute();
                      $formations = $stmt ->fetchAll(PDO::FETCH_ASSOC);

                    }
                    catch(PDOException $e)
                    {
                        echo "<script>console.log('Erreur:',".json_encode($e->getMessage()).")</script>";
                    }
                    
                  
                  
                  ?>
                  <?php foreach($formations as $formation) :?>
                       <option value="<?= htmlspecialchars($formation["id_formation"]) ?>" <?=$formation["nom_formation"]===$membre["nom_formation"]?'selected':'' ?>><?= htmlspecialchars($formation["nom_formation"]) ?></option>

                   <?php endforeach; ?>

                </select>
            </div>
<<<<<<< HEAD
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
=======


            <?php if(isset($message)) : ?>
            <div class="<?=htmlspecialchars($messageType) ?>"> <?= htmlspecialchars($message) ?></div>
            <?php endif; ?>
            <div class="form-actions">

              <button class="btn" type="submit">Modifier mon profil</button
              ><a class="btn btn-outline" href="supprimer.php"
                >Supprimer mon compte</a
              >
            </div>
          </form>
          <div class="last-login">Dernière connexion :<?= htmlspecialchars(date("y/m/d à H:i",strtotime($_SESSION["lastdate"]))) ?></div>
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
>>>>>>> a916df429b671cfa0be9b0c5228dd8b9d73f3cab

</html>


