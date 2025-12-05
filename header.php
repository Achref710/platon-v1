<?php
// header.php - En-tête commun
?>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="index.php">PlatOn</a>
        
        <div class="navbar-nav ms-auto">
            <?php if (isset($_SESSION['role'])): ?>
                <span class="nav-link"><?php echo ucfirst($_SESSION['role']); ?></span>
                <a class="nav-link" href="dashboard-<?php echo $_SESSION['role']; ?>.php">Dashboard</a>
                <a class="nav-link" href="logout.php">Déconnexion</a>
            <?php else: ?>
                <a class="nav-link" href="index.php">Accueil</a>
                <a class="nav-link" href="login.php">Connexion Staff</a>
            <?php endif; ?>
        </div>
    </div>
</nav>