<?php
$servername = "localhost";
$username = "root";
$password = "";
$database = "gs_stage";

try {
    $pdo = new PDO("mysql:host=$servername;dbname=$database", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Erreur de connexion : " . $e->getMessage());
}

$stagaire = [];

if (isset($_POST['search'])) {
    $nom = htmlspecialchars($_POST['nom']);
    
    $requete = 'SELECT d.id_demande, s.id_stagaire, s.nom, s.prenom, s.telephone, s.email, d.specailite, d.date_deput, d.date_fin, d.type_satge, r.reponse
                FROM stagaire s
                JOIN demande_stage d ON s.id_stagaire = d.id_stagaire
                JOIN reponse r ON s.id_stagaire = r.id_stagaire
                WHERE s.nom = :nom ';
    
    $select = $pdo->prepare($requete);
    $select->bindParam(':nom', $nom, PDO::PARAM_STR);
    $select->execute();

    $stagaire = $select->fetchAll(PDO::FETCH_ASSOC);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0-beta1/dist/css/bootstrap.min.css">

    <title>Recherche de Stagaire</title>
    <style>
        /* Your existing CSS styles */
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            padding: 20px;
        }
        .container {
            max-width: 1100px;
            margin: auto;
            background: #fff;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        table, th, td {
            border: 1px solid #ddd;
        }
        th, td {
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #f2f2f2;
        }
    </style>
</head>
<body>
    <div class="container">
        <a class="btn btn-primary mb-3" href="/Gs_stage/liste_demande.php" role="button">Liste des demandes</a>
        <a class="btn btn-primary mb-3" href="/Gs_stage/accepter.php" role="button">Liste des demande Accepter</a>
        <a class="btn btn-primary mb-3" href="/Gs_stage/attente.php" role="button">Liste des demande En attente</a>
        <a class="btn btn-primary mb-3" href="/Gs_stage/refus.php" role="button">Liste des demande Refuser</a>
        <a class="btn btn-primary mb-3" href="/Gs_stage/recherche.php" role="button">Recharche</a>
        <a class="btn btn-primary mb-3" href="/Gs_stage/deconnection.php" role="button">Deconnecter</a>
        <h2>Recherche de Stagaire</h2>
        <form method="POST" action="">
            <label for="nom">Nom:</label>
            <input type="text" name="nom" id="nom" required>
            <button type="submit" name="search">Rechercher</button>
        </form>

        <?php if (!empty($stagaire)): ?>
            <table>
                <thead>
                    <tr>
                        <th>Nom</th>
                        <th>Prénom</th>
                        <th>Téléphone</th>
                        <th>Email</th>
                        <th>Spécialité</th>
                        <th>Date Début</th>
                        <th>Date Fin</th>
                        <th>Type de Stage</th>
                        <th>Réponse</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($stagaire as $ligne): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($ligne['nom']); ?></td>
                            <td><?php echo htmlspecialchars($ligne['prenom']); ?></td>
                            <td><?php echo htmlspecialchars($ligne['telephone']); ?></td>
                            <td><?php echo htmlspecialchars($ligne['email']); ?></td>
                            <td><?php echo htmlspecialchars($ligne['specailite']); ?></td>
                            <td><?php echo htmlspecialchars($ligne['date_deput']); ?></td>
                            <td><?php echo htmlspecialchars($ligne['date_fin']); ?></td>
                            <td><?php echo htmlspecialchars($ligne['type_satge']); ?></td>
                            <td><?php echo htmlspecialchars($ligne['reponse']); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p>Aucune donnée trouvée</p>
        <?php endif; ?>
    </div>
</body>
</html>
