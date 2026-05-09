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

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Vérifier si le formulaire est soumis
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        // Récupérer les données du formulaire
        $nom = htmlspecialchars($_POST['nom']);
        $prenom = htmlspecialchars($_POST['prenom']);
        $email = htmlspecialchars($_POST['email']);
        $permission = htmlspecialchars($_POST['permission']);
        $specialite = htmlspecialchars($_POST['specialite']);

        // Préparer et exécuter la requête de mise à jour
        $sql = "UPDATE utilisateur SET nom = ?, prenom = ?, email = ?, permission = ?, specialite = ? WHERE id_utilisateur = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$nom, $prenom, $email, $permission, $specialite, $id]);

        // Rediriger vers la page liste_utilisateurs.php après la mise à jour
        header("Location: liste_utilisateurs.php");
        exit();
    } else {
        // Sélectionner les informations de l'utilisateur à modifier
        $sql = "SELECT * FROM utilisateur WHERE id_utilisateur = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$id]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
    }
} else {
    die("ID d'utilisateur non fourni.");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier Utilisateur</title>
    <style>
        /* ===== Google Font Import - Poppins ===== */
@import url('https://fonts.googleapis.com/css2?family=Poppins:wght@200;300;400;500;600&display=swap');

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Poppins', sans-serif;
}

body {
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #19e4c9;
}

.container {
    position: relative;
    max-width: 700px;
    width: 100%;
    border-radius: 6px;
    padding: 30px;
    margin: 0 15px;
    background-color: #fff;
    box-shadow: 0 5px 10px rgba(0, 0, 0, 0.1);
}

.container header {
    position: relative;
    font-size: 20px;
    font-weight: 600;
    color: #333;
}

.container header::before {
    content: "";
    position: absolute;
    left: 0;
    bottom: -2px;
    height: 3px;
    width: 27px;
    border-radius: 8px;
    background-color: #19e4c9;
}

.container form {
    position: relative;
    margin-top: 16px;
    min-height: 550px; /* Augmenter la hauteur minimale pour une meilleure visibilité */
    background-color: #fff;
    overflow: hidden;
    padding-bottom: 20px; /* Ajouter un peu de padding en bas */
}

.container form .form {
    position: absolute;
    background-color: #fff;
    transition: 0.3s ease;
    width: 100%;
    top: 0;
    left: 0;
}

.container form .form.second {
    opacity: 0;
    pointer-events: none;
    transform: translateX(100%);
}

form.secActive .form.second {
    opacity: 1;
    pointer-events: auto;
    transform: translateX(0);
}

form.secActive .form.first {
    opacity: 0;
    pointer-events: none;
    transform: translateX(-100%);
}

.container form .title {
    display: block;
    margin-bottom: 8px;
    font-size: 16px;
    font-weight: 500;
    margin: 6px 0;
    color: #333;
}

.container form .fields {
    display: flex;
    flex-direction: column;
    gap: 20px; /* Ajouter de l'espace entre les champs */
}

form .fields .input-field {
    display: flex;
    flex-direction: column;
    width: 100%;
}

.input-field label {
    font-size: 12px;
    font-weight: 500;
    color: #2e2e2e;
}

.input-field input, select, textarea {
    outline: none;
    font-size: 14px;
    font-weight: 400;
    color: #333;
    border-radius: 5px;
    border: 1px solid #aaa;
    padding: 10px;
    margin: 8px 0;
}

.input-field input:focus, 
.input-field select:focus, 
.input-field textarea:focus {
    box-shadow: 0 3px 6px rgba(0, 0, 0, 0.13);
}

.input-field select, 
.input-field input[type="date"] {
    color: #707070;
}

.input-field input[type="date"]:valid {
    color: #333;
}

.input-field textarea {
    height: 150px; /* Ajuster la hauteur selon les besoins */
    resize: vertical;
}

.container form button, .backBtn {
    display: flex;
    align-items: center;
    justify-content: center;
    height: 45px;
    max-width: 200px;
    width: calc(50% - 10px);
    border: none;
    outline: none;
    color: #fff;
    border-radius: 5px;
    background-color: #19e4c9;
    transition: all 0.3s linear;
    cursor: pointer;
    margin: 5px;
}

.container form .btnText {
    font-size: 14px;
    font-weight: 400;
}

form button:hover {
    background-color: #265df2;
}

form button i,
form .backBtn i {
    margin: 0 6px;
}

form .backBtn i {
    transform: rotate(180deg);
}

form .buttons {
    display: flex;
    justify-content: space-between;
    flex-wrap: wrap;
    margin-top: 20px; /* Ajouter de l'espace au-dessus des boutons */
}

form .buttons button, .backBtn {
    flex: 1;
    margin: 5px;
}

@media (max-width: 750px) {
    form .fields .input-field {
        width: 100%;
    }
}

@media (max-width: 550px) {
    form .buttons button, .backBtn {
        width: 100%;
    }
}

    </style>
    <link rel="stylesheet" href="https://unicons.iconscout.com/release/v4.0.0/css/line.css">
</head>
<body>
    <div class="container">
        <header>Modifier Utilisateur</header>
        <form action="edit_utili.php?id=<?php echo $id; ?>" method="POST">
            <div class="form">
                <div class="details personal">
                    <span class="title">Informations Utilisateur</span>
                    <div class="fields">
                        <div class="input-field">
                            <label for="nom">Nom</label>
                            <input type="text" name="nom" placeholder="Saisir le Nom" value="<?php echo isset($user['nom']) ? $user['nom'] : ''; ?>" required>
                        </div>
                        <div class="input-field">
                            <label for="prenom">Prénom</label>
                            <input type="text" name="prenom" placeholder="Saisir le Prénom" value="<?php echo isset($user['prenom']) ? $user['prenom'] : ''; ?>" required>
                        </div>
                        <div class="input-field">
                            <label for="email">Adresse e-mail</label>
                            <input type="email" name="email" placeholder="Saisir l'Adresse e-mail" value="<?php echo isset($user['email']) ? $user['email'] : ''; ?>" required>
                        </div>
                        <div class="input-field">
                            <label for="permission">Permission</label>
                            <select name="permission" required>
                                <option value="directeur" <?php if(isset($user['permission']) && $user['permission'] == 'directeur') echo 'selected'; ?>>Directeur</option>
                                <option value="agent" <?php if(isset($user['permission']) && $user['permission'] == 'agent') echo 'selected'; ?>>Agent</option>
                            </select>
                        </div>
                        <div class="input-field">
                            <label for="specialite">Spécialité</label>
                            <select name="specialite">
                                <option value="informatique" <?php if(isset($user['specialite']) && $user['specialite'] == 'informatique') echo 'selected'; ?>>Informatique</option>
                                <option value="batiment" <?php if(isset($user['specialite']) && $user['specialite'] == 'batiment') echo 'selected'; ?>>Bâtiment</option>
                                <!-- Ajoutez d'autres options si nécessaire -->
                            </select>
                        </div>
                    </div>
                </div>
            
            <!-- Assurez-vous que le bouton est à l'intérieur du formulaire -->
            <button type="submit" class="btn btn-primary">
            <span class="btnText">Modifier</span>
            <i class="uil uil-navigator"></i>
            </button>
</div>
        </form>
</body>
</html>
