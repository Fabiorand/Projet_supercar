<?php
$bdd = new mysqli("localhost", "root", "", "supercar");
$bdd->set_charset("utf8");
 
$contenu = [];
$resultats = mysqli_query($bdd, "SELECT * FROM accueilvoituresup");
while ($ligne = mysqli_fetch_assoc($resultats)) {
    $contenu[$ligne['nom_champ']] = $ligne['valeur'];
}
?>
<?php
include("../barre/barre.php");
?>

  <!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>C Voitures</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        /* body {
            background-color: #2B2C2E;
            color: white;
        } */
        .carousel-container {
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100vh;
        }
        .text-section {
            flex: 1;
            padding: 30px;
        }
        .carousel-section {
            flex: 2;
        }
        .carousel-inner img {
            border-radius: 10px;
        }

    </style>
</head>
<body>
  <div class="container-fluid vh-100 d-flex align-items-center justify-content-center">
    <div class="row w-100 h-100 bg-dark-section align-items-center">
        
        <div class="col-md-4 text-section">
            <h2><?php echo $contenu['titreh1'] ?? ''; ?></h2>
    
            <p><strong><?php echo $contenu['description'] ?? ''; ?></strong></p>
            <button class="btn btn-dark">Contactez-nous</button>
        </div>

        
        <div class="col-md-8">
            <div id="carouselVoitures" class="carousel slide w-100 h-100" data-bs-ride="carousel">
                <div class="carousel-inner">
                    <div class="carousel-item active">
                        <div class="row">
                            <div class="col-md-4"><a href="mercedes.php"><img src="<?php echo isset($contenu['mercaroussel']) ? $contenu['mercaroussel'] : ''; ?>"  class="d-block w-100 h-100 object-fit-cover" alt="Voiture de luxe"></a></div>
                            <div class="col-md-4"><a href="audi.php"><img src="<?php echo isset($contenu['audicaroussel']) ? $contenu['audicaroussel'] : ''; ?>"  class="d-block w-100 h-100 object-fit-cover" alt="Voiture de luxe"></a></div>
                            <div class="col-md-4"><a href="Volkswagen.php"><img src="<?php echo isset($contenu['volscaroussel']) ? $contenu['volscaroussel'] : ''; ?>"  class="d-block w-100 h-100 object-fit-cover" alt="Voiture de luxe"></a></div>
                        </div>
                    </div>
                    <div class="carousel-item">
                        <div class="row">
                            <div class="col-md-4"><a href="Land Rover.php"><img src="<?php echo isset($contenu['randcaroussel']) ? $contenu['randcaroussel'] : ''; ?>"  class="d-block w-100 h-100 object-fit-cover" alt="Voiture de luxe"></a></div>
                            <div class="col-md-4"><a href="Land Rover.php"><img src="<?php echo isset($contenu['renaultcaroussel']) ? $contenu['renaultcaroussel'] : ''; ?>"  class="d-block w-100 h-100 object-fit-cover" alt="Voiture de luxe"></a></div>
                            <div class="col-md-4"><img src="<?php echo isset($contenu['bmcaroussel']) ? $contenu['bmcaroussel'] : ''; ?>"  class="d-block w-100 h-100 object-fit-cover" alt="Voiture de luxe"></div>
                        </div>
                    </div>
                </div>
                <button class="carousel-control-prev" type="button" data-bs-target="#carouselVoitures" data-bs-slide="prev">
                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#carouselVoitures" data-bs-slide="next">
                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                </button>
            </div>
        </div>
    </div>
</div>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>



</html>