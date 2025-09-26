<?php
 $host="localhost";
 $login="root";
 $password= "";
 $dbname= "supercar";
 
 $connexion = new mysqli($host,$login,$password,$dbname);
 if (!$connexion) {
     echo"erreur"; 
     exit();
 }

 $requete="SELECT* FROM client";
 $resultats=mysqli_query($connexion, $requete);
 // Suppression
if (isset($_POST['supprimer_id'])) {
    $id = intval($_POST['supprimer_id']);
    $stmt = $connexion->prepare("DELETE FROM client WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
}

// Modification
if (isset($_POST['modifier_id'])) {
    $id = intval($_POST['modifier_id']);
    $nom = $_POST['nom'];
    $prenom = $_POST['prenom'];
    $email = $_POST['adresse_email'];
    $mot_de_passe = $_POST['mot_de_passe'];
    $telephone = $_POST['telephone'];

    $stmt = $connexion->prepare("UPDATE client SET nom=?, prenom=?, adresse_email=?, mot_de_passe=?,telephone=? WHERE id=?");
    $stmt->bind_param("sssssi", $nom, $prenom, $email, $mot_de_passe,$telephone, $id);
    $stmt->execute();
}

 
 
 ?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Gestion des Utilisateurs</title>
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
        background-color: #0d6efd; /* bleu vif */
        color: #fff;
        transform: translateX(5px);
    }

    .sidebar .secondary-menu {
        margin-top: 20px;
        border-top: 1px solid #334155;
        padding-top: 15px;
    }

    /* --- Main Content --- */
    .main-content {
        margin-left: 220px;
        padding: 30px;
        background-color: #0a192f;
        min-height: 100vh;
    }

    h2 {
        color: #3b82f6; /* bleu vif */
        margin-bottom: 30px;
        font-size: 24px;
        font-weight: bold;
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    /* --- Table --- */
    .table thead {
        background-color: #0d6efd; /* bleu vif */
        color: #fff;
        text-transform: uppercase;
        font-size: 14px;
    }

    /* --- Boutons --- */
    .btn-primary {
        background-color: #3b82f6; /* bleu */
        border: none;
        font-size: 12px;
        padding: 6px 12px;
        color: #fff;
        border-radius: 6px;
        transition: background-color 0.3s ease;
    }
    .btn-primary:hover {
        background-color: #2563eb; /* bleu plus foncé */
    }

    .btn-danger {
        background-color: #ef4444; /* rouge vif */
        border: none;
        font-size: 12px;
        padding: 6px 12px;
        color: #fff;
        border-radius: 6px;
        transition: background-color 0.3s ease;
    }
    .btn-danger:hover {
        background-color: #dc2626; /* rouge foncé */
    }

    /* --- Mot de passe toggle --- */
    .toggle-password {
        cursor: pointer;
        color: #3b82f6; /* bleu vif */
        margin-left: 6px;
        font-size: 12px;
        transition: color 0.3s ease;
    }
    .toggle-password:hover {
        color: #60a5fa; /* bleu clair */
    }
</style>

</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar">
        <div>
            <h4>Visualisation</h4>
            <a href="Acceuil.php">Tableau de bord</a>
            <a href="Demande_essai.php">Demandes d'essai</a>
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

    <!-- Contenu principal -->
    <div class="main-content">
        <h2>Gestion des Utilisateurs</h2>

        <div class="table-responsive">
            <table class="table table-bordered align-middle table-dark">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nom</th>
                        <th>Prénom</th>
                        <th>Email</th>
                        <th>Nom d'utilisateur</th>
                        <th>Mot de passe</th>
                    </tr>
                </thead>
                <tbody>
                <?php while ($row = mysqli_fetch_assoc($resultats)) { ?>
<tr>
  <form method="post">
    <td>
      <input type="hidden" name="modifier_id" value="<?= $row['id_client'] ?>">
      <?= $row['id'] ?>
    </td>
    <td><input type="text" name="nom" value="<?= $row['nom'] ?>" class="form-control form-control-sm"></td>
    <td><input type="text" name="prenom" value="<?= $row['prenom'] ?>" class="form-control form-control-sm"></td>
    <td><input type="email" name="email" value="<?= $row['email'] ?>" class="form-control form-control-sm"></td>
    <td><input type="text" name="mot_de_passe" value="<?= $row['mot_de_passe'] ?>" class="form-control form-control-sm"></td>
     <td><input type="text" name="telephone" value="<?= $row['telephone'] ?>" class="form-control form-control-sm"></td>
    <td>
  </form>

  <form method="post" style="display:inline;">
    <input type="hidden" name="supprimer_id" value="<?= $row['id'] ?>">
    <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Supprimer cet utilisateur ?')">Supprimer</button>
  </form>
    </td>
</tr>
<?php } ?>

                </tbody>
            </table>
        </div>
    </div>

    <script>
        document.querySelectorAll('.toggle-password').forEach(function (btn) {
            btn.addEventListener('click', function () {
                const span = this.previousElementSibling;
                if (span.textContent === '••••••••') {
                    span.textContent = 'motdepasse123';
                    this.textContent = 'Masquer';
                } else {
                    span.textContent = '••••••••';
                    this.textContent = 'Afficher';
                }
            });
        });
    </script>
</body>
</html>
