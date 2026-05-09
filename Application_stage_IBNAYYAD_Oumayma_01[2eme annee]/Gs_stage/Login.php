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

if (isset($_POST['Connexion'])) {
    if (!empty($_POST['email']) && !empty($_POST['password'])) {
        $email = htmlspecialchars($_POST['email']);
        $password = $_POST['password'];


        $sql = "SELECT * FROM stagaire WHERE email = :email";
        $stmt = $connection->prepare($sql);

        $stmt->bindParam(':email', $email, PDO::PARAM_STR);
        
        $stmt->execute();

        $stmt->fetch(PDO::FETCH_ASSOC);
        if($stmt->rowCount() === 1) {
            session_start();
            $_SESSION['email']=$_POST['email'];
            $_SESSION['password']=$_POST['password'];
            header("Location: accueil.php");
            exit();
        } else {
            $message = "Invalid email or password.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
   <title>Login</title>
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
            <h2>Login</h2>
            <form method="POST" action="">
                <div class="input-container">
                    <span class="input-group-text"><i class="fa fa-envelope"></i></span>
                    <input type="email" placeholder="User Name" name="email" id="username" required>
                </div>
                <div class="input-container">
                <span class="input-group-text"><i class="fa fa-lock"></i></span>
                    <input type="password" placeholder="Password" name="password" id="password" required>
                </div>

                <button type="submit" name="Connexion" class="btn">Connecter</button>
                <p class="text-center">
                    <i style=" color:red">
                    <?php 
                    if (isset($message)) {
                        echo $message;
                    }
                   
                    ?>
                 </i>
                 <br />
                      N'avez vous pas de compte ?<a href="inscription.php">Inscription</a>
                 </p>          
        </form>
        </div>
    </div>
<script src="bootstrap.bundle.js"></script>
</body>
</html>
