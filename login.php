<?php
session_start();

if (isset($_SESSION['idutilisateur'])) {
    header("Location: index.php");
    exit;
}

$erreur = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    require("connexion.php");
    $login = $_POST['login'];
    $mdp   = MD5($_POST['mot_de_passe']);
    $r = "SELECT * FROM utilisateur WHERE login = '".$login."' AND mot_de_passe = '".$mdp."' AND actif = 1";
    $res = mysqli_query($con, $r);
    if (mysqli_num_rows($res) == 1) {
        $user = mysqli_fetch_assoc($res);
        $_SESSION['idutilisateur'] = $user['idutilisateur'];
        $_SESSION['nom']           = $user['nom'];
        $_SESSION['prenom']        = $user['prenom'];
        $_SESSION['role']          = $user['role'];
        header("Location: index.php");
        exit;
    } else {
        $erreur = "Login ou mot de passe incorrect.";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>OptiCloud - Connexion</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #1a6fc4, #0d3b6e);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .login-card {
            width: 100%;
            max-width: 420px;
            border-radius: 16px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
        }
        .login-header {
            background: linear-gradient(135deg, #1a6fc4, #0d3b6e);
            border-radius: 16px 16px 0 0;
            padding: 30px;
            text-align: center;
            color: white;
        }
        .login-header i { font-size: 3rem; }
        .login-header h2 { margin-top: 10px; font-weight: 700; letter-spacing: 2px; }
    </style>
</head>
<body>
<div class="login-card card border-0">
    <div class="login-header">
        <i class="bi bi-eyeglasses"></i>
        <h2>OPTICLOUD</h2>
        <p class="mb-0 opacity-75">Gestion optique</p>
    </div>
    <div class="card-body p-4">
        <?php if ($erreur) { ?>
            <div class="alert alert-danger"><i class="bi bi-exclamation-circle"></i> <?php echo $erreur; ?></div>
        <?php } ?>
        <form method="post">
            <div class="mb-3">
                <label class="form-label">Login</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-person"></i></span>
                    <input type="text" name="login" class="form-control" placeholder="Votre login" required autofocus>
                </div>
            </div>
            <div class="mb-4">
                <label class="form-label">Mot de passe</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-lock"></i></span>
                    <input type="password" name="mot_de_passe" class="form-control" placeholder="Votre mot de passe" required>
                </div>
            </div>
            <button type="submit" class="btn btn-primary w-100 py-2 fw-bold">
                <i class="bi bi-box-arrow-in-right"></i> Se connecter
            </button>
        </form>
    </div>
</div>
</body>
</html>