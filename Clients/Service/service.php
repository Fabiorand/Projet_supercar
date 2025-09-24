<?php
$bdd = new mysqli("localhost", "root", "", "supercar");
$bdd->set_charset("utf8");

$contenu = [];
$resultats = mysqli_query($bdd, "SELECT * FROM service");


while ($ligne = mysqli_fetch_assoc($resultats)) {
    $contenu[$ligne['nom_champ'] . $ligne['service_id']] = $ligne['valeur'];
}
?>
<?php 
include ('../barre/barre.php');
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="Services.css">
    <title>Nos Services - Supercar</title>
</head>
<body>
    <center><div class="service">Découvrez nos services</div></center>
    <main>
        <div class="container">
            <!-- Service 1 -->
            <div class="carre">
                <div class="container3">
                    <img src="<?php echo $contenu['logo1'] ?? ''; ?>" alt="Service 1">
                </div>
                <p class="type"><?php echo $contenu['titre1'] ?? ''; ?></p>
                <p class="description"><?php echo $contenu['description1'] ?? ''; ?></p>
                <div class="container3">
                    <img src="../../assets/images/barre-logo.PNG" alt="Séparateur">
                </div>
            </div>

            <!-- Service 2 -->
            <div class="carre">
                <div class="container3">
                    <img src="<?php echo $contenu['logo2'] ?? ''; ?>" alt="Service 2">
                </div>
                <p class="type"><?php echo $contenu['titre2'] ?? ''; ?></p>
                <p class="description"><?php echo $contenu['description2'] ?? ''; ?></p>
                <div class="container3">
                    <img src="../../assets/images/barre-logo.PNG" alt="Séparateur">
                </div>
            </div>

            <!-- Service 3 -->
            <div class="carre">
                <div class="container3">
                    <img src="<?php echo $contenu['logo3'] ?? ''; ?>" alt="Service 3">
                </div>
                <p class="type"><?php echo $contenu['titre3'] ?? ''; ?></p>
                <p class="description"><?php echo $contenu['description3'] ?? ''; ?></p>
                <div class="container3">
                    <img src="../../assets/images/barre-logo.PNG" alt="Séparateur">
                </div>
            </div>
        </div>

        <div class="container">
            <!-- Service 4 -->
            <div class="carre">
                <div class="container3">
                    <img src="<?php echo $contenu['logo4'] ?? ''; ?>" alt="Service 4">
                </div>
                <p class="type"><?php echo $contenu['titre4'] ?? ''; ?></p>
                <p class="description"><?php echo $contenu['description4'] ?? ''; ?></p>
                <div class="container3">
                    <img src="../../assets/images/barre-logo.PNG" alt="Séparateur">
                </div>
            </div>

            <!-- Service 5 -->
            <div class="carre">
                <div class="container3">
                    <img src="<?php echo $contenu['logo5'] ?? ''; ?>" alt="Service 5">
                </div>
                <p class="type"><?php echo $contenu['titre5'] ?? ''; ?></p>
                <p class="description"><?php echo $contenu['description5'] ?? ''; ?></p>
                <div class="container3">
                    <img src="../../assets/images/barre-logo.PNG" alt="Séparateur">
                </div>
            </div>

            <!-- Service 6 -->
            <div class="carre">
                <div class="container3">
                    <img src="<?php echo $contenu['logo6'] ?? ''; ?>" alt="Service 6">
                </div>
                <p class="type"><?php echo $contenu['titre6'] ?? ''; ?></p>
                <p class="description"><?php echo $contenu['description6'] ?? ''; ?></p>
                <div class="container3">
                    <img src="../../assets/images/barre-logo.PNG" alt="Séparateur">
                </div>
            </div>
        </div>
    </main>
</div>
<?php
$bdd = new mysqli("localhost", "root", "", "supercar");
$bdd->set_charset("utf8");
 
$contenu = [];
$resultats = mysqli_query($bdd, "SELECT * FROM promotionsup");
while ($ligne = mysqli_fetch_assoc($resultats)) {
    $contenu[$ligne['nom_champ']] = $ligne['valeur'];
}
?>
<div class="container4">
    <div class="promo-box">
        <div class="promo"><?php echo $contenu['promotitre1'] ?? ''; ?></div>
        <p class="instruction"><?php echo $contenu['promotitre2'] ?? ''; ?></p>
         
        <a img src="<?php echo isset($contenu['imgpromo']) ? $contenu['imgpromo'] : ''; ?>"  class="bouton" alt="Voiture de luxe">S'inscrire</a>
    </div>
</div>



</main>

<?php 
include ('../footage/footage.php');
?>
    
</body>
</html>