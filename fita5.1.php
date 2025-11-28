

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Fita 5.1 - Cerca de ciutats per país JOIN</title>
</head>
<body>
  <form action="" method="get">
    <label for="country">Nom del país:</label>
    <input type="text" name="country" id="country">
    <input type="submit" value="Cercar">
  </form>
      <?php
      //connexió dins block try-catch:
      //  prova d'executar el contingut del try
      //  si falla executa el catch
      // Elaborar un formulari de cerca de ciutats filtrant pel nom del país (amb un input text). 
      // El nom del país pot coincidir parcialment.
      // Mostra el nom de la ciutat i el nom del país. 
      try {
        $hostname = "localhost";
        $dbname = "world";
        $username = "admin";
        $pw = "admin123";
        $pdo = new PDO ("mysql:host=$hostname;dbname=$dbname","$username","$pw");
      } catch (PDOException $e) {
        // obtenim missatge d'error de l'excepció llançada
        echo "Error connectant a la BD: " . $e->getMessage() . "<br>\n";
        exit;
      }
     
      try {
        //preparem i executem la consulta
        if (isset($_GET['country']) && $_GET['country'] != "") {
          $country = $_GET['country'];
          $query = $pdo->prepare("Select city.Name as cityName, country.Name as countryName
                                  From city 
                                  Join country On city.CountryCode = country.Code 
                                  Where country.Name LIKE ?");
          $resultado_country = "%$country%";
          $query->execute([$resultado_country]);
        }
      } catch (PDOException $e) {
        // alternativa: obtenim missatge d'error de $query
        $err = $query->errorInfo();
        if ($err[0]!='00000') {
          echo "\nPDO::errorInfo():\n";
          die("Error accedint a dades: " . $err[2]);
        }  
      }
     
      //anem agafant les fileres una a una
      $row = $query->fetch();
      while ( $row ) {
        echo $row['countryName']." - " . $row['cityName']. "<br/>";
    	  $row = $query->fetch();
          
      }
     
      //versió alternativa amb foreach
      /*foreach ($query as $row) {
        echo $row['i']." - " . $row['a']. "<br/>";
      }*/
     
      //eliminem els objectes per alliberar memòria 
      unset($pdo); 
      unset($query) 
    ?>
  

  

  
</body>
</html>