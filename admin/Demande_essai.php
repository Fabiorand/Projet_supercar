<?php
$conn = mysqli_connect("localhost", "root", "", "supercar");
if (!$conn) {
    die("Erreur de connexion à la base de données.");
}
$requete = "SELECT * FROM essais";
$result = mysqli_query($conn, $requete);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin - Demandes d'essai</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background-color: #0a192f; /* bleu très foncé */
      color: #e2e8f0; /* gris clair */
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
      display: flex;
      flex-direction: column;
    }

    .sidebar h4 {
      color: #60a5fa; /* bleu clair */
      text-align: center;
      margin-bottom: 15px;
      font-size: 16px;
      font-weight: 600;
      letter-spacing: 1px;
    }

    .sidebar a {
      padding: 12px 20px;
      text-decoration: none;
      color: #cbd5e1;
      display: block;
      font-size: 15px;
      font-weight: 500;
      border-radius: 6px;
      margin: 4px 10px;
      transition: background-color 0.3s, color 0.3s, transform 0.3s;
    }

    .sidebar a:hover {
      background-color: #0d6efd;
      color: #fff;
      transform: translateX(5px);
    }

    .sidebar .secondary-menu {
      margin-top: 20px;
      border-top: 1px solid #334155;
      padding-top: 15px;
    }

    /* --- Main content --- */
    .main-content {
      margin-left: 220px;
      padding: 30px;
      background-color: #0a192f;
      min-height: 100vh;
      animation: fadeIn 0.6s ease-in-out;
    }

    h2 {
      color: #3b82f6; /* bleu vif */
      margin-bottom: 20px;
      font-size: 22px;
      font-weight: bold;
      text-transform: uppercase;
      letter-spacing: 1px;
    }

    /* --- Table --- */
    .table {
      width: 100%;
      border-collapse: collapse;
      background-color: #1e293b; /* bleu gris foncé */
      border-radius: 8px;
      overflow: hidden;
      box-shadow: 0 0 15px rgba(13,110,253,0.25);
    }

    .table thead {
      background-color: #0d6efd; /* bleu vif */
      color: #fff;
      text-transform: uppercase;
      font-size: 14px;
    }

    .table td, .table th {
      padding: 14px 16px;
      vertical-align: middle;
      border-bottom: 1px solid #334155;
    }

    .table tr:nth-child(even) {
      background-color: #0f172a; /* alternance foncée */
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
    <div>
      <h4>Visualisation</h4>
      <a href="Acceuil.php">Tableau de bord</a>
      <a href="Semande_essai.php">Demandes d'essai</a>
      <a href="Utilisateurs.php">Utilisateurs</a>
      <a href="Contacts.php">Contacts</a>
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

  <div class="main-content">
    <h2>Demandes d'essai</h2>
    <div class="table-responsive">
      <table class="table table-bordered table-dark">
        <thead>
          <tr>
            <th>Nom</th>
            <th>Email</th>
            <th>Modèle</th>
            <th>Date</th>
            <th>Heures</th>
          </tr>
        </thead>
        <tbody>
          <?php while ($row = mysqli_fetch_assoc($result)) { ?>
          <tr>
            <td><?php echo $row['nom']; ?></td>
            <td><?php echo $row['prénom']; ?></td>
            <td><?php echo $row['telephone']; ?></td>
            <td><?php echo $row['adresse_email']; ?></td>
            <td><?php echo $row['marque']; ?></td>
             <td><?php echo $row['modele']; ?></td>
            <td><?php echo $row['date_essai']; ?></td>
            <td><?php echo $row['heure_essai']; ?></td>
            <td><?php echo $row['date_retour']; ?></td>
            <td><?php echo $row['heure_retour']; ?></td>
          </tr>
          <?php } ?>
        </tbody>
      </table>
    </div>
  </div>
</body>
</html>
