<!-- Crea un formulari per filtrar llengües a partir del nom del país,
però que no cal que coincideixi exactament amb el seu nom (pot ser una coincidència parcial).

Mostra llistat de:
    NOM del país (NO el codi!)
    Llengua
    Si és oficial
    Percentatge -->



<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Fita 5.1 - Cerca de ciutats per país JOIN</title>
  <style>
    table,td {
        border: 1px solid black;
        border-spacing: 0px;
        border-collapse: collapse;
        padding: 10px;
        margin: 10px;
        

    }
  </style>
</head>
<body>
  <form action="" method="get">
    <label for="country">Nom del país:</label>
    <input type="text" name="country" id="country">
    <input type="submit" value="Cercar">
  </form>
      <?php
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
          $query = $pdo->prepare("Select country.Name as countryName, countrylanguage.Language as idioma, 
                                  countrylanguage.IsOfficial as esOficial, 
                                  countrylanguage.Percentage as percentatge

                                  From countrylanguage
                                  Join country On countrylanguage.CountryCode = country.Code 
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
      
      echo "<table>";
            echo "<tr><th>Nom país</th><th>Idioma</th><th>És oficial</th><th>Percentatge</th></tr>";
            

                while ($row) {
                    $oficial = ($row['esOficial'] == 'T') ? 'Sí' : 'No';
                    echo "<tr>";
                    echo "<td>{$row['countryName']}</td>";
                    echo "<td>{$row['idioma']}</td>";
                    echo "<td>{$oficial}</td>";
                    echo "<td>{$row['percentatge']}</td>";
                    echo "</tr>";
                    $row = $query->fetch();
                }
            echo "</table>";

            

    //   while ( $row ) {
    //     //aqui cambio el true o false por Sí o No porque leer SI o NO es más amigable la verdad
    //     $oficial = ($row['esOficial'] == 'T') ? 'Sí' : 'No';
    //     echo $row['countryName']." - " . $row['idioma'] . " - " . $oficial . " - " . $row['percentatge'] . "<br/>";
    //     $row = $query->fetch();
          
    //   }
     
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