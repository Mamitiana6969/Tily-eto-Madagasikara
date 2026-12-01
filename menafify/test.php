<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Accueil - Carousel PHP</title>

    <!-- ✅ Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<style>
body{background-color: #f8f9fa;;}

</style>
<body>

    <div class="container">

        <h1 class="text-center mb-4">Menafify Analamanga Andrefana</h1>
        
<div class="text-center">
    <img src="image/mp.jpg" alt="" style="width: 120px;height: 120px;"">
        </div>
        <!-- ✅ Carousel -->
        <div id="carouselExample" class="carousel slide" data-bs-ride="carousel"  data-bs-interval="2000">

            <!-- Indicateurs -->
            <div class="carousel-indicators">
                <button type="button" data-bs-target="#carouselExample" data-bs-slide-to="0" class="active"></button>
                <button type="button" data-bs-target="#carouselExample" data-bs-slide-to="1"></button>
                <button type="button" data-bs-target="#carouselExample" data-bs-slide-to="2"></button>
            </div>

            <!-- Images -->
             <center>
<div class="carousel-inner shadow p-3  mt-2">

                <div class="carousel-item active">
                    <img src="image/a.jpg" class="d-block w-80" height="450">
                    <div class="carousel-caption d-none d-md-block">
                        <h5>Menafify</h5>
                        <p>282è IVATO SERANANA</p>
                        <a href="connex.php"><button class="btn btn-primary">Manomboka</button></a>
                    </div>
                </div>

                <div class="carousel-item">
                    <img src="image/b.jpg" class="d-block w-80" height="450">
                    <div class="carousel-caption d-none d-md-block">
                        <h5>Menafify</h5>
                        <p>282è IVATO SERANANA</p>
                         <a href="connex.php"><button class="btn btn-primary">Manomboka</button></a>
                    </div>
                </div>

                <div class="carousel-item">
                    <img src="image/c.jpg" class="d-block w-80" height="450">
                    <div class="carousel-caption d-none d-md-block">
                        <h5>Menafify</h5>
                        <p>282è IVATO SERANANA</p>
                         <a href="connex.php"><button class="btn btn-primary">Manomboka</button></a>
                    </div>
                </div>

            </div>
             </center>
            

            <!-- Boutons précédent / suivant -->
            <button class="carousel-control-prev" type="button" data-bs-target="#carouselExample" data-bs-slide="prev">
                <span class="carousel-control-prev-icon"></span>
            </button>

            <button class="carousel-control-next" type="button" data-bs-target="#carouselExample" data-bs-slide="next">
                <span class="carousel-control-next-icon"></span>
            </button>

        </div>

        <!-- Texte en dessous -->
        

    </div>

    <!-- ✅ Script Bootstrap -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>