<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>@yield('titre')</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="" name="keywords">
    <meta content="" name="description">

    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@100..900&family=Roboto:wght@400;500;700;900&display=swap" rel="stylesheet">

    <!-- Icon Font Stylesheet -->
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.15.4/css/all.css" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Libraries Stylesheet -->
    <link rel="stylesheet" href="assets/lib/animate/animate.min.css" />
    <link rel="stylesheet" href="assets/lib/lightbox/css/lightbox.min.css" />
    <link rel="stylesheet" href="assets/lib/owlcarousel/assets/owl.carousel.min.css" />

    <!-- Customized Bootstrap Stylesheet -->
    <link href="assets/css/bootstrap.min.css" rel="stylesheet">

    <!-- Template Stylesheet -->
    <link href="assets/css/style.css" rel="stylesheet">


</head>

<body>
    <!-- Spinner Start -->
    <div id="spinner"
        class="show bg-white position-fixed translate-middle w-100 vh-100 top-50 start-50 d-flex align-items-center justify-content-center">
        <div class="spinner-border text-primary" style="width: 3rem; height: 3rem;" role="status">
            <span class="sr-only">Loading...</span>
        </div>
    </div>
    <!-- Spinner End -->

    <!-- Topbar Start -->
    <div class="container-fluid topbar px-5 d-none d-lg-block">
        <div class="row gx-0 align-items-center">
            <div class="col-lg-8 text-center text-lg-start mb-2 mb-lg-0">
                <div class="d-flex flex-wrap">
                    <a href="#" class="text-white small me-4"><i class="fas fa-map-marker-alt text-white me-2"></i>Ce
                        situe à Misséssento</a>
                    <a href="tel:+2290160381016" class="text-white small me-4"><i
                            class="fas fa-phone-alt text-white me-2"></i>+229 0160381016</a>
                    <a href="mailto:hougnilab@gmail.com" class="text-white small me-0"><i
                            class="fas fa-envelope text-white me-2"></i>hougnilab@gmail.com
                    </a>
                </div>
            </div>
        </div>
    </div>
    <!-- Topbar End -->



    @yield('content')





    <!-- Footer Start -->
    <div class="container-fluid footer py-5">
        <div class="container py-5 border-start-0 border-end-0"
            style="border: 1px solid; border-color: rgb(255, 255, 255, 0.08);">
            <div class="row g-5">
                <div class="col-md-6 col-lg-6 col-xl-4">
                    <div class="footer-item">
                        <div style="display: flex;">
                            <a href="{{ route('site.index') }}" class="navbar-brand p-0">
                                <img src="assets/img/tr.png" alt="Hougni Lab" style="height: 20vh;">
                            </a>
                        </div>
                        <p class="mb-4">Hougni Lab est un laboratoire d'innovation numérique offrant des
                            services de
                            développement web, conception graphique, formation et solutions énergétiques.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-6 col-xl-2">
                    <div class="footer-item">
                        <h4 class="text-white mb-4">Liens rapides</h4>
                        <a href="{{ route('site.about') }}"><i class="fas fa-angle-right me-2"></i> À propos</a>
                        <a href="{{ route('site.contact') }}"><i class="fas fa-angle-right me-2"></i> Contactez-nous</a>
                        <a href="{{ route('site.services') }}"><i class="fas fa-angle-right me-2"></i> Services</a>
                    </div>
                </div>
                <div class="col-md-6 col-lg-6 col-xl-3">
                    <div class="footer-item">
                        <h4 class="text-white mb-4">Support</h4>
                        <a href="#"><i class="fas fa-angle-right me-2"></i> Politique de confidentialité</a>
                        <a href="#"><i class="fas fa-angle-right me-2"></i> Conditions générales</a>
                        <a href="#"><i class="fas fa-angle-right me-2"></i> Avertissement</a>
                        <a href="#"><i class="fas fa-angle-right me-2"></i> Support</a>
                        <a href="#"><i class="fas fa-angle-right me-2"></i> FAQ</a>
                        <a href="#"><i class="fas fa-angle-right me-2"></i> Aide</a>
                    </div>
                </div>
                <div class="col-md-6 col-lg-6 col-xl-3">
                    <div class="footer-item">
                        <h4 class="text-white mb-4">Coordonnées</h4>
                        <div class="d-flex align-items-center mb-3">
                            <i class="fas fa-map-marker-alt text-primary me-3"></i>
                            <p class="text-white mb-0">Abomey-Calavi Misséssinto</p>
                        </div>
                        <div class="d-flex align-items-center mb-3">
                            <i class="fas fa-envelope text-primary me-3"></i>
                            <p class="text-white mb-0">hougnilab@gmail.com</p>
                        </div>
                        <div class="d-flex align-items-center mb-3">
                            <i class="fa fa-phone-alt text-primary me-3"></i>
                            <p class="text-white mb-0">+229 0160381016</p>
                        </div>
                        <div class="d-flex">
                            <a class="btn btn-primary btn-sm-square rounded-circle me-3"
                                href="https://web.facebook.com/profile.php?id=61559624457328"><i
                                    class="fab fa-facebook-f text-white"></i></a>
                            <a class="btn btn-primary btn-sm-square rounded-circle me-3" href="#"><i
                                    class="fab fa-instagram text-white"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer End -->

    <!-- Copyright Start -->
    <div class="container-fluid copyright py-4">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6 text-center text-md-start mb-md-0">
                    <span class="text-body"><a href="#" class="border-bottom text-white"><i
                                class="fas fa-copyright text-light me-2"></i>Hougni Lab</a>, Tous droits
                        réservés.</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Copyright End -->


    <!-- Back to Top -->
    <a href="#" class="btn btn-primary btn-lg-square rounded-circle back-to-top"><i class="fa fa-arrow-up"></i></a>

    <!-- Carousel End -->
    <!-- Navbar & Hero End -->

    <!-- Le reste de votre contenu ici -->

    <!-- JavaScript Libraries -->
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.4/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="assets/lib/wow/wow.min.js"></script>
    <script src="assets/lib/easing/easing.min.js"></script>
    <script src="assets/lib/waypoints/waypoints.min.js"></script>
    <script src="assets/lib/counterup/counterup.min.js"></script>
    <script src="assets/lib/lightbox/js/lightbox.min.js"></script>
    <script src="assets/lib/owlcarousel/owl.carousel.min.js"></script>
    
    <!-- Template Javascript -->
    <script src="assets/js/main.js"></script>
    <!-- Script pour vérifier le chargement -->
</body>

</html>