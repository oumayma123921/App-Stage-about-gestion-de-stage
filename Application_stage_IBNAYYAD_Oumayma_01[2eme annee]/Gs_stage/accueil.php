
<!--if (isset($_POST['Connecter'])) {
    if (!empty($_POST['email']) && !empty($_POST['password'])) {
        $email = htmlspecialchars($_POST['email']);
        $password = htmlspecialchars($_POST['password']);

        $host = 'localhost';
        $dbname = 'gs_stage';
        $username = 'root';
        $password = '';

        try {
            $connection = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
            $connection->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch (PDOException $e) {
            echo "Erreur de connexion à la base de données : " . $e->getMessage();
            exit();
        }

        $sql = "SELECT * FROM stagaire WHERE email = :email AND password = :password";
        $stmt = $connection->prepare($sql);
        $stmt->bindParam(':email', $email, PDO::PARAM_STR);
        $stmt->bindParam(':password', $password, PDO::PARAM_STR);
        $stmt->execute();

        if ($stmt->rowCount() === 1) {
            $_SESSION['user_email'] = $email;
            header("Location: accueil.php");
        } else {
            $message = "Email ou mot de passe incorrect.";
        }
    } else {
        $message = "Veuillez saisir votre email et votre mot de passe.";
    }
}-->

<?php
session_start();

if (!isset($_SESSION['email']) && !isset($_SESSION['password'])) {
    header("Location: index.php");
    exit();
}

$email_user = $_SESSION['email'];

// Now you can use $id_stagaire in your queries or other logic.
?>



<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Stage - Accueil</title>
    <style>
        body {
    font-family: Arial, sans-serif;
    margin: 0;
    padding: 0;
    display: flex;
    flex-direction: column;
    min-height: 100vh;
    background-color: #ecf0f1;
}

.container {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 20px;
    background-color: #2c3e50;
    color: #ffffff;
}

#logo {
    display: flex;
    align-items: center;
}

#logo img.logo {
    width: 100px;
    height: auto;
    margin-right: 10px;
}

nav ul {
    list-style-type: none;
    padding: 0;
    margin: 0;
}

nav ul li {
    display: inline;
    margin-left: 20px;
}

nav ul li a {
    color: #ffffff;
    text-decoration: none;
}

.banner {
    width: 100%;
    display: flex;
    justify-content: center;
}

.banner img.banner-image {
    width: 100%;
    height: auto;
}

.content {
    flex: 1;
    padding: 20px;
    text-align: center;
    background-color: #ffffff;
}

footer {
    background-color: #2c3e50;
    color: #ffffff;
    padding: 20px;
    text-align: center;
}

.social-icons {
    margin-top: 10px;
}

.social-icons a {
    color: #ffffff;
    margin: 0 10px;
    font-size: 20px;
    text-decoration: none;
}

nav ul li a:hover, .social-icons a:hover {
    color: #3498db;
}

    </style>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
    <header>
    <div class="container">
        <div class="social-icons">
                <a href="https://www.facebook.com/profile.php?id=100064585156230&fref=ts"><i class="fab fa-facebook"></i></a>
                <a href="https://www.youtube.com/channel/UCzoWc9ooZ66PANqlu-G2gxA"><i class="fab fa-youtube"></i></a>
                <a href="https://x.com/villedesale"><i class="fab fa-twitter"></i></a>
                <a href="https://workspaceupdates.googleblog.com/2023/04/new-community-features-for-google-chat-and-an-update-currents%20.html"><i class="fab fa-google"></i></a>
            </div>
            <nav>
                <ul>
                    <li><a href="#">Accueil</a></li>
                    <li><a href="demande_stage.html" >Demande une satge</a></li>
                    <li><a href="suiver.php">Suivre la Demande</a></li>
                    <li><a href="deconnectionA.php">Deconnecter</a></li>

                </ul>
            </nav>
        </div>
    </header>
    <div class="banner">
        <img src="banniére-N-FR.jpg" alt="Bannière" class="banner-image">
    </div>
    <div class="content">
    <h1>Bienvenue, <?php echo $email_user; ?>!</h1>
        <p></p>
    </div>
    <footer>
        <div class="container">
            <p>&copy; 2024 Demande de stage - Tous droits réservés</p>
            
        </div>
    </footer>

    <!-- Script JavaScript pour afficher le message de bienvenue -->
    <!--<script>
        document.addEventListener('DOMContentLoaded', function() {
    alert('Bonjour et bienvenue ');
});-->

    </script>
</body>
</html>
