<?php
// Vérifier si l'ID de la planaite est passé dans l'URL
if (isset($_GET['id'])) {
    // Inclure votre fichier de configuration de base de données ici
    $servername = "localhost";
    $username = "root";
    $password = "";
    $database = "gs_stage";

    try {
        $pdo = new PDO("mysql:host=$servername;dbname=$database", $username, $password);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        // Préparer la requête SQL pour supprimer la planaite en fonction de son ID
        $sql = "DELETE FROM utilisateur WHERE id_utilisateur = ?";
        $stmt = $pdo->prepare($sql);

        // Liaison des paramètres
        $stmt->bindParam(1, $_GET['id'], PDO::PARAM_INT);

        // Exécution de la requête
        if ($stmt->execute()) {
            echo "<script>alert('Planaite supprimée avec succès.'); window.location.href = 'liste_utilisateurs.php';</script>";
        } else {
            echo "<script>alert('Erreur : Impossible de supprimer la planaite.');</script>";
        }
    } catch (PDOException $e) {
        echo "Erreur : " . $e->getMessage();
    }
} else {
    echo "<script>alert('Erreur : Aucun ID spécifié pour la suppression.');</script>";
}
?>
