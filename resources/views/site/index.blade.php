@extends('site.layouts.app')
@section('titre')
Accueil - Hougni Lab
@endsection
@section('content')

    <style>
        .topbar {
            background-color: #1a3a3a;
            border: 1px solid rgba(255, 255, 255, 0.08);
        }

        .feature-item {
            border-radius: 15px;
            transition: transform 0.3s, box-shadow 0.3s;
            border: 1px solid rgba(0, 0, 0, 0.1);
        }

        .feature-item:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
        }

        .feature-icon {
            display: inline-block;
            border-radius: 50%;
            background-color: rgba(13, 110, 253, 0.1);
        }

        .feature-item {
            transition: transform 0.3s, box-shadow 0.3s;
        }

        .feature-item:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1) !important;
        }

        .feature-icon {
            display: inline-block;
            border-radius: 50%;
            background-color: rgba(13, 110, 253, 0.1);
        }

        .text-purple {
            color: #6f42c1 !important;
        }

        .feature-icon .text-success {
            background-color: rgba(25, 135, 84, 0.1);
        }

        .feature-icon .text-info {
            background-color: rgba(13, 202, 240, 0.1);
        }

        .feature-icon .text-warning {
            background-color: rgba(255, 193, 7, 0.1);
        }

        .feature-icon .text-danger {
            background-color: rgba(220, 53, 69, 0.1);
        }

        .feature-icon .text-purple {
            background-color: rgba(111, 66, 193, 0.1);
        }

        .feature-item {
            border-radius: 15px;
            transition: transform 0.3s, box-shadow 0.3s;
            border: 1px solid rgba(0, 0, 0, 0.1);
            height: 100%;
        }

        .feature-item:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
        }

        .feature-icon {
            display: inline-block;
            border-radius: 50%;
            background-color: rgba(13, 110, 253, 0.1);
        }

        .formation-section {
            padding: 80px 0;
        }

        .formation-card {
            border-radius: 15px;
            transition: transform 0.3s, box-shadow 0.3s;
            border: 1px solid rgba(0, 0, 0, 0.1);
            height: 100%;
        }

        .formation-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.1) !important;
        }

        .formation-icon {
            display: inline-block;
            border-radius: 50%;
            background-color: rgba(13, 110, 253, 0.1);
            width: 90px;
            height: 90px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
        }

        .text-purple {
            color: #6f42c1 !important;
        }

        .text-orange {
            color: #fd7e14 !important;
        }

        .text-teal {
            color: #20c997 !important;
        }

        .btn-primary {
            transition: all 0.3s;
        }

        .btn-primary:hover {
            transform: scale(1.05);
        }

        .hero-title {
            font-weight: 700;
            color: #212529;
        }

        .section-title {
            position: relative;
            display: inline-block;
            padding-bottom: 10px;
        }

        .section-title::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 80px;
            height: 3px;
            background: #0d6efd;
        }

        .container {
            max-width: 1000px;
            margin: 0 auto;
        }

        .header {
            text-align: center;
            margin-bottom: 40px;
            padding: 30px;
            background: white;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
        }

        .header h1 {
            color: #1a3a3a;
            font-weight: 700;
            margin-bottom: 15px;
        }

        .header p {
            color: #6c757d;
            font-size: 1.1rem;
        }

        .example-card {
            background: white;
            border-radius: 15px;
            padding: 30px;
            margin-bottom: 30px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
        }

        .example-title {
            color: #1a3a3a;
            border-bottom: 2px solid #0d6efd;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }

        /* Styles pour le price-level */

        .price-level {
            display: flex;
            flex-direction: column;
            align-items: center;
            margin: 15px 0;
            padding: 15px;
            background: linear-gradient(135deg, #ffffff 0%, #f8f9fa 100%);
            border-radius: 12px;
            border: 1px solid #e0e0e0;
            transition: all 0.3s ease;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
        }

        .price-level:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
            border-color: green;
        }

        .price-tag {
            background: linear-gradient(135deg, #1a3a3a 0%, #2d5f5f 100%);
            color: white;
            border-radius: 20px;
            padding: 10px 20px;
            font-weight: 600;
            font-size: 1rem;
            display: inline-block;
            margin-bottom: 10px;
            box-shadow: 0 4px 8px rgba(26, 58, 58, 0.2);
        }

        .duration-badge {
            background: linear-gradient(135deg, #1a3a3a 0%, green 100%);
            color: white;
            border-radius: 15px;
            padding: 5px 15px;
            font-size: 0.85rem;
            font-weight: 500;
            box-shadow: 0 3px 6px rgba(13, 110, 253, 0.2);
        }

        /* Responsive */

        @media (max-width: 768px) {
            .price-level {
                padding: 12px;
            }

            .price-tag {
                font-size: 0.9rem;
                padding: 8px 16px;
            }

            .duration-badge {
                font-size: 0.8rem;
                padding: 4px 12px;
            }
        }

        .code-container {
            background: #2d2d2d;
            color: #f8f9fa;
            border-radius: 10px;
            padding: 20px;
            margin-top: 20px;
            overflow-x: auto;
            font-family: 'Courier New', monospace;
        }

        .code-comment {
            color: #6c757d;
            font-style: italic;
        }

        .css-selector {
            color: #ff7b72;
        }

        .css-bracket {
            color: #ffa657;
        }

        .css-property {
            color: #79c0ff;
        }

        .css-value {
            color: #a5d6ff;
        }
    </style>


<!-- Navbar & Hero Start -->
<div class="container-fluid position-relative p-0">
    @include('site.layouts.navigation')

    <!-- Carousel Start -->
    <div class="header-carousel owl-carousel">
        <div class="header-carousel-item">
            <img src="assets/img/carousel-1.jpg" class="img-fluid w-100" alt="Image">
            <div class="carousel-caption">
                <div class="container">
                    <div class="row g-5">
                        <div class="col-12 animated fadeInUp">
                            <div class="text-center">
                                <h4 class="text-primary text-uppercase fw-bold mb-4">Bienvenue à Hougni Lab</h4>
                                <h1 class="display-4 text-uppercase text-white mb-4">Créez, apprenez, innovez.
                                    Rejoignez la révolution technologie avec Hougni Lab.
                                </h1>
                                <p class="mb-5 fs-5">Le laboratoire du numérique:
                                    De la conception à l'innovation, notre expertise éclaire votre avenir.
                                </p>
                                <div class="d-flex align-items-center justify-content-center">
                                    <h2 class="text-white me-2">Abonnez-vous:</h2>
                                    <div class="d-flex justify-content-end ms-2">
                                        <a class="btn btn-md-square btn-light rounded-circle me-2"
                                            href="https://web.facebook.com/profile.php?id=61559624457328"><i
                                                class="fab fa-facebook-f"></i></a>
                                        <a class="btn btn-md-square btn-light rounded-circle mx-2" href=""><i
                                                class="fab fa-instagram"></i></a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="header-carousel-item">
            <img src="assets/img/carousel-2.jpg" class="img-fluid w-100" alt="Image">
            <div class="carousel-caption">
                <div class="container">
                    <div class="row g-5">
                        <div class="col-12 animated fadeInUp">
                            <div class="text-center">
                                <h4 class="text-primary text-uppercase fw-bold mb-4">Bienvenue à Hougni lab</h4>
                                <h1 class="display-4 text-uppercase text-white mb-4">Créez, apprenez, innovez.
                                    Rejoignez la révolution technologie avec Hougni Lab.</h1>
                                <p class="mb-5 fs-5">Le laboratoire du numérique:
                                    De la conception à l'innovation, notre expertise éclaire votre avenir.
                                </p>
                                <div class="d-flex align-items-center justify-content-center">
                                    <h2 class="text-white me-2">Abonnez-vous:</h2>
                                    <div class="d-flex justify-content-end ms-2">
                                        <a class="btn btn-md-square btn-light rounded-circle me-2"
                                            href="https://web.facebook.com/profile.php?id=61559624457328"><i
                                                class="fab fa-facebook-f"></i></a>
                                        <a class="btn btn-md-square btn-light rounded-circle mx-2" href=""><i
                                                class="fab fa-instagram"></i></a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<br>

<!-- Carousel End -->
<!-- Navbar & Hero End -->


<!-- Nos visions Start -->
<div class="container-fluid feature pb-5">
    <div class="text-center mx-auto pb-5 wow fadeInUp" data-wow-delay="0.2s" style="max-width: 800px;">
        <h4 class="text-primary">Nos Visions</h4>
        <h1 class="display-5 mb-4">Favoriser l’innovation, connecter les entreprises et façonner l’avenir
            numérique.</h1>
        <p class="mb-0">
            Chez Hougni Lab, nous croyons en la technologie comme moteur de transformation.
            Notre vision est de créer des solutions intelligentes qui rapprochent les personnes,
            les idées et les opportunités, afin de stimuler la croissance et de bâtir un écosystème numérique
            durable.
        </p>
    </div>
    <div class="row g-4">
        <!-- Global Management -->
        <div class="col-md-6 col-lg-6 col-xl-3 wow fadeInUp" data-wow-delay="0.2s">
            <div class="feature-item p-4 h-100 d-flex flex-column">
                <div class="feature-icon p-4 mb-4 text-center">
                    <i class="fas fa-chart-line fa-4x text-primary"></i>
                </div>
                <h4 class="text-center">Gestion Globale</h4>
                <p class="mb-4 flex-grow-1">
                    Nous offrons des solutions innovantes de gestion informatique
                    qui aident les organisations à optimiser leurs processus,
                    améliorer leurs performances et rester compétitives dans un marché numérique mondial.
                </p>
                <div class="text-center mt-auto">
                    <a class="btn btn-primary rounded-pill py-2 px-4" href="{{ route('site.about') }}#global">Voir plus</a>
                </div>
            </div>
        </div>
        <!-- Corporate Banking -->
        <div class="col-md-6 col-lg-6 col-xl-3 wow fadeInUp" data-wow-delay="0.4s">
            <div class="feature-item p-4 h-100 d-flex flex-column">
                <div class="feature-icon p-4 mb-4 text-center">
                    <i class="fas fa-university fa-4x text-primary"></i>
                </div>
                <h4 class="text-center">Services Financiers</h4>
                <p class="mb-4 flex-grow-1">
                    Grâce à des plateformes numériques sécurisées,
                    nous accompagnons les institutions financières et les entreprises
                    dans la modernisation de leurs services, en garantissant efficacité, transparence et
                    confiance.
                </p>
                <div class="text-center mt-auto">
                    <a class="btn btn-primary rounded-pill py-2 px-4" href="{{ route('site.about') }}#bank">Voir plus</a>
                </div>
            </div>
        </div>
        <!-- Asset Management -->
        <div class="col-md-6 col-lg-6 col-xl-3 wow fadeInUp" data-wow-delay="0.6s">
            <div class="feature-item p-4 h-100 d-flex flex-column">
                <div class="feature-icon p-4 mb-4 text-center">
                    <i class="fas fa-file-alt fa-4x text-primary"></i>
                </div>
                <h4 class="text-center">Gestion des Actifs</h4>
                <p class="mb-4 flex-grow-1">
                    Nous développons des outils numériques pour une gestion efficace des actifs,
                    permettant aux entreprises de suivre, sécuriser et valoriser
                    leurs ressources technologiques et financières.
                </p>
                <div class="text-center mt-auto">
                    <a class="btn btn-primary rounded-pill py-2 px-4" href="{{ route('site.about') }}#asset">Voir plus</a>
                </div>
            </div>
        </div>
        <!-- Investment & Innovation -->
        <div class="col-md-6 col-lg-6 col-xl-3 wow fadeInUp" data-wow-delay="0.8s">
            <div class="feature-item p-4 h-100 d-flex flex-column">
                <div class="feature-icon p-4 mb-4 text-center">
                    <i class="fas fa-hand-holding-usd fa-4x text-primary"></i>
                </div>
                <h4 class="text-center">Investissement & Innovation</h4>
                <p class="mb-4 flex-grow-1">
                    Nous soutenons les startups et les entreprises en leur offrant une expertise technologique
                    qui favorise l'innovation, sécurise les investissements
                    et développe des solutions numériques évolutives pour l'avenir.
                </p>
                <div class="text-center mt-auto">
                    <a class="btn btn-primary rounded-pill py-2 px-4" href="{{ route('site.about') }}#innovation">Voir plus</a>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Nos visions End -->


<!-- Nos services Start -->
<div class="container-fluid offer-section pb-5">
    <div class="text-center mx-auto pb-5 wow fadeInUp" data-wow-delay="0.2s" style="max-width: 800px;">
        <h4 class="text-primary">Nos Services</h4>
        <h1 class="display-5 mb-4">Des solutions complètes pour votre transformation numérique</h1>
        <p class="mb-0">
            Chez Hougni Lab, nous proposons une gamme complète de services technologiques pour répondre
            à tous vos besoins numériques, de la conception web aux solutions énergétiques durables.
        </p>
    </div>
    <div class="row g-4">
        <!-- Conception Web & Mobile -->
        <div class="col-md-6 col-lg-4 wow fadeInUp" data-wow-delay="0.2s">
            <div class="feature-item p-4 text-center">
                <div class="feature-icon p-4 mb-4">
                    <i class="fas fa-laptop-code fa-4x text-primary"></i>
                </div>
                <h4>Conception Web & Mobile</h4>
                <p class="mb-4">
                    Sites modernes et applications mobiles sur mesure pour entreprises,
                    particuliers et institutions avec une expérience utilisateur optimale.
                </p>
                <a class="btn btn-primary rounded-pill py-2 px-4" href="{{ route('site.about') }}#conception">Voir plus</a>
            </div>
        </div>

        <!-- Design Graphique -->
        <div class="col-md-6 col-lg-4 wow fadeInUp" data-wow-delay="0.4s">
            <div class="feature-item p-4 text-center">
                <div class="feature-icon p-4 mb-4">
                    <i class="fas fa-paint-brush fa-4x text-primary"></i>
                </div>
                <h4>Design Graphique</h4>
                <p class="mb-4">
                    Identité visuelle professionnelle avec logos, flyers, affiches et supports
                    de communication percutants pour valoriser votre image.
                </p>
                <a class="btn btn-primary rounded-pill py-2 px-4" href="{{ route('site.about') }}#design">Voir plus</a>
            </div>
        </div>

        <!-- Maintenance Informatique -->
        <div class="col-md-6 col-lg-4 wow fadeInUp" data-wow-delay="0.6s">
            <div class="feature-item p-4 text-center">
                <div class="feature-icon p-4 mb-4">
                    <i class="fas fa-tools fa-4x text-primary"></i>
                </div>
                <h4>Maintenance Informatique</h4>
                <p class="mb-4">
                    Réparation, optimisation et entretien de vos équipements informatiques
                    et cellulaires pour une performance durable.
                </p>
                <a class="btn btn-primary rounded-pill py-2 px-4" href="{{ route('site.about') }}#maintenance">Voir plus</a>
            </div>
        </div>

        <!-- Solutions Énergétiques -->
        <div class="col-md-6 col-lg-4 wow fadeInUp" data-wow-delay="0.8s">
            <div class="feature-item p-4 text-center">
                <div class="feature-icon p-4 mb-4">
                    <i class="fas fa-solar-panel fa-4x text-primary"></i>
                </div>
                <h4>Solutions Énergétiques</h4>
                <p class="mb-4">
                    Installation électrique sécurisée et solutions solaires durables
                    pour une énergie propre et économique.
                </p>
                <a class="btn btn-primary rounded-pill py-2 px-4" href="{{ route('site.about') }}#solution">Voir plus</a>
            </div>
        </div>

        <!-- Formations -->
        <div class="col-md-6 col-lg-4 wow fadeInUp" data-wow-delay="1.0s">
            <div class="feature-item p-4 text-center">
                <div class="feature-icon p-4 mb-4">
                    <i class="fas fa-graduation-cap fa-4x text-primary"></i>
                </div>
                <h4>Formations</h4>
                <p class="mb-4">
                    Programmes adaptés en informatique, graphisme, électronique et électricité
                    pour développer des compétences pratiques.
                </p>
                <a class="btn btn-primary rounded-pill py-2 px-4" href="{{ route('site.about') }}#formation">Voir plus</a>
            </div>
        </div>

        <!-- Systèmes Embarqués -->
        <div class="col-md-6 col-lg-4 wow fadeInUp" data-wow-delay="1.2s">
            <div class="feature-item p-4 text-center">
                <div class="feature-icon p-4 mb-4">
                    <i class="fas fa-microchip fa-4x text-primary"></i>
                </div>
                <h4>Systèmes Embarqués</h4>
                <p class="mb-4">
                    Conception de solutions innovantes avec microcontrôleurs et programmation
                    Arduino pour l'automatisation électronique.
                </p>
                <a class="btn btn-primary rounded-pill py-2 px-4" href="{{ route('site.about') }}#système">Voir plus</a>
            </div>
        </div>

        <!-- Sécurité & Surveillance -->
        <div class="col-md-6 col-lg-4 wow fadeInUp" data-wow-delay="1.4s">
            <div class="feature-item p-4 text-center">
                <div class="feature-icon p-4 mb-4">
                    <i class="fas fa-camera fa-4x text-primary"></i>
                </div>
                <h4>Sécurité & Surveillance</h4>
                <p class="mb-4">
                    Installation de systèmes de vidéosurveillance et contrôleurs d'accès
                    performants pour sécuriser vos biens.
                </p>
                <a class="btn btn-primary rounded-pill py-2 px-4" href="{{ route('site.about') }}#sécurité">Voir plus</a>
            </div>
        </div>

        <!-- Vente d'Équipements -->
        <div class="col-md-6 col-lg-4 wow fadeInUp" data-wow-delay="1.6s">
            <div class="feature-item p-4 text-center">
                <div class="feature-icon p-4 mb-4">
                    <i class="fas fa-desktop fa-4x text-primary"></i>
                </div>
                <h4>Vente d'Équipements</h4>
                <p class="mb-4">
                    Matériels informatiques et électriques de qualité à prix compétitifs
                    pour répondre à tous vos besoins techniques.
                </p>
                <a class="btn btn-primary rounded-pill py-2 px-4" href="{{ route('site.about') }}#vente">Voir plus</a>
            </div>
        </div>
    </div>

</div>
<!-- Nos services End -->

<!-- Nos formations Start -->
<section class="formation-section">
    <div class="container">
        <div class="text-center mx-auto pb-5" style="max-width: 800px;">
            <h4 class="text-primary">Nos Formations</h4>
            <h1 class="hero-title display-5 mb-4">Développez Vos Compétences avec Nos Formations Complètes</h1>
            <p class="mb-0 lead">
                Que vous soyez débutant ou que vous souhaitiez vous perfectionner, nos formations professionnelles
                vous offrent les outils nécessaires pour réussir dans les métiers du numérique et de la technologie.
            </p>
        </div>

        <div class="row g-4">
            <!-- Conception de site Web et applications mobile -->
            <div class="col-md-6 col-lg-4">
                <div class="formation-card p-4 h-100 d-flex flex-column text-center">
                    <div class="formation-icon">
                        <i class="fas fa-laptop-code fa-3x text-primary"></i>
                    </div>
                    <h4 class="mb-3">Conception de Sites Web et Applications Mobile</h4>
                    <div class="pricing-section mb-4 text-center">
                        <div class="d-flex flex-column flex-md-row justify-content-center align-items-center gap-3">
                            <div class="price-level">
                                <span class="price-tag">Niveau débutant: 210.000 FCFA</span>
                                <span class="duration-badge">12 mois</span>
                            </div>
                            <div class="price-level">
                                <span class="price-tag">Niveau avancé: 180.000 FCFA</span>
                                <span class="duration-badge">9 mois</span>
                            </div>
                        </div>
                    </div>
                    <p class="flex-grow-1">
                        Apprenez à créer des sites web modernes et des applications mobiles performantes
                        avec les dernières technologies du marché. Maîtrisez HTML, CSS, JavaScript, React et React
                        Native.
                    </p>
                    <div class="mt-auto">
                        <a class="btn btn-primary rounded-pill py-2 px-4" href="{{ route('site.about') }}#application">En savoir
                            plus</a>
                    </div>
                </div>
            </div>

            <!-- Maintenance cellulaire -->
            <div class="col-md-6 col-lg-4">
                <div class="formation-card p-4 h-100 d-flex flex-column text-center">
                    <div class="formation-icon">
                        <i class="fas fa-mobile-alt fa-3x text-success"></i>
                    </div>
                    <h4 class="mb-3">Maintenance Cellulaire</h4><br>
                    <div class="pricing-section mb-4 text-center">
                        <div class="d-flex justify-content-center">
                            <div class="price-level">
                                <span class="price-tag">Standard: 160.000 FCFA</span>
                                <span class="duration-badge">27 mois</span>
                            </div>
                        </div>
                    </div><br>
                    <p class="flex-grow-1">
                        Formation complète en réparation de smartphones et tablettes. Apprenez le dépannage,
                        le remplacement d'écrans, de batteries et autres composants sur différentes marques.
                    </p>
                    <div class="mt-auto">
                        <a class="btn btn-primary rounded-pill py-2 px-4" href="{{ route('site.about') }}#cellulaire">En savoir plus</a>
                    </div>
                </div>
            </div>

            <!-- Graphisme -->
            <div class="col-md-6 col-lg-4">
                <div class="formation-card p-4 h-100 d-flex flex-column text-center">
                    <div class="formation-icon">
                        <i class="fas fa-paint-brush fa-3x text-danger"></i>
                    </div>
                    <h4 class="mb-3">Graphisme</h4><br>
                    <div class="pricing-section mb-4 text-center">
                        <div class="d-flex justify-content-center">
                            <div class="price-level">
                                <span class="price-tag">Standard: 160.000 FCFA</span>
                                <span class="duration-badge">6 mois</span>
                            </div>
                        </div>
                    </div><br>
                    <p class="flex-grow-1">
                        Développez vos compétences en design graphique avec Photoshop, Illustrator et InDesign.
                        Créez des logos, affiches, interfaces utilisateur et supports de communication percutants.
                    </p>
                    <div class="mt-auto">
                        <a class="btn btn-primary rounded-pill py-2 px-4" href="{{ route('site.about') }}#graphisme">En savoir
                            plus</a>
                    </div>
                </div>
            </div>

            <!-- Installation de caméra de surveillance et contrôle d'accès -->
            <div class="col-md-6 col-lg-4">
                <div class="formation-card p-4 h-100 d-flex flex-column text-center">
                    <div class="formation-icon">
                        <i class="fas fa-camera fa-3x text-purple"></i>
                    </div>
                    <h4 class="mb-3">Installation de Caméras & Contrôle d'Accès</h4>
                    <div class="pricing-section mb-4 text-center">
                        <div class="d-flex justify-content-center">
                            <div class="price-level">
                                <span class="price-tag">Standard: 160.000 FCFA</span>
                                <span class="duration-badge">6 mois</span>
                            </div>
                        </div>
                    </div>
                    <p class="flex-grow-1">
                        Apprenez à installer et configurer des systèmes de vidéosurveillance et de contrôle d'accès.
                        Maîtrisez les technologies IP, analogiques et les systèmes de gestion centralisée.
                    </p>
                    <div class="mt-auto">
                        <a class="btn btn-primary rounded-pill py-2 px-4" href="{{ route('site.about') }}#installation">En savoir
                            plus</a>
                    </div>
                </div>
            </div>

            <!-- Secrétaire informatique -->
            <div class="col-md-6 col-lg-4">
                <div class="formation-card p-4 h-100 d-flex flex-column text-center">
                    <div class="formation-icon">
                        <i class="fas fa-desktop fa-3x text-info"></i>
                    </div>
                    <h4 class="mb-3">Secrétariat Informatique</h4>
                    <div class="pricing-section mb-4 text-center">
                        <div class="d-flex justify-content-center">
                            <div class="price-level">
                                <span class="price-tag">Standard: 100.000 FCFA</span>
                                <span class="duration-badge">4 mois</span>
                            </div>
                        </div>
                    </div>
                    <p class="flex-grow-1">
                        Formation polyvalente alliant bureautique (Word, Excel, PowerPoint) et compétences
                        administratives.
                        Devenez un assistant(e) efficace dans un environnement numérique.
                    </p>
                    <div class="mt-auto">
                        <a class="btn btn-primary rounded-pill py-2 px-4" href="{{ route('site.about') }}#sécrétaire">En savoir
                            plus</a>
                    </div>
                </div>
            </div>

            <!-- Électricien bâtiment courant fort et faible -->
            <div class="col-md-6 col-lg-4">
                <div class="formation-card p-4 h-100 d-flex flex-column text-center">
                    <div class="formation-icon">
                        <i class="fas fa-bolt fa-3x text-warning"></i>
                    </div>
                    <h4 class="mb-3">Électricien Bâtiment & Panneaux Solaires</h4>
                    <div class="pricing-section mb-4 text-center">
                        <div class="d-flex justify-content-center">
                            <div class="price-level">
                                <span class="price-tag">Standard: 180.000 FCFA</span>
                                <span class="duration-badge">9 mois</span>
                            </div>
                        </div>
                    </div>
                    <p class="flex-grow-1">
                        Formation complète en électricité du bâtiment (courant fort et faible) et installation de
                        panneaux solaires.
                        Apprenez les normes de sécurité et les techniques professionnelles.
                    </p>
                    <div class="mt-auto">
                        <a class="btn btn-primary rounded-pill py-2 px-4" href="{{ route('site.about') }}#électricien">En savoir
                            plus</a>
                    </div>
                </div>
            </div>

            <!-- Installation d'antenne parabolique -->
            <div class="col-md-6 col-lg-4">
                <div class="formation-card p-4 h-100 d-flex flex-column text-center">
                    <div class="formation-icon">
                        <i class="fas fa-satellite fa-3x text-teal"></i>
                    </div>
                    <h4 class="mb-3">Installation d'Antennes Paraboliques</h4>
                    <div class="pricing-section mb-4 text-center">
                        <div class="d-flex justify-content-center">
                            <div class="price-level">
                                <span class="price-tag">Standard: 180.000 FCFA</span>
                                <span class="duration-badge">9 mois</span>
                            </div>
                        </div>
                    </div>
                    <p class="flex-grow-1">
                        Spécialisez-vous dans l'installation et l'alignement d'antennes paraboliques.
                        Apprenez à configurer les systèmes pour une réception optimale des signaux satellite.
                    </p>
                    <div class="mt-auto">
                        <a class="btn btn-primary rounded-pill py-2 px-4" href="{{ route('site.about') }}#antenne">En savoir
                            plus</a>
                    </div>
                </div>
            </div>

            <!-- Marketing Digital -->
            <div class="col-md-6 col-lg-4">
                <div class="formation-card p-4 h-100 d-flex flex-column text-center">
                    <div class="formation-icon">
                        <i class="fas fa-bullhorn fa-3x text-info"></i>
                    </div>
                    <h4 class="mb-3">Marketing Digital</h4>
                    <div class="pricing-section mb-4 text-center">
                        <div class="d-flex justify-content-center">
                            <div class="price-level">
                                <span class="price-tag">Standard: 160.000 FCFA</span>
                                <span class="duration-badge">4 mois</span>
                            </div>
                        </div>
                    </div>
                    <p class="flex-grow-1">
                        Maîtrisez les stratégies de marketing digital: référencement SEO, publicités en ligne,
                        marketing des médias sociaux, email marketing et analyse de données. Développez des
                        campagnes percutantes pour accroître la visibilité et les conversions.
                    </p>
                    <div class="mt-auto">
                        <a class="btn btn-primary rounded-pill py-2 px-4" href="{{ route('site.about') }}#marketing">En savoir
                            plus</a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Bouton pour voir toutes les formations -->
        <div class="text-center mt-5">
            <a href="{{ route('site.contact') }}" class="btn btn-outline-primary px-5 py-3 rounded-pill">
                <i class="fas fa-book-open me-2"></i>Prendre un rendez-vous
            </a>
        </div>
    </div>
</section>
<!-- Nos formations End -->

<!-- Nos projets start -->

<div class="container-fluid faq-section pb-5">
    <div class="text-center mx-auto pb-5 wow fadeInUp" data-wow-delay="0.2s" style="max-width: 800px;">
        <h4 class="text-primary">Nos projets</h4>
        <h1 class="display-5 mb-4">Des réalisations qui inspirent et transforment</h1>
        <p class="mb-0">
            Nous concrétisons vos idées en projets digitaux innovants. De la conception à la mise en
            ligne,
            chaque projet est pensé pour apporter de la valeur, répondre à un besoin précis et garantir
            une expérience utilisateur optimale.
        </p>
    </div>

    <!-- Liste des projets -->
    <div class="row g-4">
        <!-- Projet 1 -->
        <div class="col-md-6 col-lg-4 wow fadeInUp" data-wow-delay="0.2s">
            <div class="card border-0 shadow-sm h-100 text-center p-4 rounded-3 feature-item">
                <div class="formation-icon">
                    <i class="fas fa-globe fa-3x text-primary"></i>
                </div>
                <h5 class="mb-3">Sites vitrines modernes</h5>
                <p>
                    Création de sites professionnels pour entreprises, associations et startups
                    afin de renforcer leur visibilité et leur image en ligne.
                </p>
            </div>
        </div>

        <!-- Projet 2 -->
        <div class="col-md-6 col-lg-4 wow fadeInUp" data-wow-delay="0.4s">
            <div class="card border-0 shadow-sm h-100 text-center p-4 rounded-3 feature-item">
                <div class="formation-icon">
                    <i class="fas fa-shopping-cart fa-3x text-success"></i>
                </div>
                <h5 class="mb-3">Plateformes e-commerce</h5>
                <p>
                    Développement de boutiques en ligne performantes et sécurisées
                    permettant de vendre facilement des produits et services partout dans le monde.
                </p>
            </div>
        </div>

        <!-- Projet 3 -->
        <div class="col-md-6 col-lg-4 wow fadeInUp" data-wow-delay="0.6s">
            <div class="card border-0 shadow-sm h-100 text-center p-4 rounded-3 feature-item">
                <div class="formation-icon">
                    <i class="fas fa-laptop-code fa-3x text-info"></i>
                </div>
                <h5 class="mb-3">Applications web interactives</h5>
                <p>
                    Conception de solutions digitales sur mesure : systèmes de réservation,
                    gestion de données, espaces clients et outils interactifs.
                </p>
            </div>
        </div>

        <!-- Projet 4 -->
        <div class="col-md-6 col-lg-4 wow fadeInUp" data-wow-delay="0.8s">
            <div class="card border-0 shadow-sm h-100 text-center p-4 rounded-3 feature-item">
                <div class="formation-icon">
                    <i class="fas fa-graduation-cap fa-3x text-warning"></i>
                </div>
                <h5 class="mb-3">Portails éducatifs et institutionnels</h5>
                <p>
                    Réalisation de plateformes pour écoles, universités ou ONG
                    intégrant cours en ligne, emplois du temps et communication interne.
                </p>
            </div>
        </div>

        <!-- Projet 5 -->
        <div class="col-md-6 col-lg-4 wow fadeInUp" data-wow-delay="1s">
            <div class="card border-0 shadow-sm h-100 text-center p-4 rounded-3 feature-item">
                <div class="formation-icon">
                    <i class="fas fa-newspaper fa-3x text-danger"></i>
                </div>
                <h5 class="mb-3">Blogs & Médias en ligne</h5>
                <p>
                    Mise en place de blogs dynamiques et sites d'actualités
                    avec gestion simplifiée du contenu et design attractif.
                </p>
            </div>
        </div>

        <!-- Projet 6 -->
        <div class="col-md-6 col-lg-4 wow fadeInUp" data-wow-delay="1.2s">
            <div class="card border-0 shadow-sm h-100 text-center p-4 rounded-3 feature-item">
                <div class="formation-icon">
                    <i class="fas fa-rocket fa-3x text-purple"></i>
                </div>
                <h5 class="mb-3">Solutions personnalisées</h5>
                <p>
                    Développement de projets digitaux uniques et adaptés à vos besoins spécifiques
                    en intégrant innovation, sécurité et performance.
                </p>
            </div>
        </div>
    </div>

    <!-- Bouton Voir Plus
    <div class="text-center mt-5 wow fadeInUp" data-wow-delay="1.4s">
        <a href="projets.html" class="btn btn-primary px-5 py-3 rounded-pill shadow">
            <i class="fas fa-eye me-2"></i>Voir plus
        </a>
    </div> -->
</div>

<!-- Nos projets End -->


<!-- Team Start -->
<div class="container-fluid team pb-5">
    <div class="container pb-5">
        <div class="text-center mx-auto pb-5 wow fadeInUp" data-wow-delay="0.2s" style="max-width: 800px;">
            <h4 class="text-primary">Nos dirigeants</h4>
            <h1 class="display-5 mb-4">Notre Directeur Général</h1>
            <p class="mb-3">
                Fort d’une solide expérience dans la conception, la gestion et le développement de projets
                innovants,
                <strong>M. Issiaka HOUGNI</strong> incarne une vision moderne et stratégique du leadership.
                Grâce à son expertise en management, en innovation technologique et en accompagnement des
                équipes,
                il veille à ce que chaque initiative menée par l’entreprise soit une réussite.
                Son sens de l’organisation, son engagement et sa capacité à anticiper les évolutions du
                marché font de lui
                un dirigeant inspirant et visionnaire, toujours tourné vers l’excellence et la performance.
            </p>
        </div>

        <div class="row g-4 justify-content-center">
            <div class="col-md-6 col-lg-4 wow fadeInUp" data-wow-delay="0.2s">
                <div class="team-item text-center">
                    <div class="team-img mb-3">
                        <img src="assets/img/issiaka-hougni.jpg" class="img-fluid rounded-circle" alt="Issiaka HOUGNI">
                    </div>
                    <div class="team-title">
                        <h4 class="mb-0">Issiaka HOUGNI</h4>
                        <p class="mb-0">Directeur Général</p>
                    </div>
                    <div class="team-icon mt-3">
                        <a class="btn btn-primary btn-sm-square rounded-circle me-3" href="#"><i
                                class="fab fa-facebook-f"></i></a>
                        <a class="btn btn-primary btn-sm-square rounded-circle me-3" href="#"><i
                                class="fab fa-twitter"></i></a>
                        <a class="btn btn-primary btn-sm-square rounded-circle me-3" href="#"><i
                                class="fab fa-linkedin-in"></i></a>
                        <a class="btn btn-primary btn-sm-square rounded-circle me-0" href="#"><i
                                class="fab fa-instagram"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div> <br>
<!-- Team End -->
@endsection