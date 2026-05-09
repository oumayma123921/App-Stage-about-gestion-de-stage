<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste de Planaite</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0-beta1/dist/css/bootstrap.min.css">
</head>
<body>
    <div class="container">
        <h2>Liste d'Utilisateur</h2>
       <a class="btn btn-primary mb-3" href="/Gs_stage/ajouter_utilisateur.html" role="button">Nouveau Utilisateur</a>
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Nom d;utilisateur</th>
                    <th>Prénom d'utilisateur</th>
                    <th>Email</th>
                    <th>Mot de pass</th>
                    <th>permission</th>
                    <th>specialite</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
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

                $requete = 'SELECT * from utilisateur ';
                $select = $pdo->prepare($requete);
                $select->execute();

                if ($select->rowCount() > 0) {
                    while ($ligne = $select->fetch(PDO::FETCH_ASSOC)) {
                        echo "<tr>
                            <td>{$ligne['nom']}</td>
                            <td>{$ligne['prenom']}</td>
                            <td>{$ligne['email']}</td>
                            <td>{$ligne['mdp']}</td>
                            <td>{$ligne['permission']}</td>
                            <td>{$ligne['specialite']}</td>
                            <td>
                                <a class='btn btn-primary btn-sm' href='/Gs_stage/edit_utili.php?id={$ligne['id_utilisateur']}'>Edit</a>
                                <a class='btn btn-danger btn-sm' href='/Gs_stage/delete_utili.php?id={$ligne['id_utilisateur']}'>Delete</a>
                            </td>
                        </tr>";
                    }
                } else {
                    echo "<tr><td colspan='10' class='text-center'>Aucune donnée trouvée</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</body>
</html>
