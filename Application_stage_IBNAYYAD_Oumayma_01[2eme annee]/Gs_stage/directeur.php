<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin</title>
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
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="css/all.min.css">
</head>
<body>
<header>
    <div class="container">
            <nav>
                <ul>
                    
                    <li><a href="liste_utilisateurs.php" >Liste D'utilisateur</a></li>
                    <li><a href="ajouter_utilisateur.html">Ajouter Utilisateur</a></li>
                    <li><a href="deconnection.php">Deconnecter</a></li>

                </ul>
            </nav>
        </div>
    </header>
    <div class="banner">
        <img src="banniére-N-FR.jpg" alt="Bannière" class="banner-image">
    </div>
    <div class="content">
    <h1></h1>
        <p></p>
    </div>
            <div class="col-md-9">
                <!-- Contenu principal de la page ici -->
            </div>
        </div>
    </div>
    <footer>
        <div class="container">
            <p>&copy; 2024 Demande de stage - Tous droits réservés</p>
            
        </div>
    </footer>
    <script src="bootstrap.bundle.js"></script>
</body>
</html>

