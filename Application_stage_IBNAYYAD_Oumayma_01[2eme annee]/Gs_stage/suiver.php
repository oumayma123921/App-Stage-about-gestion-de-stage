<?php


// Connexion à la base de données
$host = 'localhost';
$dbname = 'gs_stage';
$username = 'root';
$password = '';

try {
    $connection = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $connection->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    echo "Erreur de connexion à la base de données: " . $e->getMessage();
    exit();
}
session_start();

if (!isset($_SESSION['email']) && !isset($_SESSION['password'])) {
    header("Location: index.php");
    exit();
}

$email_user = $_SESSION['email'];

// Now you can use $id_stagaire in your queries or other logic.

// Requête SQL pour récupérer les réponses du stagiaire
$sql = "SELECT s.id_stagaire,s.email ,r.id_reponse,r.reponse,r.commentaire FROM reponse r
    JOIN stagaire s ON s.id_stagaire=r.id_stagaire  where s.email = :email ";
$stmt = $connection->prepare($sql);
$stmt -> execute([':email'=> $email_user]);
$responses = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Messagerie</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" integrity="sha384-1BmE4kWBq78iYhFldvKuhfTAU6auU8tT94WrHftjDbrCEXSU1oBoqyl2QvZ6jIW3" crossorigin="anonymous">
    <style>
        body {
            background: #f5f5f5;
            font-family: Arial, sans-serif;
        }
        .container {
            margin-top: 50px;
        }
        .card {
            margin-bottom: 20px;
        }
        .card-header {
            background-color: #007bff;
            color: #fff;
        }
        .card-body {
            background-color: #fff;
        }
    </style>
</head>
<body>
    <div class="container">
    
        <h2>Messagerie</h2>
        <?php if (count($responses) > 0): ?>
            <?php foreach ($responses as $response): ?>
                <div class="card">
                    <div class="card-header">
                       Réponse <!--ID: <?php echo htmlspecialchars($response['id_reponse']); ?>-->
                    </div>
                    <div class="card-body">
                        <p><strong>Réponse:</strong> <?php echo htmlspecialchars($response['reponse']); ?></p>
                        <p><strong>Commentaire:</strong> <?php echo htmlspecialchars($response['commentaire']); ?></p>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="alert alert-info" role="alert">
                Aucune réponse trouvée.
            </div>
        <?php endif; ?>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-ka7Sk0Gln4gmtz2MlQnikT1wXgYsOg+OMhuP+IlRH9sENBO0LRn5q+8nbTov4+1p" crossorigin="anonymous"></script>
</body>
</html>
