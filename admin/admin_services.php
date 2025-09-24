<?php  
$bdd = new mysqli("localhost", "root", "", "supercar");
$bdd->set_charset("utf8");

$contenu = [];

// --- Sauvegarde des modifications ---
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($_POST as $champ => $valeur) {
        // Exemple: champ = logo_1 → on sépare
        if (preg_match('/^(logo|titre|description)_(\d+)$/', $champ, $m)) {
            $nom_champ = $m[1];      // logo, titre ou description
            $service_id = $m[2];     // ex : 1, 2, 3...
            $stmt = $bdd->prepare("UPDATE service SET valeur = ? WHERE service_id = ? AND nom_champ = ?");
            $stmt->bind_param("sis", $valeur, $service_id, $nom_champ);
            $stmt->execute();
        }
    }
}

// --- Récupération des données ---
$resultats = mysqli_query($bdd, "SELECT * FROM service ORDER BY service_id, nom_champ");
while ($ligne = mysqli_fetch_assoc($resultats)) {
    $contenu[$ligne['service_id']][$ligne['nom_champ']] = $ligne['valeur'];
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Admin - Services</title>
    <style>
        .main-content {
    margin-left: 240px; /* laisse la place pour le sidebar */
    padding: 20px;
}

h1 {
    margin-left: 240px; /* pour que le titre aussi soit visible */
    padding-top: 20px;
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
        :root {
            --jaune: #ffcc00;
            --noir: #121212;
            --gris-fonce: #1e1e1e;
            --gris-clair: #2a2a2a;
        }
        body { background: var(--noir); color: white; font-family: Arial, sans-serif; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th { background: var(--jaune); color: black; padding: 10px; }
        td { padding: 10px; border-bottom: 1px solid #333; }
        input[type="text"], textarea { width: 100%; background: var(--gris-clair); color: white; border: none; padding: 8px; }
        img { max-width: 100px; margin-top: 5px; border: 1px solid #555; }
        button { margin-top: 20px; padding: 10px 20px; background: var(--jaune); border: none; cursor: pointer; }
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

<h1>Administration - Services</h1>

<div class="main-content">
<form method="POST">
    <table>
        <tr>
            <th>Service</th>
            <th>Logo</th>
            <th>Titre</th>
            <th>Description</th>
        </tr>

        <?php for ($i = 1; $i <= 6; $i++): ?>
        <tr>
            <td>Service <?php echo $i; ?></td>
            <td>
                <input type="text" name="logo_<?php echo $i; ?>" value="<?php echo $contenu[$i]['logo'] ?? ''; ?>">
                <?php if (!empty($contenu[$i]['logo'])): ?>
                    <br><img src="<?php echo $contenu[$i]['logo']; ?>" alt="logo<?php echo $i; ?>">
                <?php endif; ?>
            </td>
            <td>
                <textarea name="titre_<?php echo $i; ?>"><?php echo $contenu[$i]['titre'] ?? ''; ?></textarea>
            </td>
            <td>
                <textarea name="description_<?php echo $i; ?>"><?php echo $contenu[$i]['description'] ?? ''; ?></textarea>
            </td>
        </tr>
        <?php endfor; ?>
    </table>

    <button type="submit">💾 Enregistrer les modifications</button>
</form>
</div>

</body>
</html>
