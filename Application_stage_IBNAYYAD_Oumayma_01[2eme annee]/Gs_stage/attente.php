<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste de Planification</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0-beta1/dist/css/bootstrap.min.css">
</head>
<body>
    <div class="container">
        <a class="btn btn-primary mb-3" href="/Gs_stage/liste_demande.php" role="button">Liste des demandes</a>
        <a class="btn btn-primary mb-3" href="/Gs_stage/accepter.php" role="button">Liste des demande Accepter</a>
        <a class="btn btn-primary mb-3" href="/Gs_stage/refus.php" role="button">Liste des demande Refuser</a>
        <a class="btn btn-primary mb-3" href="/Gs_stage/recherche.php" role="button">Recharche</a>
        <a class="btn btn-primary mb-3" href="/Gs_stage/deconnection.php" role="button">Deconnecter</a>

        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Nom Stagiaire</th>
                    <th>Prénom Stagiaire</th>
                    <th>Telephone</th>
                    <th>Email</th>
                    <th>Specialité</th>
                    <th>Date de début</th>
                    <th>Date de fin</th>
                    <th>Type de stage</th>
                    <th>Réponse</th>
                    <th>Nouveau Réponse </th>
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


             
                $requete = 'SELECT d.id_demande, s.id_stagaire, s.nom, s.prenom, s.telephone, s.email, d.specailite, d.date_deput, d.date_fin, d.type_satge, r.reponse
            FROM stagaire s
            JOIN demande_stage d ON s.id_stagaire = d.id_stagaire
            JOIN reponse r ON s.id_stagaire = r.id_stagaire
            WHERE r.reponse = "En attente" and s.id_stagaire not in(select id_stagaire from reponse where reponse = "ACCEPTE")
            GROUP BY d.specailite';

            $select = $pdo->prepare($requete);
            $select->execute();

            // Vérifiez si des lignes sont retournées
            if ($select->rowCount() > 0) {
                while ($ligne = $select->fetch(PDO::FETCH_ASSOC)) {
                    echo "<tr>
                        <td>{$ligne['nom']}</td>
                        <td>{$ligne['prenom']}</td>
                        <td>{$ligne['telephone']}</td>
                        <td>{$ligne['email']}</td>
                        <td>{$ligne['specailite']}</td>
                        <td>{$ligne['date_deput']}</td>
                        <td>{$ligne['date_fin']}</td>
                        <td>{$ligne['type_satge']}</td>
                        <td>{$ligne['reponse']}</td>
                        <td><a class='btn btn-primary btn-sm' href='/Gs_stage/reponse.php?id={$ligne['id_demande']}'>Envoyer une réponse</a></td>
                    </tr>";
                }
            } else {
                echo "<tr><td colspan='9' class='text-center'>Aucune donnée trouvée</td></tr>";
            }
?>

            </tbody>
        </table>
    </div>
</body>
</html>
