<?php
$host = 'localhost';
$dbname = 'gs_stage';
$username = 'root';
$password = '';

try {
    $connection = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $connection->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    echo "Error connecting to database: " . $e->getMessage();
    exit(); 
}

if (isset($_POST['valider'])) {
    if (!empty($_POST['nom']) && !empty($_POST['prenom']) && !empty($_POST['email']) && !empty($_POST['password'])) {
        $nom = htmlspecialchars($_POST['nom']);
        $prenom = htmlspecialchars($_POST['prenom']);
        $email = htmlspecialchars($_POST['email']);
        $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
        
        // Check for existing user with prepared statement and parameter binding
        $sql_check = "SELECT * FROM stagaire WHERE email = :email";
        $stmt_check = $connection->prepare($sql_check);
        $stmt_check->bindParam(':email', $email, PDO::PARAM_STR);
        $stmt_check->execute();

        if ($stmt_check->rowCount() === 0) {
            // Insert new user with prepared statement and parameter binding
            $sql_insert = "INSERT INTO stagaire (nom, prenom, email, mdp) VALUES (:nom, :prenom, :email, :password)";
            $stmt_insert = $connection->prepare($sql_insert);
            $stmt_insert->bindParam(':nom', $nom, PDO::PARAM_STR);
            $stmt_insert->bindParam(':prenom', $prenom, PDO::PARAM_STR);
            $stmt_insert->bindParam(':email', $email, PDO::PARAM_STR);
            $stmt_insert->bindParam(':password', $password, PDO::PARAM_STR);

            try {
                $stmt_insert->execute();
                header("Location: Login.php"); // Assuming Login.php is the appropriate page
                exit();
            } catch (PDOException $e) {
                echo "Error registering user: " . $e->getMessage();
                exit();
            }
        } else {
            $message = "Email address already exists.";
        }
    } else {
        $message = "Please fill in all required fields.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" integrity="sha384-1BmE4kWBq78iYhFldvKuhfTAU6auU8tT94WrHftjDbrCEXSU1oBoqyl2QvZ6jIW3" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css" integrity="sha512-KfkfwYDsLkIlwQp6LFnl8zNdLGxu9YAA1QvwINks4PhcElQSvqcyVLLD9aMhXd13uQjoXtEKNosOWaZqXGEL0g==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
            background: url('https://example.com/background-image.jpg') no-repeat center center fixed;
            background-size: cover;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .login-container {
            background: rgba(0, 0, 0, 0.5);
            border-radius: 60px;
            padding: 40px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.5);
            transition: opacity 0.5s ease;
        }

        .login-container:hover {
            opacity: 0.9;
        }

        .login-box {
            background: rgba(255, 255, 255, 0.1);
            padding: 60px;
            border-radius: 20px;
            text-align: center;
        }

        .login-box h2 {
            color: #fff;
            margin-bottom: 20px;
        }

        .input-container {
            margin-bottom: 20px;
        }

        .input-container input {
            width: 100%;
            padding: 10px;
            border: none;
            border-radius: 5px;
            outline: none;
            background: rgba(255, 255, 255, 0.8);
            font-size: 16px;
        }

        .checkbox-container {
            display: flex;
            align-items: center;
            color: #fff;
            margin-bottom: 20px;
        }

        .checkbox-container input {
            margin-right: 10px;
        }

        .btn {
            width: 100%;
            padding: 10px;
            border: none;
            border-radius: 5px;
            background: #ff7e00;
            color: #fff;
            font-size: 16px;
            cursor: pointer;
            transition: 0.3s ease;
        }

        .btn:hover {
            background: #e06b00;
        }

        .error-message {
            color: red;
            font-size: 14px;
            margin-top: 5px;
        }

        .success-message {
            color: green;
            font-size: 14px;
            margin-top: 5px;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="login-box">
            <h2>S'inscrire</h2>
            <form method="POST" action="">
                <div class="input-container">
                    <input type="text" placeholder="Saisir le Nom" name="nom" id="nom" required>
                </div>
                <div class="input-container">
                    <input type="text" placeholder="Saisir le Prenom" name="prenom" id="prenom" required>
                </div>
                <div class="input-container">
                    <input type="email" placeholder="Email" name="email" id="email" required>
                </div>
                <div class="input-container">
                    <input type="password" placeholder="Password" name="password" id="password" required>
                </div>
                <button type="submit" name="valider" class="btn">S'inscrire</button>
                <p class="text-center">
                    <i style="color:red">
                    
                    </i>
                    <br>
                    Avez-vous déjà un compte ? <a href="Login.php">Connexion</a>
                </p>
            </form>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-ka7Sk0Gln4gmtz2MlQnikT1wXgYsOg+OMhuP+IlRH9sENBO0LRn5q+8nbTov4+1p" crossorigin="anonymous"></script>
</body>
</html>
