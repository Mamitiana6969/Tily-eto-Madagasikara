<?php
session_start();
require_once('../bdd.php');
$sql1 = ("SELECT * FROM fotasa_2026 ");
$query = $bdd->prepare($sql1);
$query->execute();
$nom = $_SESSION['nom'];
$prenom = $_SESSION['prenom'];
$adresse = $_SESSION['adresse'];
$date = $_SESSION['date_naissance'];
$lieu = $_SESSION['lieu_naissance'];
$andra = $_SESSION['andraikitra'];
$fv = $_SESSION['fivondronana'];
$asa = $_SESSION['asa'];
$phone = $_SESSION['telephone'];
$compte = $_SESSION['compte'];
?>
<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">

    <title>Maitso</title>
    <link rel="icon" type="image/x-icon" href="../image/maitso.png" />
    <!-- Custom fonts for this template-->
    <link href="../fontawesome/css/all.min.css" rel="stylesheet" type="text/css">
    <link rel="stylesheet" href="../bootstrap/css/bootstrap.min.css">
    <link
        href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i"
        rel="stylesheet">

    <!-- Custom styles for this template-->
    <link href="../css/sb-admin-2.min.css" rel="stylesheet">

</head>
<script src="../bootstrap/js/bootstrap.bundle.js"></script>
<style>
.hover-effect {
    transition: all 0.3s ease;
    border-radius: 10px;
}

.hover-effect:hover {
    background-color: white;
    /* fond bleu bootstrap */
    color: white !important;
    transform: scale(1.1);
    /* effet zoom */

}

.hover-effect-sampana {
    transition: all 0.3s ease;

}

.hover-effect-sampana:hover {
    background-color: white;
    /* fond bleu bootstrap */
    color: white !important;
    transform: scale(1.1);
    /* effet zoom */

}

.icon-retour {
    color: black;
    transition: 0.3s;
    /* animation douce */
}

.icon-retour:hover {
    color: white;
}


.progress-container {

    align-items: center;
    position: relative;

    margin: 40px auto;
}

.progress-container::before {
    content: '';
    position: absolute;
    top: 25px;
    left: 0;

    background: #ccc;
    z-index: 0;
}

.step {
    text-align: center;
    position: relative;
    z-index: 1;
}

.circle {
    width: 50px;
    height: 50px;
    border-radius: 50%;
    background: #ccc;
    color: white;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 20px;
}

.step .circle {
    background-color: rgb(11, 117, 1);


}
</style>

