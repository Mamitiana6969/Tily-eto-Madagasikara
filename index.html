<?php
session_start();
require_once('bdd.php');
if (isset($_POST['val'])) {
    if (!empty($_POST['pseudo']) and !empty($_POST['mdp'])) {

        $mail = $_POST['pseudo'];
        $mot_passe = md5($_POST['mdp']);
        $sql = $bdd->prepare("SELECT * FROM fotasa_2026 WHERE compte=? AND mot_passe=?");
        $sql->execute(array($mail, $mot_passe));
        //print_r(login);
        $reqExist = $sql->rowCount();
        if ($reqExist == 1) {
            $reponse = $sql->fetch();
            $_SESSION['id'] = $reponse['id'];
            $_SESSION['nom'] = $reponse['nom'];
            $_SESSION['prenom'] = $reponse['prenom'];
            $_SESSION['adresse'] = $reponse['adresse'];
            $_SESSION['date_naissance'] = $reponse['date_naissance'];
            $_SESSION['lieu_naissance'] = $reponse['lieu_naissance'];
            $_SESSION['andraikitra'] = $reponse['andraikitra'];
            $_SESSION['fivondronana'] = $reponse['fivondronana'];
            $_SESSION['asa'] = $reponse['asa'];
            $_SESSION['telephone'] = $reponse['telephone'];
            $_SESSION['compte'] = $reponse['compte'];
            $_SESSION['mdp'] = $reponse['mot_passe'];

            header('location:index.php?id=' . $_SESSION['id']);
        } else {
            $erreur = " Erreur ! Mauvaise email ou mot de passe";
        }
    } else {
        $erreur = "Erreur ! Tous les champs doivent etre remplis";
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tily</title>
    <link rel="icon" type="image/x-icon" href="image/tily.ico" />
    <link rel="stylesheet" href="fontawesome/css/all.min.css" integrity="..." crossorigin="anonymous" />
    <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="bootstrap/css/bootstrap.min.js">
    <script src="popper.min.js"></script>
    <script src="jquery.slim.min.js"></script>
    <script src="bootstrap/js/bootstrap.bundle.min.js"></script>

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
    max-width: 500px;
    padding: 15px;
    margin: auto;
}

/* header {
        text-align: center;
    } */
</style>

<body>
    <header>
        <div style="display: flex;justify-content: space-around;" class="text-center">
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
    <section class="vh-50 ">
        <div class="container py-5 h-100">
            <div class="row d-flex align-items-center justify-content-center h-50">
                <!-- <div class="col-md-8 col-lg-7 col-xl-6">
                    <img src="image/mp.jpg" class="img-fluid" alt="Phone image">
                </div> -->
                <div class="login-form bg-white shadow border" style="border-radius:15px;">
                    <form method="post" action="" class="needs-validation" novalidate>
                        <h1 class="h3 mb-3 fw-normal text-center">
                            <i class="fas fa-user-circle fa-3x"></i>
                        </h1>

                        <div class="text-center text-danger">
                            <?php
                            if (isset($erreur)) {
                                echo '<script>alert("' . addslashes($erreur) . '");</script>';
                            }
                            ?>
                        </div>
                        <div class="row ">
                            <div class="col-1 mt-2">
                                <i class="fas fa-user fa-2x"></i>
                            </div>
                            <div class="col">
                                <div class="form-floating mb-3">
                                    <input type="text" class="form-control" id="validationCustomEmail"
                                        placeholder="name@example.com" name="pseudo" required>
                                    <label for="floatingInput">Pseudo</label>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-1 mt-2">
                                <i class="fas fa-lock fa-2x"></i>
                            </div>
                            <div class="col">
                                <div class="form-floating mb-3">
                                    <input type="password" class="form-control" id="validationCustom02"
                                        placeholder="Password" name="mdp" required>
                                    <label for="floatingPassword">Teny miafina</label>
                                </div>
                            </div>
                        </div>
                        <p>Tsy manana kaonty ve ianao ? <a href="inscription.php" style="text-decoration: none;"><i
                                    class="fas fa-user-plus"></i> Hamorona kaonty</a></p>
                        <button class="w-100 btn btn-lg btn-primary " type="submit" name="val">Hiditra </button>

                    </form>
                </div>
            </div>
        </div>
    </section>
    <script>
    // Example starter JavaScript for disabling form submissions if there are invalid fields
    (function() {
        'use strict'

        // Fetch all the forms we want to apply custom Bootstrap validation styles to
        var forms = document.querySelectorAll('.needs-validation')

        // Loop over them and prevent submission
        Array.prototype.slice.call(forms)
            .forEach(function(form) {
                form.addEventListener('submit', function(event) {
                    if (!form.checkValidity()) {
                        event.preventDefault()
                        event.stopPropagation()
                    }

                    form.classList.add('was-validated')
                }, false)
            })
    })()
    </script>

    <script src="js/jquery.min.js"></script>
    <script src="js/slick.min.js"></script>
    <script src="js/main.js"></script>

</body>

</html>