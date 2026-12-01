<?php
session_start();
require_once('bdd.php');

// function validatePassword($password) {
//     $errors = [];
//     // Check if the password has at least 8 characters
//     if (strlen($password) < 8) {
//         $errors[] = 'Le mot de passe doit contenir au moins 8 caractères.';
//     }
//     // Check if the password contains at least one uppercase letter
//     if (!preg_match('/[A-Z]/', $password)) {
//         $errors[] = 'Le mot de passe doit contenir au moins une majuscule.';
//     }
//     // Check if the password contains at least one digit
//     if (!preg_match('/[0-9]/', $password)) {
//         $errors[] = 'Le mot de passe doit contenir au moins un chiffre.';
//     }
//     // Check if the password contains at least one special character
//     if (!preg_match('/[\W_]/', $password)) {
//         $errors[] = 'Le mot de passe doit contenir au moins un caractère spécial.';
//     }
//     return $errors;
// }

if (isset($_POST['valide'])) {
    if (
        isset($_POST['nom']) && !empty($_POST['nom']) &&
        isset($_POST['prenom']) && !empty($_POST['prenom']) &&
        isset($_POST['adresse']) && !empty($_POST['adresse']) &&
        isset($_POST['ddn']) && !empty($_POST['ddn']) &&
        isset($_POST['ldn']) && !empty($_POST['ldn']) &&
        isset($_POST['andraikitra']) && !empty($_POST['andraikitra']) &&
        isset($_POST['fivondronana']) && !empty($_POST['fivondronana']) &&
        isset($_POST['asa']) && !empty($_POST['asa']) &&
        isset($_POST['telephone']) && !empty($_POST['telephone']) &&
        isset($_POST['pseudo']) && !empty($_POST['pseudo']) &&
        isset($_POST['mdp']) && !empty($_POST['mdp']) &&
        isset($_POST['cmdp']) && !empty($_POST['cmdp'])
    ) {
        $nom = strip_tags($_POST['nom']);
        $prenom = strip_tags($_POST['prenom']);
        $adresse = strip_tags($_POST['adresse']);
        $ddn = date('Y-m-d', strtotime($_POST['ddn'])); 
        $ldn = strip_tags($_POST['ldn']);
        $andraikitra = strip_tags($_POST['andraikitra']);
        $fivondronana = strip_tags($_POST['fivondronana']);
        $asa = strip_tags($_POST['asa']);
        $telephone = strip_tags($_POST['telephone']);
        $pseudo = strip_tags($_POST['pseudo']);
        $mdp = md5($_POST['mdp']);
        $cmdp = md5($_POST['cmdp']);

        $_SESSION['nom'] = $nom;
        $_SESSION['prenom'] = $prenom;
        $_SESSION['adresse'] = $adresse;
        $_SESSION['ddn'] = $ddn;
        $_SESSION['ldn'] = $ldn;
        $_SESSION['andraikitra'] = $andraikitra;
        $_SESSION['fivondronana'] = $fivondronana;
        $_SESSION['asa'] = $asa;
        $_SESSION['telephone'] = $telephone;
        $_SESSION['pseudo'] = $pseudo;
        $_SESSION['mdp'] = $mdp;
        // Vérifier si l'email existe déjà
        // $sqlCheckEmail = "SELECT COUNT(*) FROM `utilisateur` WHERE email = ?";
        // $queryCheckEmail = $bdd->prepare($sqlCheckEmail);
        // $queryCheckEmail->execute([$mail]);
        // $emailExists = $queryCheckEmail->fetchColumn();

        // if ($emailExists) {
        //     $errors[] = "Erreur ! Cet email est déjà utilisé.";
        // } else
        if ($mdp == $cmdp) {
            # code...
            $sql = "INSERT INTO `fotasa_2026` SET nom ='" . $_SESSION['nom'] . "',
             prenom ='" . $_SESSION['prenom'] . "',
             adresse ='" . $_SESSION['adresse'] . "',
             date_naissance ='" . $ddn. "',
             lieu_naissance ='" . $_SESSION['ldn'] . "',
             andraikitra ='" . $_SESSION['andraikitra'] . "',
             fivondronana ='" . $_SESSION['fivondronana'] . "',
             asa ='" . $_SESSION['asa'] . "',
             telephone ='" . $_SESSION['telephone'] . "',
             compte ='" . $_SESSION['pseudo'] . "',
             mot_passe ='" . $_SESSION['mdp'] . "'";
            $query = $bdd->prepare($sql);
            $query->execute();
            header('location: connex.php');
        } else {
            $erreur = "Erreur ! Confirmer bien votre mot de passe";
        }
    } else {
        $errors[] = "Erreur ! Tous les champs doivent être remplis.";
    }

    // Si des erreurs existent, les lister et afficher une alerte JavaScript
    if (!empty($errors)) {
        $errorMessage = implode("\\n", $errors);
        echo "<script>alert('$errorMessage');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="stylesheet" href="fontawesome/css/all.min.css" integrity="..." crossorigin="anonymous" />
    <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="bootstrap/css/bootstrap.min.js">
    <script src="popper.min.js"></script>
    <script src="jquery.slim.min.js"></script>
    <script src="bootstrap/js/bootstrap.bundle.min.js"></script>
    <title>Tily</title>
    <link rel="icon" type="image/x-icon" href="image/tily.ico" />
</head>
<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: sans-serif;
}

body {
    padding: 10px;
    background-color: #f8f9fa;
}

.login-form {
    width: 100%;
    max-width: 420px;

    margin: auto;


}

form {
    background-color: white;
    padding: 15px;
    margin: 25px;
    border-radius: 10px;
}

header {
    text-align: center;
}

.icon-retour {
    color: white;
    transition: 0.3s;
    /* animation douce */
}
</style>

<body>
    <header>
        <div style="display: flex;justify-content: space-around;">
            <div>
                <img src="image/logo2.png" alt="site logo" style="width: 150px;height: 150px;">
            </div>
            <div>
                <h2 style="margin-top: 45px;font-size: 35px;">Faritany Tily Analamanga Andrefana</h2>
                <i><i class="fa-solid fa-bible" style="color: brown;"></i> "Koa mandehana ianareo, dia ataovy mpianatra
                    ny firenena rehetra. Matio
                    28
                    : 19a"</i>
            </div>
            <div>
                <img src="image/logo1.png" alt="site logo" style="width: 150px;height: 150px;">
            </div>
        </div>
    </header>

    <div class="validation-form">
        <section>
            <div class="container">

                <form class="needs-validation shadow" novalidate method="post" action="">
                    <!-- <h1 class="h3 mb-3 fw-normal text-center" style="color: rgba(0, 72, 255, 0.863);">Créer compte</h1> -->
                    <div class="text-center" style="color: rgba(0, 72, 255, 0.863);">
                        <i class="fas fa-user-plus fa-3x">
                            <hr width="600px;" class="text-center">
                        </i>

                    </div>

                    <div class="text-danger text-center">
                        <?php
                            if (isset($erreur)) {
                                echo $erreur;
                            }
                            ?>
                    </div>
                    <div class="row">
                        <div class="col  ">
                            <div class="pt-2">
                                <input type="text" class="form-control" id="validationCustom01" placeholder="Anarana"
                                    name="nom" required>
                            </div>
                            <div class="pt-5">
                                <input type="text" class="form-control" id="validationCustom01" placeholder="Fanampiny"
                                    name="prenom" required>
                            </div>
                            <div class="pt-5">
                                <input type="text" class="form-control" id="validationCustom02" placeholder="Adiresy"
                                    name="adresse" required>
                            </div>
                        </div>
                        <div class="col  ">
                            <div class="pt-2">
                                <input type="date" class="form-control" id="validationCustomEmail"
                                    placeholder="Daty nahaterahana" name="ddn" required>
                            </div>
                            <div class="pt-5">
                                <input type="text" class="form-control" id="validationCustomEmail"
                                    placeholder="Toerana nahaterahana" name="ldn" required>
                            </div>
                            <div class="pt-5">
                                <select name="andraikitra" id="" class="form-control" required>
                                    <option selected disabled value="">Andraikitra</option>
                                    <option value="Beazina">Beazina</option>
                                    <option value="Mpiandraikitra">Mpiandraikitra</option>
                                    <option value="Filoha">Filoha</option>
                                    <option value="Komitim-pivondronana">Komitim-pivondronana</option>
                                    <option value="Olon-tsotra">Olon-tsotra</option>
                                </select>
                            </div>
                        </div>
                        <div class="col  ">
                            <div class="pt-2">
                                <input type="text" class="form-control" id="validationCustomEmail"
                                    placeholder="Fivondronana" name="fivondronana" required>
                            </div>
                            <div class="pt-5">
                                <input type="text" class="form-control" id="validationCustomEmail" placeholder="Asa"
                                    name="asa" required>
                            </div>
                            <div class="pt-5">
                                <input type="number" class="form-control" id="validationCustomEmail"
                                    placeholder="Finday" name="telephone" required>
                            </div>
                        </div>
                        <div class="col  ">
                            <div class="pt-2">
                                <input type="text" class="form-control" id="validationCustomEmail" placeholder="Pseudo"
                                    name="pseudo" required>
                            </div>
                            <div class="pt-5">
                                <input type="password" class="form-control" id="validationCustomEmail"
                                    placeholder="Teny miafina" name="mdp" required>
                            </div>
                            <div class="pt-5 mb-1">
                                <input type="password" class="form-control" id="validationCustomEmail"
                                    placeholder="Fanamafisana" name="cmdp" required>
                            </div>
                        </div>
                    </div>
                    <a href="connex.php"><button class="btn btn-danger" type="button"><i
                                class="fas fa-arrow-left mt-1  icon-retour"></i> Hiverina</button></a>
                    <button class=" btn  btn-success" type="submit" name="valide">Hampiditra <i
                            class="fas fa-check"></i> </button>
                </form>


            </div>
        </section>
    </div>

    <!-- Bootstrap JS and dependencies (Popper and Bootstrap JS) -->
    <script src="popper.min.js"></script>
    <script src="bootstrap/js/bootstrap.min.js"></script>

    <!-- JavaScript validation for the form -->

</body>

</html>