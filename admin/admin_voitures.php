<?php
session_start();
include("../requetedb/bdconnect.php");

// --- Récupération des voitures
$requete = $bdd->query("SELECT * FROM voiture");
$voitures = $requete->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Admin - Voitures</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
    body {
        background: #0a192f; /* bleu très foncé */
        color: #e2e8f0; /* gris clair lisible */
        font-family: 'Poppins', sans-serif;
        margin: 0;
        padding: 0;
    }

    h1 {
        margin-left: 240px;
        padding: 20px 0;
        color: #3b82f6; /* bleu vif */
        text-align: center;
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    .main-content {
        margin-left: 240px;
        padding: 20px;
    }

    /* --- Grille voitures --- */
    .voiture-container {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 20px;
        animation: fadeIn 0.6s ease-in-out;
    }

    .voiture-card {
        background-color: #1e293b; /* bleu gris foncé */
        border-radius: 12px;
        padding: 15px;
        text-align: center;
        box-shadow: 0 6px 15px rgba(0,0,0,0.4);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .voiture-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 10px 25px rgba(59,130,246,0.4); /* glow bleu */
    }

    .voiture-card img {
        width: 100%;
        height: 180px;
        object-fit: cover;
        border-radius: 10px;
        margin-bottom: 12px;
    }

    .voiture-title {
        font-weight: bold;
        font-size: 18px;
        color: #fff;
    }

    .voiture-price {
        color: #3b82f6; /* bleu vif pour le prix */
        font-size: 16px;
        margin: 5px 0;
    }

    .voiture-buttons {
        margin-top: 12px;
        display: flex;
        justify-content: center;
        gap: 10px;
    }

    .voiture-buttons button {
        background-color: #0d6efd;
        color: #fff;
        border: none;
        border-radius: 25px;
        padding: 8px 16px;
        cursor: pointer;
        font-size: 14px;
        transition: all 0.3s ease;
    }

    .voiture-buttons button:hover {
        background-color: #084298;
        box-shadow: 0 4px 10px rgba(13,110,253,0.4);
        transform: scale(1.05);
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
        color: #60a5fa;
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
        transition: background-color 0.3s, color 0.3s, transform 0.3s;
        border-radius: 6px;
        margin: 4px 10px;
    }

    .sidebar a:hover {
        background-color: #0d6efd;
        color: #fff;
        transform: translateX(5px);
    }

    /* --- Animation --- */
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }
</style>

</head>
<body>
    <div class="sidebar">
    <h4>Visualisation</h4>
    <a href="Acceuil.php">Tableau de bord</a>
    <a href="Demande_essai.php">Demandes d'essai</a>
    <a href="Utilisateurs.php">Utilisateurs</a>
    <a href="Contact.php">Messages</a>
    <div class="secondary-menu">
        <h4> Modification</h4>
        <a href="admin_acceuil.php">Accueil</a>
        <a href="admin_voitures.php">Voitures</a>
        <a href="admin_essai.php">Demandes essai</a>
        <a href="admin_services.php">Services</a>
        <a href="admin_contact.php" class="active">Contact</a>
    </div>
</div>

<h1>Administration - Voitures</h1>

<div class="main-content">
    <div class="voiture-container">
        <?php foreach ($voitures as $voiture): ?>
            <div class="voiture-card">
                <img src="<?= $voiture['image_illustration'] ?>" alt="<?= $voiture['modele'] ?>">
                <div class="voiture-title"><?= $voiture['marque'] . ' ' . $voiture['modele']; ?></div>
                <div class="voiture-price">À partir de <?= $voiture['prix'] ?> RS</div>
                <div class="voiture-buttons">
                    <a href="Admin-ModifierVoiture_Formulaire.php?id=<?= $voiture['id_voiture'] ?>" class="btn btn-warning btn-sm"> Modifier</a>
                    <a href="Admin-SupprimerVoiture.php?id=<?= $voiture['id_voiture'] ?>" 
                       class="btn btn-danger btn-sm"
                       onclick="return confirm('Voulez-vous vraiment supprimer cette voiture ?');"> Supprimer</a>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <hr class="mt-5 mb-3" style="border-color: #ffcc00;">

    <h2>➕ Ajouter une voiture</h2>
    <form action="Admin-AjouterVoiture.php" method="POST" enctype="multipart/form-data" class="mt-3">
        <input type="text" class="form-control w-50 mb-2" placeholder="Marque" name="marque" required>
        <input type="text" class="form-control w-50 mb-2" placeholder="Modèle" name="modele" required>
        <input type="number" step="100" class="form-control w-50 mb-2" placeholder="Prix en RS" name="prix" required>
        <input type="text" class="form-control w-50 mb-2" placeholder="Motorisation" name="motorisation" required>
        <input type="number" step="10" class="form-control w-50 mb-2" placeholder="Puissance en CV" name="puissance" required>
        <input type="text" class="form-control w-50 mb-2" placeholder="Transmission" name="transmission" required>
        
        <label>Image de couverture:</label>
        <input type="file" class="form-control w-50 mb-2" name="image_illustration" accept="image/*" required>
        
        <label>Illustration 1:</label>
        <input type="file" class="form-control w-50 mb-2" name="img_illustr1" accept="image/*" required>
        
        <label>Illustration 2:</label>
        <input type="file" class="form-control w-50 mb-2" name="img_illustr2" accept="image/*" required>
        
        <label>Illustration 3:</label>
        <input type="file" class="form-control w-50 mb-2" name="img_illustr3" accept="image/*" required>

        <button type="submit" class="btn btn-success mt-3">✅ Ajouter</button>
    </form>
</div>

</body>
</html>
