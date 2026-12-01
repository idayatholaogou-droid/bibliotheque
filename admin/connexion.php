<?php
function getConnexion() {
    $host     = 'localhost';
    $port     = '';
    $dbname   = 'bibliotheque';
    $user     = 'root';
    $password = '';

    try {
        $pdo = new PDO(
            "pgsql:host=$host;port=$port;dbname=$dbname",
            $user,
            $password
        );
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        return $pdo;
    } catch (PDOException $e) {
        die("Erreur connexion : " . $e->getMessage());
    }
}
?>