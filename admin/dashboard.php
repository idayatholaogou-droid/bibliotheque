<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tableau de bord - Bibliothèque UATM GASA</title>
    <link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body>
<div class="admin">

    <aside class="sidebar">
        <div class="sidebar-brand">
            <img src="../assets/images/logo_GASA.jpg" alt="UATM GASA">
            <div>
                <strong>Bibliothèque</strong>
                <span>Espace admin</span>
            </div>
        </div>

        <nav class="sidebar-nav">
            <a href="dashboard.php" class="actif">Tableau de bord</a>
            <a href="livres.php">Livres</a>
            <a href="membres.php">Membres</a>
            <a href="emprunts.php">Emprunts</a>
        </nav>

        <a href="../index.php" class="sidebar-lien-public">Voir le catalogue public</a>
    </aside>

    <main>
        <header class="topbar">
            <div>
                <small>Back office</small>
                <strong>Gestion de la bibliothèque</strong>
            </div>
            <div class="topbar-droite">
                <div class="admin-user">
                    <span class="avatar">A</span>
                    Administrateur
                </div>
                <a href="deconnexion.php" class="btn-deconnexion">Déconnexion</a>
            </div>
        </header>

        <section class="contenu">
            <div class="page-entete">
                <div>
                    <small>Vue d'ensemble</small>
                    <h1>Tableau de bord</h1>
                    <p>Suivez l'activité de la bibliothèque et accédez rapidement aux actions essentielles.</p>
                </div>
                <div class="actions">
                    <a href="emprunt-nouveau.php" class="btn btn-principal">Enregistrer un emprunt</a>
                    <a href="livres.php" class="btn">Gérer les livres</a>
                </div>
            </div>

            <div class="stats">
                <article class="stat-carte">
                    <div>
                        <small>Titres au catalogue</small>
                        <div class="valeur">24</div>
                        <div class="detail">133 exemplaires au total</div>
                    </div>
                </article>

                <article class="stat-carte">
                    <div>
                        <small>Membres inscrits</small>
                        <div class="valeur">7</div>
                        <div class="detail">3 nouveaux sur 30 jours</div>
                    </div>
                </article>

                <article class="stat-carte">
                    <div>
                        <small>Emprunts en cours</small>
                        <div class="valeur">3</div>
                        <div class="detail">6 emprunts sur 30 jours</div>
                    </div>
                </article>

                <article class="stat-carte">
                    <div>
                        <small>Emprunts en retard</small>
                        <div class="valeur">1</div>
                        <div class="detail">1 retour sur 30 jours</div>
                    </div>
                </article>
            </div>

        </section>

        <footer style="text-align:center; font-size:0.75rem; color:#8a8f99; padding:30px 0 20px;">
            &copy; <?= date('Y') ?> Bibliothèque GASA Formation Espace administrateur
        </footer>
    </main>
</div>
</body>
</html>