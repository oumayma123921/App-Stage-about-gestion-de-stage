<?php
// Database connection details
$host = 'localhost';
$dbname = 'gs_stage';
$username = 'root';
$password = '';

try {
    // Connect to the database using PDO with proper error handling
    $connection = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $connection->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    echo "Error connecting to database: " . $e->getMessage();
    exit(); // Terminate script on database connection error
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nom = htmlspecialchars($_POST['nom']);
    $prenom = htmlspecialchars($_POST['prenom']);
    $email = htmlspecialchars($_POST['email']);
    $mdp = $_POST['mdp'];
    $permission = htmlspecialchars($_POST['permission']);
    $specialite = htmlspecialchars($_POST['specialite']);

    // Hash the password before storing
    $hashedPassword = password_hash($mdp, PASSWORD_DEFAULT);

    // Prepare the SQL statement to insert a new user
    $sql = "INSERT INTO utilisateur (nom, prenom, email, mdp, permission, specialite) VALUES (:nom, :prenom, :email, :mdp, :permission, :specialite)";
    $stmt = $connection->prepare($sql);

    // Bind parameters securely using named placeholders
    $stmt->bindParam(':nom', $nom, PDO::PARAM_STR);
    $stmt->bindParam(':prenom', $prenom, PDO::PARAM_STR);
    $stmt->bindParam(':email', $email, PDO::PARAM_STR);
    $stmt->bindParam(':mdp', $hashedPassword, PDO::PARAM_STR);
    $stmt->bindParam(':permission', $permission, PDO::PARAM_STR);
    $stmt->bindParam(':specialite', $specialite, PDO::PARAM_STR);

    try {
        // Execute the prepared statement with error handling
        $stmt->execute();
        echo "<script>alert('Utilisateur ajouté avec succès.'); window.location.href = 'directeur.php';</script>";
    } catch(PDOException $e) {
        echo "Error executing query: " . $e->getMessage();
        exit(); // Terminate script on query execution error
    }
}
?>
