<?php
session_start();
require_once('../bdd.php');
$sql1 = ("SELECT * FROM fotasa_2026  ");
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

    <title>Menafify</title>
    <link rel="icon" type="image/x-icon" href="../image/mp.jpg" />
    <!-- Custom fonts for this template-->
    <link href="../fontawesome/css/all.min.css" rel="stylesheet" type="text/css">
    <link
        href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i"
        rel="stylesheet">

    <!-- Custom styles for this template-->
    <link href="../css/sb-admin-2.min.css" rel="stylesheet">

</head>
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

/* .step {
    display: inline-block;
    width: 30px;
    height: 30px;
    line-height: 30px;
    text-align: center;
    border-radius: 50%;
    background: #8B4513;
    color: white;
    font-weight: bold;
} */

.progress-container {
    display: flex;
    justify-content: space-between;
    align-items: center;
    position: relative;
    width: 80%;
    margin: 40px auto;
}

.progress-container::before {
    content: '';
    position: absolute;
    top: 25px;
    left: 0;
    width: 100%;
    height: 4px;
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

.step.active .circle {
    background: rgb(140, 0, 11);


}
</style>

<body id="page-top">

    <!-- Page Wrapper -->
    <div id="wrapper">

        <!-- Sidebar -->
        <ul class="navbar-nav  sidebar sidebar-dark accordion p-2" id="accordionSidebar"
            style="background-color: rgb(140, 0, 11);">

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

            <div class="card border-left-success shadow text-center mt-2 hover-effect-sampana"
                style="border-radius: 10px;">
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
            <div class="card border-left-danger shadow text-center mt-2" style="border-radius: 10px; ">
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
                <div class="container-fluid row">

                    <!-- Page Heading -->
                    <div class="col-sm-3 col-md-6">
                        <div style="display: flex;">
                            <div class="step active mb-2">
                                <div class="circle">
                                    1
                                </div>

                            </div>
                            <div class="mt-2 p-1">
                                <p> - Asa fitoriana ny FILAZANTSARA</p>
                            </div>
                        </div>
                        <div style="display: flex;">
                            <div class="step active mb-2">
                                <div class="circle">
                                    2
                                </div>

                            </div>
                            <div class="mt-2 p-1">
                                <p> - Fampiharana ny ambaratonga Menafify</p>
                            </div>
                        </div>
                        <div style="display: flex;">
                            <div class="step active mb-2">
                                <div class="circle">
                                    3
                                </div>

                            </div>
                            <div class="mt-2 p-1">
                                <p> - Fisindana an-tsaha (lasy,foaran'ny tetikasa)</p>
                            </div>
                        </div>
                        <div style="display: flex;">
                            <div class="step active mb-2">
                                <div class="circle">
                                    4
                                </div>

                            </div>
                            <div class="mt-2 p-1">
                                <p> - Fizahan-tany</p>
                            </div>
                        </div>
                        <div style="display: flex;">
                            <div class="step active mb-2">
                                <div class="circle">
                                    5
                                </div>

                            </div>
                            <div class="mt-2 p-1">
                                <p> - Fitsidihana Orinasa</p>
                            </div>
                        </div>
                        <div style="display: flex;">
                            <div class="step active mb-2">
                                <div class="circle">
                                    6
                                </div>

                            </div>
                            <div class="mt-2 p-1">
                                <p> - Ketrika Menafify</p>
                            </div>
                        </div>
                        <div style="display: flex;">
                            <div class="step active mb-2">
                                <div class="circle">
                                    7
                                </div>

                            </div>
                            <div class="mt-2 p-1">
                                <p> - Fitradrahana sy Fanolorana talenta</p>
                            </div>
                        </div>
                        <div style="display: flex;">
                            <div class="step active mb-2">
                                <div class="circle">
                                    8
                                </div>

                            </div>
                            <div class="mt-2 p-1">
                                <p> - Fandalinana ireo kolotsaina Malagasy</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-3 col-md-6">
                        <div style="display: flex;">
                            <div class="step active mb-2">
                                <div class="circle">
                                    9
                                </div>

                            </div>
                            <div class="mt-2 p-1">
                                <p> - ATRIK'ASA SAMIHAFA (fahasalamana, ny fahadiovana, ...)</p>
                            </div>
                        </div>
                        <div style="display: flex;">
                            <div class="step active mb-2">
                                <div class="circle">
                                    10
                                </div>

                            </div>
                            <div class="mt-2 p-1">
                                <p> - TETIK'ASA (lavitr'ezaka sy fohy ezaka)</p>
                            </div>
                        </div>
                        <div style="display: flex;">
                            <div class="step active mb-2">
                                <div class="circle">
                                    11
                                </div>

                            </div>
                            <div class="mt-2 p-1">
                                <p> - ASA FIROTSAHANA EO AMIN'NY FIARAHA-MONINA</p>
                            </div>
                        </div>
                        <div style="display: flex;">
                            <div class="step active mb-2">
                                <div class="circle">
                                    12
                                </div>

                            </div>
                            <div class="mt-2 p-1">
                                <p> - FANAOVANA FANATANJAHAN-TENA</p>
                            </div>
                        </div>
                        <div style="display: flex;">
                            <div class="step active mb-2">
                                <div class="circle">
                                    13
                                </div>

                            </div>
                            <div class="mt-2 p-1">
                                <p> - FIKARAKARANA FETY SY LANONANA </p>
                            </div>
                        </div>
                        <div style="display: flex;">
                            <div class="step active mb-2">
                                <div class="circle">
                                    14
                                </div>

                            </div>
                            <div class="mt-2 p-1">
                                <p> - FIRAHALAHIANA MENAFIFY (Fiaraha-mifaly sy fiaraha-misakafo)</p>
                            </div>
                        </div>
                        <div style="display: flex;">
                            <div class="step active mb-2">
                                <div class="circle">
                                    15
                                </div>

                            </div>
                            <div class="mt-2 p-1">
                                <p> - FIVORIANA MOMBA NY VONTADY MENAFIFY</p>
                            </div>
                        </div>
                        <div style="display: flex;">
                            <div class="step active mb-2">
                                <div class="circle">
                                    16
                                </div>

                            </div>
                            <div class="mt-2 p-1">
                                <p> - FIARAHA-MIASA AMIN'NY SAMPANA NA FIKAMBANANA HAFA (Mpiara-miombon‟antoka na
                                    mpanohana).</p>
                            </div>
                        </div>
                    </div>

                </div>





                <!-- <h1>Manomana ny Menafify amin'ny asa fivelomana
                        na fanampim-pivelomana (formation Préprofessionnelle),</h1>
                    <h1>Mampivelatra ny fahafaha-mamoron-javatra ho entimanatsara
                        ny fiainana (initiatives et créativités),</h1>
                    <h1>Mirotsaka amin'ny famokarana sy fanatsarana ny
                        fiaraha-monina (insertion sociale),</h1>
                    <h1>Manomana feno ny tsirairay amin‟ny fiainampianakaviana</h1>
                    <h1>Manome sehatra bebe kokoa hatrany ny tsirairay ho tena Kristiana mijoro sy ho fitaovana
                        hampandrosoana ny Fiangonana.(Vie chrétienne – Mission)</h1> -->
            </div>
            <!-- End of Main Content -->

            <!-- Footer -->
            <!-- <footer class="sticky-footer bg-white">
                    <div class="container my-auto">
                        <div class="copyright text-center my-auto">
                            <span>Copyright &copy; Your Website 2021</span>
                        </div>
                    </div>
                </footer> -->
            <!-- End of Footer -->

        </div>
        <!-- End of Content Wrapper -->

    </div>
    <!-- End of Page Wrapper -->

    <!-- Scroll to Top Button-->
    <a class="scroll-to-top rounded" href="#page-top">
        <i class="fas fa-angle-up"></i>
    </a>

    <!-- Logout Modal-->


    <!-- Bootstrap core JavaScript-->
    <script src="../vendor/jquery/jquery.min.js"></script>
    <script src="../vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

    <!-- Core plugin JavaScript-->
    <script src="../vendor/jquery-easing/jquery.easing.min.js"></script>

    <!-- Custom scripts for all pages-->
    <script src="../js/sb-admin-2.min.js"></script>

    <!-- Page level plugins -->
    <script src="../vendor/chart.js/Chart.min.js"></script>

    <!-- Page level custom scripts -->
    <script src="../js/demo/chart-area-demo.js"></script>
    <script src="../js/demo/chart-pie-demo.js"></script>

</body>

</html>