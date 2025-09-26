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
        background-color: #0a192f; /* bleu foncé */
        color: #e2e8f0; /* gris clair lisible */
        margin: 0;
        padding: 0;
    }

    /* --- Sidebar --- */
    .sidebar {
        height: 100vh;
        width: 220px;
        position: fixed;
        top: 0;
        left: 0;
        background-color: #112240; /* bleu marine */
        padding-top: 20px;
        box-shadow: 4px 0 12px rgba(0,0,0,0.4);
    }

    .sidebar h4 {
        color: #60a5fa; /* bleu clair */
        text-align: center;
        margin-bottom: 15px;
        font-size: 15px;
        letter-spacing: 1px;
    }

    .sidebar a {
        padding: 12px 20px;
        text-decoration: none;
        color: #cbd5e1;
        display: block;
        font-size: 14px;
        transition: all 0.3s ease;
        border-radius: 6px;
        margin: 4px 10px;
    }

    .sidebar a:hover {
        background-color: #0d6efd;
        color: #fff;
        transform: translateX(5px);
    }

    /* --- Main content --- */
    .main-content {
        margin-left: 240px;
        padding: 20px;
    }

    /* --- Titre principal --- */
    h1 {
        text-align: center;
        background-color: #112240;
        color: #3b82f6; /* bleu vif */
        padding: 20px;
        font-size: 28px;
        margin-bottom: 30px;
        border-radius: 8px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.3);
    }

    /* --- Table --- */
    table {
        width: 100%;
        border-collapse: collapse;
        background-color: #1e293b; /* gris bleu foncé */
        border-radius: 8px;
        box-shadow: 0 0 12px rgba(13,110,253,0.25);
        overflow: hidden;
    }

    th, td {
        padding: 12px 15px;
        text-align: left;
    }

    th {
        background-color: #0d6efd;
        color: #fff;
        font-size: 14px;
        text-transform: uppercase;
    }

    tr:nth-child(even) {
        background-color: #0f172a; /* alternance foncée */
    }

    /* --- Inputs & Textarea --- */
    input[type="text"], textarea {
        width: 100%;
        padding: 10px;
        background-color: #0f172a;
        color: #e2e8f0;
        border: 1px solid #334155;
        border-radius: 6px;
        font-size: 14px;
        transition: border 0.3s, box-shadow 0.3s;
    }

    input[type="text"]:focus, textarea:focus {
        border-color: #0d6efd;
        outline: none;
        box-shadow: 0 0 6px rgba(13,110,253,0.5);
    }

    /* --- Images --- */
    img {
        margin-top: 10px;
        max-width: 150px;
        border: 1px solid #334155;
        border-radius: 6px;
    }

    /* --- Bouton Submit --- */
    button[type="submit"] {
        margin: 30px auto;
        display: block;
        background-color: #0d6efd;
        color: #fff;
        font-weight: bold;
        border: none;
        border-radius: 30px;
        padding: 12px 25px;
        cursor: pointer;
        transition: all 0.3s ease;
        box-shadow: 0 6px 15px rgba(13,110,253,0.3);
    }

    button[type="submit"]:hover {
        background-color: #084298;
        transform: translateY(-3px);
        box-shadow: 0 8px 20px rgba(13,110,253,0.4);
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
