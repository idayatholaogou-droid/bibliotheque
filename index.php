<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bibliothèque de l'UATM GASA FORMATION</title>
    <link rel="stylesheet" href="./assets/css/style.css">
</head>
<body>
    <header class="navbar">
        <div class="logos">
            <img src="assets/images/logo_GASA.jpg" alt="UATM GASA FORMATION" class="logos-img" height="120px" width="120px"/>
        </div>
        <nav>
            <a href="index.php">Accueil</a>
            <a href="a-propos.php">À propos</a>
            <a href="services.php">Services</a>
            <a href="contact.php">Contact</a>

            <div class="dropdown">
                <button class="dropdown-toggle">E-SERVICES ▾</button>
                <ul class="dropdown-menu">
                </ul>
            </div>
        </nav>
    </header>

    <section class="hero">
        <h1>La Bibliothèque universitaire de l’UATM GASA Formation est plus proche de vous.</h1>
        <p>
            La Bibliothèque universitaire de l’UATM GASA Formation met à votre disposition des
            ressources documentaires et pédagogiques pour faciliter l’accès au savoir, accompagner
            la réussite académique des étudiants et soutenir les activités de recherche des enseignants.
        </p>
        <a href="demande.php" class="btn-demande">Faire une demande</a>
    </section>

    <h1 class="titre-section">Trois étapes pour utiliser la bibliothèque</h1>
    
    <section class="steps">
        <div>
            <h2>Cherchez</h2>
            <p>Trouver un ouvrage par titre, auteur ou sujet. La Bibliothèque universitaire de l’UATM GASA Formation met à votre disposition des ressources documentaires et pédagogiques pour faciliter l’accès au savoir, accompagner la réussite académique des étudiants et soutenir les activités de recherche des enseignants.</p>
        </div>
        
        <div>
            <h2>Vérifiez</h2>
            <p>Le badge indique si un exemplaire est disponible. La Bibliothèque universitaire de l’UATM GASA Formation met à votre disposition des ressources documentaires et pédagogiques pour faciliter l’accès au savoir, accompagner la réussite académique des étudiants et soutenir les activités de recherche des enseignants.</p>
        </div>

        <div>
            <h2>Empruntez</h2>
            <p>Présentez vous à la bibliothèque pour emprunter un ouvrage. La Bibliothèque universitaire de l’UATM GASA Formation met à votre disposition des ressources documentaires et pédagogiques pour faciliter l’accès au savoir, accompagner la réussite académique des étudiants et soutenir les activités de recherche des enseignants.</p>
        </div>
    </section>
        
    <div class="section-catalogue-header">
        <h1>Catalogue</h1>
        <h2>4 livres</h2>

        <div class="filtres">
            <button type="button" onclick="location.href='catalogue.php?categorie=all'">Tous les ouvrages</button>
            <button type="button" onclick="location.href='catalogue.php?categorie=livres'">Romans</button>
            <button type="button" onclick="location.href='catalogue.php?categorie=revues'">Informatique</button>
            <button type="button" onclick="location.href='catalogue.php?categorie=theses'">Histoire</button>
            <button type="button" onclick="location.href='catalogue.php?categorie=memoires'">Philosophie</button>
        </div>
    </div>

    <section class="catalogue">

        <article class="livre">
            <div class="couverture">
                <span class="badge">Disponible</span>
                <h2 class="couverture-titre">Pourquoi Moi ?</h2>
                <p class="couverture-auteur">Abdel Hakim LALEYE</p>
            </div>
            <div class="infos">
                <span class="categorie">Roman</span>
                <h3 class="titre">Pourquoi Moi ?</h3>
                <p class="auteur">Abdel Hakim LALEYE, 2007</p>
            </div>
        </article>

        <article class="livre">
            <div class="couverture">
                <span class="badge">Emprunté</span>
                <h2 class="couverture-titre">Python pour les débutants</h2>
                <p class="couverture-auteur">Laurentine K. Masson</p>
            </div>
            <div class="infos">
                <span class="categorie">Informatique</span>
                <h3 class="titre">Python pour les débutants</h3>
                <p class="auteur">Laurentine K. Masson, 2024</p>
            </div>
        </article>

        <article class="livre">
            <div class="couverture">
                <span class="badge">Disponible</span>
                <h2 class="couverture-titre">Les Croisades vues par les Arabes</h2>
                <p class="couverture-auteur">Amin Maalouf</p>
            </div>
            <div class="infos">
                <span class="categorie">Histoire</span>
                <h3 class="titre">Les Croisades vues par les Arabes</h3>
                <p class="auteur">Amin Maalouf, 1983</p>
            </div>
        </article>

        <article class="livre">
            <div class="couverture">
                <span class="badge">Disponible</span>
                <h2 class="couverture-titre">La République</h2>
                <p class="couverture-auteur">Platon</p>
            </div>
            <div class="infos">
                <span class="categorie">Philosophie</span>
                <h3 class="titre">La République</h3>
                <p class="auteur">Platon, 380 av. J.-C.</p>
            </div>
        </article>
    </section>

    <footer class="site-footer">
        <div class="footer-contenu">
            <div class="footer-presentation">
                <h2>UATM GASA Formation</h2>
                <p>Université Africaine de Technologie et de Management.</p>
                <p>2eme Rue après le CEG Gbégamey 04BP 1361 Cadjehoun Cotonou, Bénin</p>
            </div>
        </div>
        <p class="footer-copyright">&copy; <?= date('Y') ?> UATM GASA Formation. Tous droits réservés.</p>
    </footer>
</body>
</html>