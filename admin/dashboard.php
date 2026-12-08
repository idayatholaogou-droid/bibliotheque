<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tableau de bord - Bibliothèque UATM GASA</title>
    <link rel="stylesheet" href="../assets/css/style.css?v=<?= time() ?>">
</head>
<body>
<div class="admin">

    <aside class="sidebar">
        <div class="sidebar-brand">
            <img src="../assets/images/logo_GASA.jpg" alt="UATM GASA Formation">
            <div>
                <img src="../assets/images/logo-bibliotheque.png" alt="Bibliothèque" width="40" height="40"/>
                <strong>Bibliothèque</strong>
                <span>Espace admin</span>
            </div>
        </div>

        <nav class="sidebar-nav">
            <a href="dashboard.php" class="actif">
                <img src="../assets/images/bleu/dashboard.png" alt="Tableau de bord" class="icone">
                Tableau de bord
            </a>
            <a href="livres.php">
                <img src="../assets/images/bleu/livre.png" alt="Livres" class="icone">
                Livres
            </a>
            <a href="membres.php">
                <img src="../assets/images/bleu/membres.png" alt="Membres" class="icone">
                Membres
            </a>
            <a href="emprunts.php">
                <img src="../assets/images/bleu/emprunts.png" alt="Emprunts" class="icone">
                Emprunts
            </a>
        </nav>

        <div class="sidebar-bas">
            <div class="admin-user">
                <span class="avatar">A</span>
                Administrateur
            </div>

            <a href="../index.php" class="sidebar-lien-public">Voir le catalogue public</a>

            <a href="deconnexion.php" class="sidebar-deconnexion">
                <img src="../assets/images/bleu/deconnexion.png" alt="" class="icone">
                Déconnexion
            </a>
        </div>
    </aside>

    <main>
        <header class="topbar">
            <div>
                <small>Back office</small>
                <strong>Gestion de la bibliothèque</strong>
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

            
         <figure class="visuel-accueil">
                <img src="../assets/images/admin.jpg" alt="Bibliothèque universitaire UATM GASA Formation">
                <figcaption>
                    La Bibliothèque universitaire de l'UATM GASA Formation met à votre disposition des
                    ressources documentaires et pédagogiques pour faciliter l'accès au savoir.
                </figcaption>
            </figure>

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
                        <img src="../assets/images/cartes-stats/membres-vert.png" alt="Membre" class="icone"/>
                        <small>Membres inscrits</small>
                        <div class="valeur">7</div>
                        <div class="detail">3 nouveaux sur 30 jours</div>
                    </div>
                </article>

                <article class="stat-carte">
                    <div>
                        <img src="../assets/images/cartes-stats/livre-bleu.png" alt="Livre" class="icone"/>
                        <small>Emprunts en cours</small>
                        <div class="valeur">3</div>
                        <div class="detail">6 emprunts sur 30 jours</div>
                    </div>
                </article>

                <article class="stat-carte">
                    <div>
                        <img src="../assets/images/cartes-stats/alerte-rouge.png" alt="Alerte" class="icone"/>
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