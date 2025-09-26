<?php 
$bdd = new mysqli("localhost", "root", "", "supercar");
$bdd->set_charset("utf8");

$contenu = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($_POST as $champ => $valeur) {
        mysqli_query($bdd, "UPDATE contact_contenu SET valeur = '$valeur' WHERE nom_champ = '$champ'");
    }
}

$resultats = mysqli_query($bdd, "SELECT * FROM  contecteaccueilsup");
while ($ligne = mysqli_fetch_assoc($resultats)) {
    $contenu[$ligne['nom_champ']] = $ligne['valeur'];
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Admin - Contact</title>
    <style>
    :root {
        --bleu: #0d6efd;
        --bleu-fonce: #0a2342;
        --bleu-clair: #1a3d6d;
        --gris-fonce: #111827;
        --gris-clair: #1f2937;
        --texte: #f1f5f9;
    }

    * {
        box-sizing: border-box;
    }

    body {
        background-color: var(--gris-fonce);
        color: var(--texte);
        font-family: 'Poppins', sans-serif;
        margin: 0;
        padding: 0;
    }

    /* --- TITRE --- */
    h1 {
        margin-left: 220px;
        background: var(--bleu-fonce);
        padding: 20px;
        color: #fff;
        text-align: center;
        text-transform: uppercase;
        letter-spacing: 1px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.4);
    }

    /* --- SIDEBAR --- */
    .sidebar {
        height: 100vh;
        width: 220px;
        position: fixed;
        top: 0;
        left: 0;
        background: var(--bleu-clair);
        padding-top: 20px;
        box-shadow: 4px 0 15px rgba(0,0,0,0.3);
        overflow-y: auto;
    }

    .sidebar h4 {
        color: #cbd5e1;
        text-align: center;
        font-size: 15px;
        margin: 20px 0 10px;
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    .sidebar a {
        display: block;
        padding: 12px 20px;
        color: #e2e8f0;
        text-decoration: none;
        font-size: 14px;
        transition: background-color 0.3s, color 0.3s, transform 0.2s;
        border-left: 4px solid transparent;
        border-radius: 6px;
        margin: 4px 8px;
    }

    .sidebar a:hover {
        background-color: var(--bleu);
        color: #fff;
        transform: translateX(5px);
    }

    .sidebar a.active {
        background-color: var(--bleu);
        color: #fff;
        font-weight: bold;
        border-left: 4px solid #60a5fa;
    }

    /* --- CONTENU PRINCIPAL --- */
    .main-content {
        margin-left: 220px;
        padding: 40px;
        animation: fadeIn 0.6s ease-in-out;
    }

    @keyframes fadeIn {
        from {opacity: 0; transform: translateY(20px);}
        to {opacity: 1; transform: translateY(0);}
    }

    /* --- TABLEAUX --- */
    table {
        width: 100%;
        background: var(--gris-clair);
        border-radius: 10px;
        overflow: hidden;
        border-collapse: separate;
        border-spacing: 0;
        box-shadow: 0 6px 20px rgba(0,0,0,0.4);
    }

    th {
        background: var(--bleu);
        color: #fff;
        padding: 15px;
        font-size: 15px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    td {
        padding: 15px;
        border-bottom: 1px solid #374151;
    }

    tr:nth-child(even) {
        background-color: #1e293b;
    }

    /* --- FORMULAIRES --- */
    input[type="text"], textarea {
        width: 100%;
        background: #0f172a;
        color: #e2e8f0;
        border: 1px solid #334155;
        padding: 10px;
        border-radius: 6px;
        font-size: 14px;
        transition: border 0.3s, box-shadow 0.3s;
    }

    input[type="text"]:focus, textarea:focus {
        border-color: var(--bleu);
        outline: none;
        box-shadow: 0 0 6px rgba(13, 110, 253, 0.5);
    }

    textarea {
        resize: vertical;
        min-height: 80px;
    }

    /* --- BOUTONS --- */
    button {
        display: block;
        margin: 30px auto;
        background: var(--bleu);
        color: #fff;
        font-weight: bold;
        padding: 12px 30px;
        border: none;
        border-radius: 30px;
        cursor: pointer;
        transition: all 0.3s ease;
        box-shadow: 0 6px 15px rgba(13,110,253,0.3);
    }

    button:hover {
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

<h1> Modifier la page de contact</h1>

<div class="main-content">
<form method="POST">
    <table>
        <tr><th>Champ</th><th>Valeur</th></tr>
        <tr>
            <td>Titre Informations de contact</td>
            <td><input type="text" name="titre_infos_contact" value="<?php echo htmlspecialchars($contenu['titre_infos_contact'] ?? ''); ?>"></td>
        </tr>
        <tr>
            <td>Téléphone</td>
            <td><input type="text" name="contact_tel" value="<?php echo htmlspecialchars($contenu['contact_tel'] ?? ''); ?>"></td>
        </tr>
        <tr>
            <td>Email</td>
            <td><input type="text" name="contact_email" value="<?php echo htmlspecialchars($contenu['contact_email'] ?? ''); ?>"></td>
        </tr>
        <tr>
            <td>Adresse</td>
            <td><input type="text" name="contact_adresse" value="<?php echo htmlspecialchars($contenu['contact_adresse'] ?? ''); ?>"></td>
        </tr>
        <tr>
            <td>Titre Formulaire</td>
            <td><input type="text" name="titre_formulaire" value="<?php echo htmlspecialchars($contenu['titre_formulaire'] ?? ''); ?>"></td>
        </tr>
        <tr>
            <td>Texte du bouton</td>
            <td><input type="text" name="texte_bouton" value="<?php echo htmlspecialchars($contenu['texte_bouton'] ?? ''); ?>"></td>
        </tr>
        <tr>
            <td>Google Maps (iframe)</td>
            <td><textarea name="iframe_map"><?php echo htmlspecialchars($contenu['iframe_map'] ?? ''); ?></textarea></td>
        </tr>
    </table>
    <button type="submit">💾 Enregistrer</button>
</form>
</div>
</body>
</html>
