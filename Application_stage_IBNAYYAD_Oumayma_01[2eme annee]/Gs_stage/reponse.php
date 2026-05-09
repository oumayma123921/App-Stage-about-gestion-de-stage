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

    // Check if form is submitted
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        // Récupération des données du formulaire
        $reponse = htmlspecialchars($_POST['reponse']);
        $commentaire = htmlspecialchars($_POST['commentaire']);
        $requet ="SELECT * FROM demande_stage WHERE id_demande = ?";
        $resultat = $pdo->prepare($requet);

        $resultat->execute([$id]);
        
        if ($resultat->rowCount() === 1) {
            $ligne = $resultat->fetch(PDO::FETCH_ASSOC);
            $id_stagaire = $ligne['id_stagaire'];
            
            $sql = "INSERT INTO reponse (id_stagaire, reponse, commentaire) VALUES (?, ?, ?)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$id_stagaire, $reponse, $commentaire]);

            header("Location: liste_demande.php");
            exit();
        } else {
            echo "ID invalide";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reponce a demande</title>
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
            min-height: 600px; /* Augmenter la hauteur minimale pour une meilleure visibilité */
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
    <script src="https://cdn.tiny.cloud/1/a6hik9xc6l9xxn6h2nc1gwskop240nt6hafhqxhrobeml6l4/tinymce/7/tinymce.min.js" referrerpolicy="origin"></script>
    <script>
        tinymce.init({
            selector: 'textarea',
            plugins: 'anchor autolink charmap codesample emoticons image link lists media searchreplace table visualblocks wordcount checklist mediaembed casechange export formatpainter pageembed linkchecker a11ychecker tinymcespellchecker permanentpen powerpaste advtable advcode editimage advtemplate ai mentions tinycomments tableofcontents footnotes mergetags autocorrect typography inlinecss markdown',
            toolbar: 'undo redo | blocks fontfamily fontsize | bold italic underline strikethrough | link image media table mergetags | addcomment showcomments | spellcheckdialog a11ycheck typography | align lineheight | checklist numlist bullist indent outdent | emoticons charmap | removeformat',
            tinycomments_mode: 'embedded',
            tinycomments_author: 'Author name',
            mergetags_list: [
                { value: 'First.Name', title: 'First Name' },
                { value: 'Email', title: 'Email' },
            ],
            ai_request: (request, respondWith) => respondWith.string(() => Promise.reject("See docs to implement AI Assistant")),
        });
    </script>
</head>
<body>
    <div class="container">
        <header>Reponce</header>
        <form action="" method="POST" enctype="multipart/form-data">
            <div class="form first">
                <div class="details reponse">
                    <span class="title">Selectionner une reponce</span>
                    <div class="input-field">
                        <label>Reponse</label><br>
                        <select class="form-control" name="reponse" id="reponse">
                            <option value="CHOIX">CHOIX</option>
                            <option value="Accepte">Accepte</option>
                            <option value="En attente">En attente</option>
                            <option value="Refuser">Refuser</option>
                        </select>
                    </div>
                    <div class="input-field">
                        <label>Commantaire</label><br>
                        <textarea name="commentaire" id="commentaire" placeholder="Commantaire..."></textarea>
                    </div>
                    <button class="nextBtn" type="submit">
                        <span class="btnText">Envoyer</span>
                        <i class="uil uil-navigator"></i>
                    </button>
                </div>
            </div>
        </form>
    </div>
</body>
</html>
