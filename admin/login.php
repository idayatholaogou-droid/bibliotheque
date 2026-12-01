<?php
session_start();
require_once 'connexion.php';

$erreur = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim($_POST['email']);
    $password = trim($_POST['password']);

    $pdo  = getConnexion();

    $stmt = $pdo->prepare("SELECT * FROM membres WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user && $password === $user['password']) {
        $_SESSION['user']       = $user;
        $_SESSION['nom']        = $user['nom'];
        $_SESSION['id_membre']  = $user['id_membre'];
        $_SESSION['email']      = $user['email'];
        $_SESSION['telephone']  = $user['telephone'];
        $_SESSION['created_at'] = $user['created_at']; 

        header('Location: index.php'); 
        exit; 
    } else {
        $erreur = "Email ou mot de passe incorrect.";
    }
} 
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion - Bibliothèque</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <div class="login-page">
        <div class="login-container">
            <div class="login-header">
                <div class="login-logo"><img src="../assets/images/logo_GASA.jpg" alt="Logo GASA" width="100" height="100" style="border-radius: 50px;"></div>
                <h1>LA BIBLIOTHEQUE DE GASA FORMATION</h1>
                <p></p>
            </div>
            <div class="login-body">

                <h1 style="color: #534AB7; text-align: center; margin-bottom: 20px;">Connexion</h1>

                <?php if ($erreur): ?>
                    <div class="erreur" style="color: red; margin-bottom: 15px; text-align: center;"> <?= $erreur ?></div>
                <?php endif; ?>

                <form method="POST" id="loginForm">
                    <div class="form-group">
                        <label>Adresse email</label>
                        <input type="email" name="email"
                            placeholder="votre@email.com" required
                            value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
                    </div>
                    <div class="form-group">
                        <label>Mot de passe</label>
                        <input type="password" name="password"
                            placeholder="••••••••" required>
                    </div>
                    <button type="submit" class="btn-login" id="btnLogin">
                        Se connecter 
                    </button>
                </form>

                <div style="text-align:center;margin-top:20px;font-size:13px;color:#888">
                    Pas encore de compte ?
                    <a href="inscription.php" style="color:#534AB7;font-weight:600">S'inscrire</a>
                </div>
            </div>
        </div>
    </div>

<script>
document.getElementById('loginForm').addEventListener('submit', function() {
    const btn = document.getElementById('btnLogin');
    btn.textContent = ' Connexion en cours...';
    btn.disabled = true;
});
</script>
</body>
</html>