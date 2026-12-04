<?php
 //slide 125: lancement d'une session
 session_start();
 //slide 63 et 64: tableau indexés et associatifs
 //slide 67: condition if 
 //slide 130: fonction native isset
 if (!isset($_SESSION['persons'])) {
    //slide 76: variable superglobale
    $_SESSION['persons'] = [
        ['nom' => 'nom1' , 'prenom' =>'prenom1' , 'points'=> 5],
        ['nom' => 'nom2' , 'prenom' =>'prenom2' , 'points'=> 10],
        ['nom' => 'nom3' , 'prenom' =>'prenom3' , 'points'=> 15]
    ];

 }
  $persons = $_SESSION['persons'];

 $totalPoints = 0;
 //slide 69: boucle foreach 
 foreach ($persons as $p){
    $totalPoints = $totalPoints + $p['points'];
 }
 //slide 65: fonction essentielle count 
 $nbrLignes = count($persons);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
     <link rel="stylesheet" href="style.css">
    <title>Document</title>
</head>
<body>
    <div id="table_container">
        <table border="1">
            <tr>
                <th>N°</th>
                <th>Nom</th>
                <th>Prenom</th>
                <th>Points</th>
                <th>Select</th>
            </tr>
         
            //slide 27: php mélangé a du html
            <?php 
            //slide 69: boucle for 
            for ($i = 0; $i < $nbrLignes; $i++) {
            ?>
                <tr class="row">
                    //slide 61: type primitif echo
                    <td class="col_number"><?php echo $i + 1; ?></td>
                    <td class="col_text"><?php echo htmlspecialchars($persons[$i]['nom']); ?></td>
                    <td class="col_text"><?php echo htmlspecialchars($persons[$i]['prenom']); ?></td>
                    <td class="col_number"><?php echo $persons[$i]['points']; ?></td>
                    <td class="col_chkbox"><input type="checkbox" /></td>
                </tr>
                 <?php
            } // fin du for  
            ?>
        </table>
       

       <div id="container_summary">
            <p id="p1"><?php echo $nbrLignes; ?> ligne(s)</p>
            <p id="p2"></p>
            <p id="p3"><?php echo $totalPoints; ?> Total Point(s)</p>
        </div>

       <div id="container_btn">
           //slide 81: envoi et recuperation de données avec get
            <form action="dataJson.php" method="get">
                <button type="submit" class="btn-consol">Console Tableau</button>
            </form>
            <form action="formDelete.php" method="get">
                <button type="submit" class="btn-del">Supprimer</button>
            </form>
            <form action="formAdd.php" method="get">
                <button type="submit" class="btn-add">Ajouter</button>
            </form>
        </div>
    </div>    


</body>
</html>