<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Livres - Bibliothèque UATM GASA</title>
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
            <a href="livres.php" class="actif">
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
                    <small>Catalogue</small>
                    <h1>Livres</h1>
                    <p>Consultez, ajoutez et modifiez les ouvrages de la bibliothèque.</p>
                </div>
                <div class="actions">
                    <a href="livre-nouveau.php" class="btn btn-principal">Ajouter un livre</a>
                </div>
            </div>

            <div class="barre-outils">
                <input type="search" class="champ-recherche" placeholder="Rechercher par titre ou auteur">
                <select class="champ-filtre">
                    <option value="">Toutes les catégories</option>
                    <option>Roman</option>
                    <option>Informatique</option>
                    <option>Histoire</option>
                    <option>Philosophie</option>
                </select>
            </div>

            <div class="tableau-conteneur">
                <table class="tableau">
                    <thead>
                        <tr>
                            <th>Couverture</th>
                            <th>Titre</th>
                            <th>Auteur</th>
                            <th>Catégorie</th>
                            <th>Année</th>
                            <th>Stock</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td><div class="mini-couverture"></div></td>
                            <td class="cellule-titre">Pourquoi Moi ?</td>
                            <td>Abdel Hakim LALEYE</td>
                            <td>Roman</td>
                            <td>2007</td>
                            <td><span class="pastille pastille-ok">3 en stock</span></td>
                            <td class="cellule-actions">
                                <a href="livre-modifier.php?id=1">Modifier</a>
                                <a href="livre-supprimer.php?id=1" class="lien-danger">Supprimer</a>
                            </td>
                        </tr>
                        <tr>
                            <td><div class="mini-couverture"></div></td>
                            <td class="cellule-titre">Python pour les débutants</td>
                            <td>Laurentine K. Masson</td>
                            <td>Informatique</td>
                            <td>2024</td>
                            <td><span class="pastille pastille-rupture">Épuisé</span></td>
                            <td class="cellule-actions">
                                <a href="livre-modifier.php?id=2">Modifier</a>
                                <a href="livre-supprimer.php?id=2" class="lien-danger">Supprimer</a>
                            </td>
                        </tr>
                        <tr>
                            <td><div class="mini-couverture"></div></td>
                            <td class="cellule-titre">Les Croisades vues par les Arabes</td>
                            <td>Amin Maalouf</td>
                            <td>Histoire</td>
                            <td>1983</td>
                            <td><span class="pastille pastille-ok">5 en stock</span></td>
                            <td class="cellule-actions">
                                <a href="livre-modifier.php?id=3">Modifier</a>
                                <a href="livre-supprimer.php?id=3" class="lien-danger">Supprimer</a>
                            </td>
                        </tr>
                        <tr>
                            <td><div class="mini-couverture"></div></td>
                            <td class="cellule-titre">La République</td>
                            <td>Platon</td>
                            <td>Philosophie</td>
                            <td>380 av. J.-C.</td>
                            <td><span class="pastille pastille-ok">2 en stock</span></td>
                            <td class="cellule-actions">
                                <a href="livre-modifier.php?id=4">Modifier</a>
                                <a href="livre-supprimer.php?id=4" class="lien-danger">Supprimer</a>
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