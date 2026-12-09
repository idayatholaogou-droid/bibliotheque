<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Membres - Bibliothèque UATM GASA</title>
    <link rel="stylesheet" href="../assets/css/style.css">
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
            <a href="dashboard.php">
                <img src="../assets/images/bleu/dashboard.png" alt="Tableau de bord" class="icone">
                Tableau de bord
            </a>
            <a href="livres.php">
                <img src="../assets/images/bleu/livre.png" alt="Livres" class="icone">
                Livres
            </a>
            <a href="membres.php" class="actif">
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
                    <small>Utilisateurs</small>
                    <h1>Membres</h1>
                    <p>Consultez, ajoutez et modifiez les membres inscrits à la bibliothèque.</p>
                </div>
                <div class="actions">
                    <a href="membre-nouveau.php" class="btn btn-principal">Ajouter un membre</a>
                </div>
            </div>

            <div class="barre-outils">
                <input type="search" class="champ-recherche" placeholder="Rechercher par nom ou email">
            </div>

            <div class="tableau-conteneur">
                <table class="tableau">
                    <thead>
                        <tr>
                            <th>Nom</th>
                            <th>Email</th>
                            <th>Téléphone</th>
                            <th>Inscrit le</th>
                            <th>Emprunts en cours</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td class="cellule-titre">Membre Exemple 1</td>
                            <td>exemple1@mail.com</td>
                            <td>+229 00 00 00 01</td>
                            <td>12/11/2026</td>
                            <td><span class="pastille pastille-info">2 en cours</span></td>
                            <td class="cellule-actions">
                                <a href="membre-modifier.php?id=1">Modifier</a>
                                <a href="membre-supprimer.php?id=1" class="lien-danger">Supprimer</a>
                            </td>
                        </tr>
                        <tr>
                            <td class="cellule-titre">Membre Exemple 2</td>
                            <td>exemple2@mail.com</td>
                            <td>+229 00 00 00 02</td>
                            <td>03/12/2026</td>
                            <td><span class="pastille pastille-ok">Aucun</span></td>
                            <td class="cellule-actions">
                                <a href="membre-modifier.php?id=2">Modifier</a>
                                <a href="membre-supprimer.php?id=2" class="lien-danger">Supprimer</a>
                            </td>
                        </tr>
                        <tr>
                            <td class="cellule-titre">Membre Exemple 3</td>
                            <td>exemple3@mail.com</td>
                            <td>+229 00 00 00 03</td>
                            <td>20/10/2026</td>
                            <td><span class="pastille pastille-rupture">1 en retard</span></td>
                            <td class="cellule-actions">
                                <a href="membre-modifier.php?id=3">Modifier</a>
                                <a href="membre-supprimer.php?id=3" class="lien-danger">Supprimer</a>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </section>

        <footer style="text-align:center; font-size:0.75rem; color:#8a8f99; padding:30px 0 20px;">
            &copy; <?= date('Y') ?> Bibliothèque GASA Formation Espace administrateur
        </footer>
    </main>
</div>
</body>
</html>