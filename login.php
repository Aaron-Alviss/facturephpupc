
<?php
session_start();
require_once("includes/fonctions-users.php");

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $username = $_POST['username'];
    $password = $_POST['password'];

    if (verifierLogin($username, $password)) {
        $_SESSION['user'] = $username;
        header("Location: index.php");
        exit();
    } else {
        $message = "❌ Identifiants incorrects";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Connexion</title>

    <style>
        body {
            font-family: Arial;
            background: #f4f6f9;
        }

        .login-box {
            width: 300px;
            margin: 100px auto;
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.2);
            text-align: center;
        }

        input {
            width: 90%;
            padding: 10px;
            margin: 10px 0;
        }

        button {
            width: 100%;
            padding: 10px;
            background: #2ecc71;
            color: white;
            border: none;
            cursor: pointer;
        }

        button:hover {
            background: #27ae60;
        }

        .msg {
            color: red;
        }
    </style>
</head>

<body>

<div class="login-box">
    <h2>🔐 Connexion</h2>

    <p class="msg"><?= $message ?></p>

    <form method="POST">
        <input type="text" name="username" placeholder="Nom utilisateur" required>
        <input type="password" name="password" placeholder="Mot de passe" required>

        <button type="submit">Se connecter</button>
    </form>
</div>

</body>
</html>
```
