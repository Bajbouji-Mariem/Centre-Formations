
<?php
    $host = "127.0.0.1";
    $port = "3306";
    $dbname= "espace_membre";
    $username="root";
    $password="123";
   try
   {
  

     $connection = new PDO(
        "mysql:host=$host;port=$port;dbname=$dbname;charset=utf8mb4",
        $username,
        $password
    );

    $connection->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "Connexion réussie !";

   }
   catch(PDOException $e)
   {
       echo "Connection failed: " . $e->getMessage();
   }

?>