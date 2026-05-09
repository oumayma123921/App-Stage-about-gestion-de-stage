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

$nom = htmlspecialchars($_POST['nom']);
$prenom = htmlspecialchars($_POST['Prenom']);
$telephone = htmlspecialchars($_POST['num_telephone']);
$email = htmlspecialchars($_POST['email']);
$specailite = htmlspecialchars($_POST['specailite']);
$date_deput = htmlspecialchars($_POST['date_deput']);
$date_fin = htmlspecialchars($_POST['date_fin']);
$uploadDir = 'uploads/';
$pdf = $uploadDir . basename($_FILES['pdf']['pdf']);

move_uploaded_file($_FILES['pdf']['tmp_name'], $pdf);
$type = htmlspecialchars($_POST['type']);

try {
    $sql1 = "INSERT INTO stagaire (nom,prenom, telephone, email) VALUES (?, ?, ?, ?)";
    $stmt1 = $pdo->prepare($sql1);
    $stmt1->execute([$nom,$prenom, $telephone, $email]);
    
    $id_stagaire = $pdo->lastInsertId();
    
    $sql2 = "INSERT INTO demande_stage (id_stagaire, specailite, date_deput, date_fin, cv, type_satge) VALUES (?, ?, ?, ?, ?, ?)";
    $stmt2 = $pdo->prepare($sql2);
    $stmt2->execute([$id_stagaire, $specailite, $date_deput, $date_fin, $pdf, $type]);
    
    header("Location: accueil.php");
    exit();
} catch (PDOException $e) {
    echo "Erreur lors de l'insertion des données : " . $e->getMessage();
}
?>
