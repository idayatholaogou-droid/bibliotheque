<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Emprunts - Bibliothèque UATM GASA</title>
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
            <a href="membres.php">
                <img src="../assets/images/bleu/membres.png" alt="Membres" class="icone">
                Membres
            </a>
            <a href="emprunts.php" class="actif">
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
                    <small>Prêts</small>
                    <h1>Emprunts</h1>
                    <p>Suivez les prêts en cours, les retards et les retours.</p>
                </div>
                <div class="actions">
                    <a href="emprunt-nouveau.php" class="btn btn-principal">Enregistrer un emprunt</a>
                </div>
            </div>

            <div class="onglets">
                <a href="emprunts.php" class="actif">Tous</a>
                <a href="emprunts.php?statut=en_cours">En cours</a>
                <a href="emprunts.php?statut=en_retard">En retard</a>
                <a href="emprunts.php?statut=retourne">Retournés</a>
            </div>

            <div class="tableau-conteneur">
                <table class="tableau">
                    <thead>
                        <tr>
                            <th>Livre</th>
                            <th>Membre</th>
                            <th>Emprunté le</th>
                            <th>Retour prévu</th>
                            <th>Retourné le</th>
                            <th>Statut</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td class="cellule-titre">Pourquoi Moi ?</td>
                            <td>Membre Exemple 1</td>
                            <td>01/12/2026</td>
                            <td>15/12/2026</td>
                            <td>—</td>
                            <td><span class="pastille pastille-info">En cours</span></td>
                            <td class="cellule-actions">
                                <a href="emprunt-retour.php?id=1">Marquer comme retourné</a>
                            </td>
                        </tr>
                        <tr>
                            <td class="cellule-titre">Python pour les débutants</td>
                            <td>Membre Exemple 3</td>
                            <td>10/11/2026</td>
                            <td>24/11/2026</td>
                            <td>—</td>
                            <td><span class="pastille pastille-rupture">En retard</span></td>
                            <td class="cellule-actions">
                                <a href="emprunt-retour.php?id=2">Marquer comme retourné</a>
                            </td>
                        </tr>
                        <tr>
                            <td class="cellule-titre">La République</td>
                            <td>Membre Exemple 2</td>
                            <td>20/11/2026</td>
                            <td>04/12/2026</td>
                            <td>02/12/2026</td>
                            <td><span class="pastille pastille-neutre">Retourné</span></td>
                            <td>—</td>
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