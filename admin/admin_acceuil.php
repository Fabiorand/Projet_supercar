<?php 
$bdd = new mysqli("localhost", "root", "", "supercar");
$bdd->set_charset("utf8");

// Initialisation
$contenu = [];

// Traitement du formulaire
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($_POST as $champ => $valeur) {
        mysqli_query($bdd, "UPDATE accueil SET valeur = '$valeur' WHERE nom_champ = '$champ'");
    }
}

$resultats = mysqli_query($bdd, "SELECT * FROM accueilsupercar");
while ($ligne = mysqli_fetch_assoc($resultats)) {
    $contenu[$ligne['nom_champ']] = $ligne['valeur']; 
}
?>


<style>
    body {
    background: linear-gradient(135deg, #e6f2ff, #ffffff);
    color: #1a1a1a;
    font-family: 'Poppins', sans-serif;
    margin: 0;
    padding: 0;
}

/* --- Titres --- */
h1 {
    text-align: center;
    background-color: #0d6efd;
    color: #fff;
    padding: 20px;
    font-size: 32px;
    box-shadow: 0 4px 8px rgba(13, 110, 253, 0.3);
    margin-bottom: 30px;
    margin-left: 220px;
    border-radius: 0 0 15px 15px;
}

/* --- Tableaux --- */
table {
    width: 90%;
    margin: auto;
    border-collapse: collapse;
    background-color: #ffffff;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 6px 18px rgba(13, 110, 253, 0.15);
}

th, td {
    padding: 15px 20px;
    text-align: left;
}

th {
    background-color: #0d6efd;
    color: #fff;
    font-size: 16px;
    letter-spacing: 1px;
}

tr:nth-child(even) {
    background-color: #f5f9ff;
}

/* --- Formulaires --- */
input[type="text"],
textarea {
    width: 100%;
    padding: 10px;
    background-color: #f0f6ff;
    color: #1a1a1a;
    border: 1px solid #b6d4fe;
    border-radius: 8px;
    font-size: 14px;
    transition: border 0.3s, box-shadow 0.3s;
}

input[type="text"]:focus,
textarea:focus {
    border-color: #0d6efd;
    outline: none;
    box-shadow: 0 0 8px rgba(13, 110, 253, 0.4);
}

/* --- Images --- */
img {
    max-width: 150px;
    height: auto;
    margin-top: 10px;
    border-radius: 6px;
    border: 1px solid #ddd;
}

/* --- Bouton Submit --- */
button[type="submit"] {
    display: block;
    margin: 30px auto;
    padding: 12px 30px;
    background-color: #0d6efd;
    border: none;
    border-radius: 30px;
    font-size: 16px;
    font-weight: bold;
    color: #fff;
    cursor: pointer;
    transition: all 0.3s ease;
    box-shadow: 0 5px 15px rgba(13,110,253,0.3);
}

button[type="submit"]:hover {
    background-color: #084298;
    transform: translateY(-3px);
}

/* --- Sidebar --- */
.sidebar {
    height: 100vh;
    width: 220px;
    position: fixed;
    top: 0;
    left: 0;
    background: linear-gradient(180deg, #0d6efd, #3a8ef6);
    padding-top: 20px;
    box-shadow: 4px 0 15px rgba(0,0,0,0.1);
    display: flex;
    flex-direction: column;
    z-index: 1000;
    border-radius: 0 20px 20px 0;
}

.sidebar h4 {
    color: #fff;
    text-align: center;
    margin-bottom: 15px;
    font-size: 16px;
    font-weight: 600;
}

.sidebar a {
    padding: 12px 20px;
    text-decoration: none;
    color: #e6f2ff;
    display: block;
    font-size: 15px;
    font-weight: 500;
    transition: all 0.3s ease;
    border-radius: 10px;
    margin: 5px 10px;
}

.sidebar a:hover {
    background-color: #ffffff;
    color: #0d6efd;
    transform: translateX(5px);
}

.sidebar a.active {
    background-color: rgba(255,255,255,0.2);
    color: #fff;
    font-weight: bold;
}

.sidebar .secondary-menu {
    margin-top: 20px;
    border-top: 1px solid rgba(255,255,255,0.3);
    padding-top: 15px;
}

/* --- Topbar --- */
.topbar {
    background-color: #ffffff;
    padding: 20px 40px;
    display: flex;
    align-items: center;
    justify-content: flex-start;
    box-shadow: 0 4px 15px rgba(0,0,0,0.05);
    margin-left: 220px;
}

.logo {
    font-size: 26px;
    font-weight: 700;
    color: #0d6efd;
    text-transform: uppercase;
    letter-spacing: 2px;
}

/* --- Contenu Principal --- */
.main-content {
    margin-left: 220px;
    padding: 20px;
    box-sizing: border-box;
    width: calc(100% - 220px);
}

/* --- Responsive --- */
@media (max-width: 768px) {
    .sidebar {
        width: 100%;
        position: relative;
        height: auto;
        border-radius: 0;
    }

    .topbar,
    .header-section,
    .main-content,
    h1 {
        margin-left: 0;
        width: 100%;
    }
}

</style>

<div class="sidebar">
    <div>
        <h4>Visualisation</h4>
        <a href="Acceuil.php">Tableau de bord</a>
        <a href="Demande_essai.php">Demandes d'essai</a>
        <a href="Utilisateurs.php">Utilisateurs</a>
        <a href="Contact.php">Contact</a>
        <div class="secondary-menu">
            <h4>Modification</h4>
            <a href="admin_acceuil.php">Accueil</a>
            <a href="admin_voitures.php">Voiture</a>
            <a href="admin_essai.php">Demandes essai</a>
            <a href="admin_services.php">Services</a>
            <a href="Admin_contact.php">Contact</a>
        </div>
    </div>
</div>

<h1> Administration - Page d'accueil</h1>

<div class="main-content">
<form method="POST">
    <table>
        <tr>
            <th>Champ</th>
            <th>Valeur</th>
        </tr>
        <tr>
            <td>Image fond </td>
            <td><input type="text" name="Image_accueil" value="<?php echo isset($contenu['image1']) ? $contenu['image1'] : ''; ?>">
             <br><img src="<?php echo isset($contenu['image1']) ? $contenu['image1'] : ''; ?>" alt="image1">
            </td>
        </tr>
        <tr>
            <td>Titre Accueil</td>
            <td><textarea name="titre_accueil"><?php echo isset($contenu['titreh1']) ? $contenu['titreh1'] : ''; ?></textarea></td>
        </tr>
        <tr>
            <td>Bienvenue</td>
            <td>
                <input type="text" name="Bienvenue" value="<?php echo isset($contenu['titreh2']) ? $contenu['titreh2'] : ''; ?>">
            </td>
        </tr>
        <tr>
            <td>Titre1</td>
            <td><input type="text" name="Titre1" value="<?php echo isset($contenu['titreh3']) ? $contenu['titreh3'] : ''; ?>"></td>
        </tr>
        <tr>
            <td>Description</td>
            <td><input type="text" name="Titre1" value="<?php echo isset($contenu['description']) ? $contenu['description'] : ''; ?>"></td>
           
        </tr>
        <tr>
           <td>Caroussel 1</td>
            <td><input type="text" name="Image_caroussel1" value="<?php echo isset($contenu['caroussel1']) ? $contenu['caroussel1'] : ''; ?>">
             <br><img src="<?php echo isset($contenu['caroussel1']) ? $contenu['caroussel1'] : ''; ?>" alt="caroussel1">
            </td>
        </tr>
        <tr>
             <td>Caroussel 2</td>
            <td><input type="text" name="Image_caroussel2" value="<?php echo isset($contenu['caroussel2']) ? $contenu['caroussel2'] : ''; ?>">
             <br><img src="<?php echo isset($contenu['caroussel2']) ? $contenu['caroussel2'] : ''; ?>" alt="caroussel2">
            </td>
           
        </tr>
        <tr>
             <td>Caroussel 3</td>
            <td><input type="text" name="Image_caroussel3" value="<?php echo isset($contenu['caroussel3']) ? $contenu['caroussel3'] : ''; ?>">
             <br><img src="<?php echo isset($contenu['caroussel3']) ? $contenu['caroussel3'] : ''; ?>" alt="caroussel3">
            </td>
           
        </tr>
    
    </table>
    <button type="submit">Enregistrer les modifications</button>
</form>
</div>
