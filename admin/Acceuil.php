<?php 
$conn = mysqli_connect("localhost", "root", "", "supercar");
if (!$conn) {
    die("Erreur de connexion à la base de données.");
}

$total_users = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM client"));
$total_essais = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM essais"));
$total_messages = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM contacts"));
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Accueil Admin</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background: linear-gradient(135deg, #e6f2ff, #ffffff);
      color: #1a1a1a;
      margin: 0;
      padding: 0;
    }

    /* --- Sidebar --- */
    .sidebar {
      height: 100vh;
      width: 230px;
      position: fixed;
      top: 0;
      left: 0;
      background: linear-gradient(180deg, #0d6efd, #3a8ef6);
      padding-top: 20px;
      box-shadow: 4px 0 15px rgba(0,0,0,0.1);
      display: flex;
      flex-direction: column;
      border-radius: 0 20px 20px 0;
    }
    .sidebar h4 {
      color: #fff;
      text-align: center;
      margin-bottom: 15px;
      font-size: 16px;
      font-weight: 600;
      letter-spacing: 1px;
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
      margin-left: 230px;
    }
    .logo {
      font-size: 26px;
      font-weight: 700;
      color: #0d6efd;
      text-transform: uppercase;
      letter-spacing: 2px;
    }

    /* --- Header --- */
    .header-section {
      text-align: center;
      padding: 60px 20px 40px;
      margin-left: 230px;
    }
    .header-section h1 {
      font-size: 38px;
      color: #0d47a1;
      margin-bottom: 10px;
      font-weight: 700;
    }
    .header-section p {
      font-size: 16px;
      color: #555;
    }

    /* --- Main content --- */
    .main {
      max-width: 1200px;
      margin: 0 auto;
      padding: 0 20px 40px;
      margin-left: 230px;
    }
    .info-panels {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
      gap: 30px;
    }
    .panel {
      background: #ffffff;
      padding: 30px;
      border-radius: 20px;
      box-shadow: 0 8px 20px rgba(0,0,0,0.08);
      transition: all 0.3s ease;
      text-align: center;
    }
    .panel:hover {
      transform: translateY(-8px);
      box-shadow: 0 12px 25px rgba(13,110,253,0.2);
    }
    .panel h3 {
      color: #0d6efd;
      margin-bottom: 15px;
      font-size: 20px;
      font-weight: 600;
    }
    .panel p {
      font-size: 40px;
      font-weight: bold;
      margin: 0;
      color: #0d47a1;
    }

    /* --- Shortcuts --- */
    .shortcuts {
      margin-top: 40px;
      text-align: center;
    }
    .shortcuts a {
      display: inline-block;
      margin: 10px;
      padding: 12px 24px;
      background-color: #0d6efd;
      color: #ffffff;
      text-decoration: none;
      border-radius: 30px;
      font-weight: 500;
      transition: 0.3s;
      box-shadow: 0 5px 15px rgba(13,110,253,0.3);
    }
    .shortcuts a:hover {
      background-color: #084298;
      box-shadow: 0 8px 20px rgba(0,0,0,0.2);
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
      .main {
        margin-left: 0;
        width: 100%;
      }
    }
  </style>
</head>
<body>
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

  <div class="topbar">
    <div class="logo">SUPERCAR</div>
  </div>

  <div class="header-section">
    <h1>Accueil Administration</h1>
    <p>Gérez votre page ici</p>
  </div>

  <div class="main">
    <div class="info-panels">
      <div class="panel">
        <h3>Utilisateurs inscrits</h3>
        <p><?php echo $total_users; ?></p>
      </div>
      <div class="panel">
        <h3>Demandes d'essai</h3>
        <p><?php echo $total_essais; ?></p>
      </div>
      <div class="panel">
        <h3>Messages reçus</h3>
        <p><?php echo $total_messages; ?></p>
      </div>
    </div>
  </div>
</body>
</html>
