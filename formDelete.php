<?php
//slide 125: lancement d'une session
session_start();

 //slide 67: condition if 
 //slide 130: fonction native isset
$erreur = '';
if (isset($_SESSION['erreur'])) {    
    $erreur = $_SESSION['erreur'];

    unset($_SESSION['erreur']);
}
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
        <!--slide 91: envoi et recuperation de donnees avec post-->
       <form action="DeletePerson.php" method="post">
            <!--slide 27: php melange a du html 
            slide 67: condition if -->
            <?php if ($erreur !== '') { ?>
                 //slide 61: type primitif echo
                <p class="error_msg"><?php echo htmlspecialchars($erreur); ?></p>
            <?php } ?> 

            <div id="form_container">
                <div class="form_group">
                    <label class="form_label" for="id">ID:</label>
                    <input class="form_field" type="number" id="id" name="id" min="1" required>
                </div>
            </div>

             <div id="container_btn">
                <!--slide 92: récupération des données avec post-->
                <button type="submit" name="action" value="annuler" class="btn-add" formnovalidate>Annuler</button>
                <button type="submit" name="action" value="supprimer" class="btn-del">Supprimer</button>
            </div>

        </form>
    </div>
    
</body>
</html>