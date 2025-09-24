<?php
$bdd = new mysqli("localhost", "root", "", "supercar");
$bdd->set_charset("utf8");

// Enregistrement des modifications
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($_POST as $champ => $valeur) {
        $bdd->query("UPDATE essai SET valeur = '$valeur' WHERE nom_champ = '$champ'");
    }
}

// Chargement des données
$contenu = [];
$result = $bdd->query("SELECT * FROM promotionsup");
while ($row = $result->fetch_assoc()) {
    $contenu[$row['nom_champ']] = $row['valeur'];
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Admin – Demande d'essai</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet">
  <style>
    body {
        font-family: 'Poppins', sans-serif;
        background-color: #121212;
        color: #fff;
        margin: 0;
        padding: 0;
    }

    .sidebar {
        height: 100vh;
        width: 220px;
        position: fixed;
        top: 0;
        left: 0;
        background-color: #2a2a2a;
        padding-top: 20px;
        box-shadow: 2px 0 5px rgba(252, 191, 73, 0.3);
    }

    .sidebar h4 {
        color: #fcbf49;
        text-align: center;
        margin-bottom: 15px;
    }

    .sidebar a {
        padding: 12px 20px;
        text-decoration: none;
        color: #eaeaea;
        display: block;
    }

    .sidebar a:hover {
        background-color: #fcbf49;
        color: #000;
    }

    .main-content {
        margin-left: 240px;
        padding: 20px;
    }

    h1 {
        text-align: center;
        background-color: #000;
        color: #ffcc00;
        padding: 20px;
        font-size: 28px;
        margin-bottom: 30px;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        background-color: #1e1e1e;
        border-radius: 8px;
        box-shadow: 0 0 10px rgba(255, 204, 0, 0.2);
    }

    th, td {
        padding: 12px 15px;
        text-align: left;
    }

    th {
        background-color: #ffcc00;
        color: #000;
    }

    input[type="text"], textarea {
        width: 100%;
        padding: 8px;
        background-color: #2a2a2a;
        color: #fff;
        border: 1px solid #444;
        border-radius: 5px;
    }

    img {
        margin-top: 10px;
        max-width: 150px;
        border: 1px solid #333;
        border-radius: 5px;
    }

    button[type="submit"] {
        margin: 30px auto;
        display: block;
        background-color: #ffcc00;
        color: #000;
        font-weight: bold;
        border: none;
        border-radius: 25px;
        padding: 12px 25px;
        cursor: pointer;
    }
  </style>
</head>
<body>

<div class="sidebar">
  <h4>Visualisation</h4>
  <a href="Acceuil.php">Tableau de bord</a>
  <a href="Demande_essai.php">Demandes d'essai</a>
  <a href="Utilisateurs.php">Utilisateurs</a>
  <a href="Contact.php">Contact</a>
  <div class="secondary-menu" style="margin-top: 20px; border-top: 1px solid #444; padding-top: 15px;">
    <h4>Modification</h4>
    <a href="admin_acceuil.php">Accueil</a>
            <a href="admin_voitures.php">Voiture</a>
            <a href="admin_essai.php">Demandes essai</a>
            <a href="admin_services.php">Services</a>
            <a href="Admin_contact.php">Contact</a>
  </div>
</div>

<div class="main-content">
  <h1> Administration – Page Demande d'essai</h1>
  <form method="POST">
    <table>
      <tr><th>Champ</th><th>Valeur</th></tr>
      <td>Image promotion</td>
            <td><input type="text" name="Image_promotion" value="<?php echo isset($contenu['imgpromo']) ? $contenu['imgpromo'] : ''; ?>">
             <br><img src="<?php echo isset($contenu['imgpromo']) ? $contenu['imgpromo'] : ''; ?>" alt="imgpromo">
            </td>
      <tr><td>Promo titre1</td><td><input type="text" name="promotitre1" value="<?= $contenu['promotitre1'] ?? '' ?>"></td></tr>
      <tr><td>Promo titre2 </td><td><input type="text" name="promotitre2" value="<?= $contenu['promotitre2'] ?? '' ?>"></td></tr>
        <button type="submit"> Enregistrer les modifications</button>
    
  </form>
</div>

</body>
</html>