<body id="page-top">

    <!-- Page Wrapper -->
    <div id="wrapper">

        <!-- Sidebar -->
        <ul class="navbar-nav  sidebar sidebar-dark accordion p-2" id="accordionSidebar"
            style="background-color: rgb(8, 157, 8);">

            <!-- Sidebar - Brand -->
            <div class=" text-center mt-2" href="#">

                <img src="../image/logo1.png" class="rounded-circle" alt="Cinque Terre"
                    style="width: 90px;height: 90px;">
            </div>
            <div class="card border-left-warning shadow text-center mt-5 hover-effect-sampana"
                style="border-radius: 10px;">
                <a href="../mavo/principal.php" style="text-decoration: none;">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center text-gray-900">
                            <div class="col mr-2">
                                <h3 class="text-warning">Lovitao </h3>
                            </div>

                        </div>
                    </div>
                </a>
            </div>

            <div class="card border-left-success shadow text-center mt-2 " style="border-radius: 10px;">
                <a href="../maitso/principal.php" style="text-decoration: none;">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center text-gray-900">
                            <div class="col mr-2">
                                <h3 class="text-success">Maitso </h3>
                            </div>

                        </div>
                    </div>
                </a>
            </div>
            <div class="card border-left-danger shadow text-center mt-2 hover-effect-sampana"
                style="border-radius: 10px;">
                <a href="../mena/principal.php" style="text-decoration: none;">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center text-gray-900">
                            <div class="col mr-2">
                                <h3 class="text-danger">Mpiandalana</h3>
                            </div>

                        </div>
                    </div>
                </a>
            </div>
            <div class="card border-left-danger shadow text-center mt-2 hover-effect-sampana"
                style="border-radius: 10px; ">
                <a href="../menafify/profil_personnel.php" style="text-decoration: none;">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center text-gray-900">
                            <div class="col mr-2">
                                <h3 style="color: brown;">Mpitarika </h3>
                            </div>

                        </div>
                    </div>
                </a>
            </div>
            <!-- Nav Item - Utilities Collapse Menu -->



            <div class="text-center mt-2">
                <a href="../index.php"><i class="fas fa-circle-arrow-left  fa-3x icon-retour"></i></a>
            </div>


        </ul>
        <!-- End of Sidebar -->

        <!-- Content Wrapper -->
        <div id="content-wrapper" class="d-flex flex-column">

            <!-- Main Content -->
            <div id="content">

                <!-- Topbar -->
                <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">
                    <h1 class=" text-dark">Tily eto Madagasikara </h1>
                    <!-- Sidebar Toggle (Topbar) -->
                    <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3">
                        <i class="fa fa-bars"></i>
                    </button>


                    <!-- Topbar Navbar -->
                    <ul class="navbar-nav ml-auto">

                        <!-- Nav Item - Search Dropdown (Visible Only XS) -->
                        <li class="nav-item dropdown no-arrow d-sm-none">
                            <a class="nav-link dropdown-toggle" href="#" id="searchDropdown" role="button"
                                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <i class="fas fa-search fa-fw"></i>
                            </a>
                            <!-- Dropdown - Messages -->
                            <div class="dropdown-menu dropdown-menu-right p-3 shadow animated--grow-in"
                                aria-labelledby="searchDropdown">
                                <form class="form-inline mr-auto w-100 navbar-search">
                                    <div class="input-group">
                                        <input type="text" class="form-control bg-light border-0 small"
                                            placeholder="Search for..." aria-label="Search"
                                            aria-describedby="basic-addon2">
                                        <div class="input-group-append">
                                            <button class="btn btn-primary" type="button">
                                                <i class="fas fa-search fa-sm"></i>
                                            </button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </li>
                        <div class="topbar-divider d-none d-sm-block"></div>

                        <!-- Nav Item - User Information -->
                        <li class="nav-item dropdown no-arrow">
                            <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button"
                                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <span class="mr-3 d-none d-lg-inline text-gray-600 lg"><?php echo $compte; ?></span>
                                <i class="fas fa-user-tie fa-1x " style="color: black;"></i>
                            </a>
                            <!-- Dropdown - User Information -->
                            <div class="dropdown-menu dropdown-menu-right shadow animated--grow-in"
                                aria-labelledby="userDropdown">
                                <a class="dropdown-item" href="../menafify/profil.php">
                                    <i class="fas fa-user fa-sm fa-fw mr-2 text-gray-900"></i>
                                    Momba anao
                                </a>

                                <div class="dropdown-divider"></div>
                                <a class="dropdown-item" href="#" data-toggle="modal" data-target="#logoutModal">
                                    <i class="fas fa-sign-out-alt fa-sm fa-fw mr-2 text-gray-900"></i>
                                    Hiala
                                </a>
                            </div>
                        </li>

                    </ul>

                </nav>
                <!-- End of Topbar -->


                <div class="modal fade" id="logoutModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
                    aria-hidden="true">
                    <div class="modal-dialog" role="document">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="exampleModalLabel">Fanamafisana</h5>
                                <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">×</span>
                                </button>
                            </div>
                            <div class="modal-body">Tena hiala tokoa ve ianao ?</div>
                            <div class="modal-footer">
                                <button class="btn btn-danger" type="button" data-dismiss="modal">Tsia</button>
                                <a class="btn btn-success" href="../deconnecte.php">Eny</a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Begin Page Content -->
                <div class="container-fluid">

                    <!-- Page Heading -->
                    <div class="text-center ">

                        <img src="../image/MENAVAZANA.png" alt="" width="180px;" height="180px;">
                        <a href="ambaratonga.php" class="text-decoration-none">
                            <h1 class="mt-2 text-dark font-weight-bolder">MENAVAZANA</h1>
                        </a>
                        <h4 class="font-weight-bolder">Mandritra ny fanalana ity ambaratonga fahtelo ity, dia mibanjina
                            ireto zavatra telo lehibe ireto izy :
                        </h4>
                        <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#myModal">
                            Mahakasika
                        </button>
                    </div>
                    <div class="modal fade" id="myModal">
                        <div class="modal-dialog modal-dialog-scrollable modal-lg">
                            <div class="modal-content">

                                <!-- Modal Header -->
                                <div class="modal-header">
                                    <h4 class="modal-title font-weight-bolder text-dark">MENAVAZANA</h4>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>

                                <!-- Modal body -->
                                <div class="modal-body">
                                    <h3><i class="fas fa-circle-check"></i> Mahay manao sarindalàna sy sarintany</h3>
                                    <h3><i class="fas fa-circle-check"></i> Mahay mamantatra ireo kintana lehibe sy
                                        mampiasa izany eo amin'ny famantaran-dalana</h3>
                                    <h3><i class="fas fa-circle-check"></i> Mahay tombana : halavirana, haavo, lanja,...
                                    </h3>
                                    <h3><i class="fas fa-circle-check"></i> Mahalala momba ity orinasa iray
                                        (arapandaminana, teknika, fitantanana,..)</h3>
                                    <h3><i class="fas fa-circle-check"></i> Mahalala ny fomba fambolena, fiompiana
                                        iray(vary,kafe, jirofo, kisoa, bitro,...)</h3>
                                    <h3><i class="fas fa-circle-check"></i> Mahay manamboatra zavatra tsotsotra, simba
                                        amin'ny fitaovana iray</h3>
                                    <h3><i class="fas fa-circle-check"></i> Mahay miremby ary manamboatra izany ho
                                        sakafo sahaza ny sokajy</h3>
                                    <h3><i class="fas fa-circle-check"></i> Mahay mikarakara sakafo ara-pahasalamana
                                    </h3>
                                    <h3><i class="fas fa-circle-check"></i> Mahavita fizahantany irery ary manao tatitra
                                        momba izany ao amin'ny filankevitry ny Antoko (FKA) aloha, ary eo amin'ny Antoko
                                        avy eo.</h3>
                                    <h3><i class="fas fa-circle-check"></i> Manana andraikitra iray eo amin'ny asa
                                        famokarana ataon'ny sokajy</h3>
                                    <h3><i class="fas fa-circle-check"></i> Mahay karazandomano roa raha kely</h3>
                                    <h3><i class="fas fa-circle-check"></i> Mahavita 50 kilometatra ambitsikilety</h3>
                                    <h3><i class="fas fa-circle-check"></i> Mahay mitondra lakana, na mananika
                                        tendrombohitra</h3>
                                    <h3><i class="fas fa-circle-check"></i> Mahalala momba ny raok'andro tsotsotra</h3>
                                    <h3><i class="fas fa-circle-check"></i> Mahay mamonjy olona tradoza : safotra,
                                        torana, dabo andrano, lozam-pifamoivozana na herimbaratra</h3>
                                    <h3><i class="fas fa-circle-check"></i> Mahay manazava amin'ny hafa momba ny
                                        fikambanana</h3>
                                    <h3><i class="fas fa-circle-check"></i> Mahafantatra ny niandohan'ny skotisama</h3>
                                    <h3><i class="fas fa-circle-check"></i> Mahalala ny fombandrazana sy milaza ny
                                        heviny momba izany </h3>
                                    <h3><i class="fas fa-circle-check"></i> Mahafantatra ny olana mipetraka eo amin'ny
                                        mpiasa sy tantsaha mpamokatra</h3>
                                    <h3><i class="fas fa-circle-check"></i> Mahay manazava olana iraisam-pirenena iray :
                                        fanavakavaham-bolonkoditra, fandriampahalemana, fanjanahantany,...</h3>
                                    <h3><i class="fas fa-circle-check"></i> Mahay manaraka ny fiainam-pirenena</h3>
                                    <h3><i class="fas fa-circle-check"></i> Nahavaky boky iray ao amin'ny testamenta
                                        taloha ary manazava izany </h3>
                                    <h3><i class="fas fa-circle-check"></i> Efa nandray anjara teo amin'ny fitarihana
                                        fiarahamivavaka ao amin'ny antoko</h3>
                                    <h3><i class="fas fa-circle-check"></i> Mahalala mombamomba ireo antokompinoana misy
                                        eo amintsika </h3>
                                    <h3><i class="fas fa-circle-check"></i> Afaka manambara tsotsotra amin'ny namana
                                        izay tsapa momba ny famonjen'i Kristy</h3>

                                </div>

                                <!-- Modal footer -->
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-primary" data-bs-dismiss="modal">Hita</button>
                                </div>

                            </div>
                        </div>
                    </div>
                    <div class="progress-container">
                        <div class="d-flex p-2 fa-2x">
                            <div class="step active  mt-2">
                                <div class="circle">
                                    1
                                </div>

                            </div>
                            <div class="mt-2 ">
                                <p> - Manatanteraka ireo karazana asa voalahatra</p>
                            </div>
                        </div>
                        <div class="d-flex p-2 fa-2x">
                            <div class="step active mt-2">
                                <div class="circle">
                                    2
                                </div>

                            </div>
                            <div class="mt-2">
                                <p> - Manomana sy manamafy ny Talenta Tily</p>
                            </div>
                        </div>
                        <div class="d-flex p-2 fa-2x    ">
                            <div class="step active mt-2">
                                <div class="circle">
                                    3
                                </div>

                            </div>
                            <div class="mt-2 ">
                                <p> - Manomana ny fiakarany ho Mpiandalana</p>
                            </div>
                        </div>
                    </div>

                </div>


            </div>


        </div>

    </div>
    <a class="scroll-to-top rounded" href="#page-top">
        <i class="fas fa-angle-up"></i>
    </a>

    <script src="../vendor/jquery/jquery.min.js"></script>
    <script src="../vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

    <script src="../vendor/jquery-easing/jquery.easing.min.js"></script>

    <script src="../js/sb-admin-2.min.js"></script>

    <!-- Page level plugins -->
    <script src="../vendor/chart.js/Chart.min.js"></script>

    <!-- Page level custom scripts -->
    <script src="../js/demo/chart-area-demo.js"></script>
    <script src="../js/demo/chart-pie-demo.js"></script>

</body>

</html>