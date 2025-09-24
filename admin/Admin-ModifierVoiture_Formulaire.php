<?php
include("../../requetedb/bdconnect.php");

// Vérifier si l'id est passé en GET
if (!isset($_GET['id'])) {
    die("❌ ID de la voiture manquant !");
}

$id = $_GET['id'];

// Récupérer les infos de la voiture
$stmt = $bdd->prepare("SELECT * FROM voiture WHERE id_voiture = ?");
$stmt->execute([$id]);
$voiture = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$voiture) {
    die("❌ Voiture introuvable !");
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier Voiture</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-dark text-light">

<div class="container mt-5">
    <h1>Modifier la voiture : <?= $voiture['marque'] . " " . $voiture['modele'] ?></h1>

    <form action="Admin-ModifierVoiture.php" method="POST" enctype="multipart/form-data">
        <!-- Champ caché pour l'ID -->
        <input type="hidden" name="id_voiture" value="<?= $voiture['id_voiture'] ?>">

        <input type="text" class="form-control mb-2" name="marque" value="<?= $voiture['marque'] ?>" required>
        <input type="text" class="form-control mb-2" name="modele" value="<?= $voiture['modele'] ?>" required>
        <input type="number" class="form-control mb-2" name="prix" value="<?= $voiture['prix'] ?>" required>
        <input type="text" class="form-control mb-2" name="motorisation" value="<?= $voiture['motorisation'] ?>" required>
        <input type="number" class="form-control mb-2" name="puissance" value="<?= $voiture['puissance'] ?>" required>
        <input type="text" class="form-control mb-2" name="transmission" value="<?= $voiture['transmission'] ?>" required>

        <p>Image actuelle :</p>
        <img src="<?= $voiture['image_illustration'] ?>" alt="Image actuelle" width="200"><br>
        <label>Changer l’image de couverture :</label>
        <input type="file" class="form-control mb-2" name="image_illustration" accept="image/*">

        <label>Illustration 1 (actuelle) :</label><br>
        <img src="<?= $voiture['img_illustr1'] ?>" alt="Image 1" width="150"><br>
        <input type="file" class="form-control mb-2" name="img_illustr1" accept="image/*">

        <label>Illustration 2 (actuelle) :</label><br>
        <img src="<?= $voiture['img_illustr2'] ?>" alt="Image 2" width="150"><br>
        <input type="file" class="form-control mb-2" name="img_illustr2" accept="image/*">

        <label>Illustration 3 (actuelle) :</label><br>
        <img src="<?= $voiture['img_illustr3'] ?>" alt="Image 3" width="150"><br>
        <input type="file" class="form-control mb-2" name="img_illustr3" accept="image/*">

        <button type="submit" class="btn btn-success mt-3">💾 Sauvegarder</button>
        <a href="admin_voitures.php" class="btn btn-secondary mt-3">⬅ Retour</a>
    </form>
</div>

</body>
</html>
