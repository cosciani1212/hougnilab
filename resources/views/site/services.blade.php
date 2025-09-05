@extends('site.layouts.app')
@section('titre')
Services - Hougni lab
@endsection
@section('content')

<style>
    .topbar {
        background-color: #1a3a3a;
        /* Bleu-vert */
        border: 1px solid rgba(255, 255, 255, 0.08);
    }
    
</style>

<!-- Navbar & Hero Start -->
<div class="container-fluid position-relative p-0">
    @include('site.layouts.navigation')


    <!-- Header Start -->
    <div class="container-fluid bg-breadcrumb">
        <div class="container text-center py-5" style="max-width: 900px;">
            <h4 class="text-white display-4 mb-4 wow fadeInDown" data-wow-delay="0.1s">Nos services</h4>
            <ol class="breadcrumb d-flex justify-content-center mb-0 wow fadeInDown" data-wow-delay="0.3s">
                <li class="breadcrumb-item"><a href="{{ route('site.index') }}">Acceuil</a></li>
                <li class="breadcrumb-item active text-primary">Services</li>
            </ol>
        </div>
    </div><br>
    <!-- Topbar End -->
    <!-- Navbar & Hero Start -->
    <!-- Nos Service Lab Start -->
    <div id="nos-services" class="tab-pane fade show p-0 active">
        <!-- Titre centré -->
        <h2 class="text-center text-primary mb-5">Nos Services</h2>
        <!-- Nos services Start -->
        <div class="container-fluid offer-section pb-5">
            <div class="text-center mx-auto pb-5 wow fadeInUp" data-wow-delay="0.2s" style="max-width: 800px;">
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
                        <a class="btn btn-primary rounded-pill py-2 px-4" href="#">Commander</a>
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
                        <a class="btn btn-primary rounded-pill py-2 px-4" href="#">Commander</a>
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
                        <a class="btn btn-primary rounded-pill py-2 px-4" href="#">Commander</a>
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
                        <a class="btn btn-primary rounded-pill py-2 px-4" href="#">Commander</a>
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
                        <a class="btn btn-primary rounded-pill py-2 px-4" href="#">Commander</a>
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
                        <a class="btn btn-primary rounded-pill py-2 px-4" href="#">Commander</a>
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
                        <a class="btn btn-primary rounded-pill py-2 px-4" href="#">Commander</a>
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
                        <a class="btn btn-primary rounded-pill py-2 px-4" href="#">Commander</a>
                    </div>
                </div>
            </div>

        </div>
        <!-- Nos services End -->

        <!-- Testimonial Start -->
        <div class="container-fluid testimonial pb-5">
            <div class="container pb-5">
                <div class="text-center mx-auto pb-5 wow fadeInUp" data-wow-delay="0.2s" style="max-width: 800px;">
                    <h4 class="text-primary">Testimonial</h4>
                    <h1 class="display-5 mb-4">Our Clients Riviews</h1>
                    <p class="mb-0">Lorem ipsum dolor, sit amet consectetur adipisicing elit. Tenetur adipisci
                        facilis cupiditate recusandae aperiam temporibus corporis itaque quis facere, numquam, ad
                        culpa deserunt sint dolorem autem obcaecati, ipsam mollitia hic.
                    </p>
                </div>
                <div class="owl-carousel testimonial-carousel wow fadeInUp" data-wow-delay="0.2s">
                    <div class="testimonial-item">
                        <div class="testimonial-quote-left">
                            <i class="fas fa-quote-left fa-2x"></i>
                        </div>
                        <div class="testimonial-img">
                            <img src="assets/img/testimonial-1.jpg" class="img-fluid" alt="Image">
                        </div>
                        <div class="testimonial-text">
                            <p class="mb-0">Lorem ipsum dolor sit amet consectetur adipisicing elit. Facilis
                                blanditiis excepturi quisquam temporibus voluptatum reprehenderit culpa, quasi
                                corrupti laborum accusamus.
                            </p>
                        </div>
                        <div class="testimonial-title">
                            <div>
                                <h4 class="mb-0">Person Name</h4>
                                <p class="mb-0">Profession</p>
                            </div>
                            <div class="d-flex text-primary">
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                            </div>
                        </div>
                        <div class="testimonial-quote-right">
                            <i class="fas fa-quote-right fa-2x"></i>
                        </div>
                    </div>
                    <div class="testimonial-item">
                        <div class="testimonial-quote-left">
                            <i class="fas fa-quote-left fa-2x"></i>
                        </div>
                        <div class="testimonial-img">
                            <img src="assets/img/testimonial-2.jpg" class="img-fluid" alt="Image">
                        </div>
                        <div class="testimonial-text">
                            <p class="mb-0">Lorem ipsum dolor sit amet consectetur adipisicing elit. Facilis
                                blanditiis excepturi quisquam temporibus voluptatum reprehenderit culpa, quasi
                                corrupti laborum accusamus.
                            </p>
                        </div>
                        <div class="testimonial-title">
                            <div>
                                <h4 class="mb-0">Person Name</h4>
                                <p class="mb-0">Profession</p>
                            </div>
                            <div class="d-flex text-primary">
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                            </div>
                        </div>
                        <div class="testimonial-quote-right">
                            <i class="fas fa-quote-right fa-2x"></i>
                        </div>
                    </div>
                    <div class="testimonial-item">
                        <div class="testimonial-quote-left">
                            <i class="fas fa-quote-left fa-2x"></i>
                        </div>
                        <div class="testimonial-img">
                            <img src="assets/img/testimonial-3.jpg" class="img-fluid" alt="Image">
                        </div>
                        <div class="testimonial-text">
                            <p class="mb-0">Lorem ipsum dolor sit amet consectetur adipisicing elit. Facilis
                                blanditiis excepturi quisquam temporibus voluptatum reprehenderit culpa, quasi
                                corrupti laborum accusamus.
                            </p>
                        </div>
                        <div class="testimonial-title">
                            <div>
                                <h4 class="mb-0">Person Name</h4>
                                <p class="mb-0">Profession</p>
                            </div>
                            <div class="d-flex text-primary">
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                            </div>
                        </div>
                        <div class="testimonial-quote-right">
                            <i class="fas fa-quote-right fa-2x"></i>
                        </div>
                    </div>
                    <div class="testimonial-item">
                        <div class="testimonial-quote-left">
                            <i class="fas fa-quote-left fa-2x"></i>
                        </div>
                        <div class="testimonial-img">
                            <img src="assets/img/testimonial-2.jpg" class="img-fluid" alt="Image">
                        </div>
                        <div class="testimonial-text">
                            <p class="mb-0">Lorem ipsum dolor sit amet consectetur adipisicing elit. Facilis
                                blanditiis excepturi quisquam temporibus voluptatum reprehenderit culpa, quasi
                                corrupti laborum accusamus.
                            </p>
                        </div>
                        <div class="testimonial-title">
                            <div>
                                <h4 class="mb-0">Person Name</h4>
                                <p class="mb-0">Profession</p>
                            </div>
                            <div class="d-flex text-primary">
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                            </div>
                        </div>
                        <div class="testimonial-quote-right">
                            <i class="fas fa-quote-right fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Testimonial End -->

        @endsection