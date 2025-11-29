 <!-- <?php
    include("connexion.php");
?>  -->
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin</title>

    <!-- Bootstrap CSS -->
     <link rel="stylesheet" href="css/bootstrap.min.css"> 
    <script src="js/bootstrap.bundle.min.js"></script>

    <!-- Ton CSS personnalisé -->
    <link rel="stylesheet" href="style.css">
</head>

<body>
<header class="dashboard-header d-flex justify-content-between align-items-center px-4">
    <!-- Logo à gauche -->
    <div class="d-flex align-items-center">
        <img src="images/rev'elle west-40.png" alt="Logo" class="logo-header me-3">
        
    </div>

    <!-- Pseudo + notifications à droite -->
    <div class="d-flex align-items-center">
        <i class="bi bi-bell fs-4 me-3 position-relative">
            <span class="notification-badge">3</span>
        </i>
        <div class="d-flex align-items-center">
            <i class="bi bi-person-circle fs-4 me-2"></i>
            <div>
                <div class="admin-name"></div><!-- <?php echo $admin['prenom']; ?> -->
                <div class="admin-role"></div><!-- <?php echo $admin['nom']; ?> -->
            </div>
        </div>
    </div>
</header>


<div class="d-flex">

    <!-- SIDEBAR -->
    <div class="sidebar p-3">
    <h3 class="text-white mb-4">
    Admin Panel
    </h3>

        <ul class="nav flex-column">
            <li class="nav-item"><a class="nav-link active" href="#">Dashboard</a></li> 
            <li class="nav-item"><a class="nav-link " href="#">Statistiques</a></li>
            <li class="nav-item"><a class="nav-link" href="#">Membres</a></li>
            <li class="nav-item"><a class="nav-link" href="#">Thémes</a></li>
            <li class="nav-item"><a class="nav-link" href="#">Contenu</a></li>
            <li class="nav-item"><a class="nav-link" href="#">Quizz</a></li>
            <li class="nav-item"><a class="nav-link" href="#">Événements</a></li>
            <li class="nav-item"><a class="nav-link" href="#">Témoignages</a></li>
            <li class="nav-item"><a class="nav-link" href="#">Paramètres</a></li>
        </ul>
    </div>

    <!-- CONTENU PRINCIPAL -->
    <div class="content p-4 w-100">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>Dashboard</h2>
            <div>
                <i class="bi bi-bell fs-4 me-4"></i>
                <i class="bi bi-person-circle fs-4"></i>
            </div>
        </div>

        <!-- Cards statistiques -->
        <div class="row g-3">
            <div class="col-md-4">
                <div class="card stat-card p-4">
                    <h6>Utilisateurs</h6>
                    <h2>124</h2>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card stat-card p-4">
                    <h6>Visites Aujourd’hui</h6>
                    <h2>568</h2>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card stat-card p-4">
                    <h6>nombres de participation </h6>
                    <h2>12</h2>
                </div>
            </div>
        </div>

        <!-- Tableau exemple -->
        <div class="card mt-4 p-4">
            <h4 class="mb-3">Liste des Membres</h4>

            <table class="table">
                <thead>
                    <tr>
                        <th>Nom</th>
                        <th>Email</th>
                        <th>Date</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>
                    <tr>
                        <td>Aicha</td>
                        <td>aicha@example.com</td>
                        <td>2025-11-12</td>
                        <td>
                            <button class="btn btn-sm btn-primary">Modifier</button>
                        </td>
                    </tr>

                    <tr>
                        <td>Rania</td>
                        <td>rania@example.com</td>
                        <td>2025-11-13</td>
                        <td>
                            <button class="btn btn-sm btn-danger">Supprimer</button>
                        </td>
                    </tr>
                </tbody>
            </table>

        </div>

    </div>

</div>

<!-- Bootstrap JS -->


</body>
</html>
