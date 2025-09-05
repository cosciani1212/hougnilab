@extends('site.layouts.app')
@section('titre')
À propos - Hougni lab
@endsection
@section('content')

<style>
    .topbar {
        background-color: #1a3a3a;
        /* Bleu-vert */
        border: 1px solid rgba(255, 255, 255, 0.08);
    }

    /* Styles existants de la page index */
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

    .text-purple {
        color: #6f42c1 !important;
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

    /* Styles spécifiques à la page about */
    .detail-section {
        padding: 80px 0;
    }

    .detail-content {
        background: #f8f9fa;
        border-radius: 15px;
        padding: 30px;
        margin-bottom: 30px;
    }

    .detail-icon {
        font-size: 3rem;
        margin-bottom: 20px;
    }

    .back-to-index {
        margin-top: 30px;
    }

    .topbar {
        background-color: #1a3a3a;
        border: 1px solid rgba(255, 255, 255, 0.08);
    }

    .detail-section {
        padding: 80px 0;
    }

    .detail-card {
        border-radius: 15px;
        transition: transform 0.3s, box-shadow 0.3s;
        border: 1px solid rgba(0, 0, 0, 0.1);
        height: 100%;
        margin-bottom: 30px;
    }

    .detail-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 30px rgba(0, 0, 0, 0.1) !important;
    }

    .detail-icon {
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

    .back-to-home {
        margin-bottom: 30px;
    }
</style>

<!-- Navbar & Hero Start -->
<div class="container-fluid position-relative p-0">
    @include('site.layouts.navigation')

    <!-- Header Start -->
    <div class="container-fluid bg-breadcrumb">
        <div class="container text-center py-5" style="max-width: 900px;">
            <h4 class="text-white display-4 mb-4 wow fadeInDown" data-wow-delay="0.1s">À propos</h4>
            <ol class="breadcrumb d-flex justify-content-center mb-0 wow fadeInDown" data-wow-delay="0.3s">
                <li class="breadcrumb-item"><a href="{{ route('site.index') }}">Acceuil</a></li>
                <li class="breadcrumb-item active text-primary">À propos</li>
            </ol>
        </div>
    </div>
    <!-- Header End -->
</div>
<!-- Navbar & Hero End -->
<!-- Détails des Visions -->
<div class="container-fluid detail-section">
    <div class="container">
        <div class="text-center mx-auto mb-5" style="max-width: 800px;">
            <h4 class="text-primary">Nos Visions en Détail</h4>
            <h1 class="display-5 mb-4">Notre vision stratégique pour l'innovation numérique</h1>
            <p class="mb-0">
                Chez Hougni Lab, nous croyons en la technologie comme moteur de transformation.
                Notre vision est de créer des solutions intelligentes qui rapprochent les personnes,
                les idées et les opportunités, afin de stimuler la croissance et de bâtir un écosystème numérique
                durable.
            </p>
        </div>

        <div class="row g-4">
            <!-- Global Management Details -->
            <div id="global" class="col-12 wow fadeInUp" data-wow-delay="0.2s">
                <div class="detail-card p-5">
                    <div class="detail-icon">
                        <i class="fas fa-chart-line fa-3x text-primary"></i>
                    </div><br>
                    <h3 class="text-center mb-4">Gestion Globale</h3>
                    <p class="mb-4">
                        Notre approche de gestion globale intègre les dernières innovations technologiques pour
                        offrir des solutions complètes qui transforment la façon dont les organisations opèrent.
                        Nous combinons expertise technique et vision stratégique pour :
                    </p>
                    <ul class="mb-4">
                        <li>Développer des systèmes de gestion intégrés qui unifient tous les départements</li>
                        <li>Implémenter des solutions cloud sécurisées pour une accessibilité optimale</li>
                        <li>Automatiser les processus métier pour augmenter l'efficacité opérationnelle</li>
                        <li>Fournir des tableaux de bord analytiques en temps réel pour une prise de décision
                            éclairée</li>
                        <li>Assurer une scalabilité des systèmes pour accompagner la croissance des entreprises</li>
                    </ul>
                    <p>
                        Notre méthodologie repose sur une compréhension approfondie de vos besoins spécifiques,
                        suivie d'une implémentation progressive et d'un support continu pour garantir le succès à
                        long terme de votre transformation digitale.
                    </p>
                </div>
            </div>

            <!-- Corporate Banking Details -->
            <div id="bank" class="col-12 wow fadeInUp" data-wow-delay="0.4s">
                <div class="detail-card p-5">
                    <div class="detail-icon">
                        <i class="fas fa-university fa-3x text-primary"></i>
                    </div><br>
                    <h3 class="text-center mb-4">Services Financiers</h3>
                    <p class="mb-4">
                        Dans le secteur financier en pleine mutation, nous proposons des solutions digitales
                        avancées qui répondent aux exigences de sécurité, de conformité et d'innovation. Nos
                        services incluent :
                    </p>
                    <ul class="mb-4">
                        <li>Plateformes bancaires digitales avec authentification multi-facteurs</li>
                        <li>Systèmes de traitement des transactions en temps réel</li>
                        <li>Solutions de lutte contre la fraude basées sur l'intelligence artificielle</li>
                        <li>Applications mobiles bancaires avec expérience utilisateur optimisée</li>
                        <li>Intégration API sécurisée avec les systèmes financiers existants</li>
                        <li>Outils d'analyse financière et de reporting réglementaire</li>
                    </ul>
                    <p>
                        Nous travaillons en étroite collaboration avec les institutions financières pour moderniser
                        leurs infrastructures tout en maintenant les plus hauts standards de sécurité et de
                        conformité aux régulations en vigueur.
                    </p>
                </div>
            </div>

            <!-- Asset Management Details -->
            <div id="asset" class="col-12 wow fadeInUp" data-wow-delay="0.6s">
                <div class="detail-card p-5">
                    <div class="detail-icon">
                        <i class="fas fa-file-alt fa-3x text-primary"></i>
                    </div><br>
                    <h3 class="text-center mb-4">Gestion des Actifs</h3>
                    <p class="mb-4">
                        Notre expertise en gestion d'actifs numériques et physiques permet aux organisations
                        d'optimiser l'utilisation de leurs ressources et de maximiser leur valeur. Nos solutions
                        comprennent :
                    </p>
                    <ul class="mb-4">
                        <li>Systèmes de tracking d'actifs en temps réel avec technologies IoT</li>
                        <li>Plateformes de gestion de portefeuille d'investissements</li>
                        <li>Outils de prévision de la durée de vie des actifs et planification des maintenances</li>
                        <li>Solutions blockchain pour la traçabilité et la certification des actifs</li>
                        <li>Applications de gestion patrimoniale pour particuliers et professionnels</li>
                        <li>Intégration avec les systèmes comptables et financiers existants</li>
                    </ul>
                    <p>
                        Nous adoptons une approche holistique qui considère à la fois la dimension technique et
                        financière des actifs, permettant ainsi une gestion optimale et une valorisation maximale de
                        votre patrimoine numérique et physique.
                    </p>
                </div>
            </div>

            <!-- Investment & Innovation Details -->
            <div id="innovation" class="col-12 wow fadeInUp" data-wow-delay="0.8s">
                <div class="detail-card p-5">
                    <div class="detail-icon">
                        <i class="fas fa-hand-holding-usd fa-3x text-primary"></i>
                    </div><br>
                    <h3 class="text-center mb-4">Investissement & Innovation</h3>
                    <p class="mb-4">
                        Nous croyons que l'innovation technologique est le moteur de la croissance économique
                        future. Notre programme d'investissement et d'innovation s'articule autour de plusieurs axes
                        :
                    </p>
                    <ul class="mb-4">
                        <li>Incubation de startups technologiques avec mentorat et ressources techniques</li>
                        <li>Plateforme de mise en relation entre investisseurs et porteurs de projets innovants</li>
                        <li>Laboratoire de R&D pour l'expérimentation de technologies émergentes</li>
                        <li>Programmes de financement participatif pour projets numériques</li>
                        <li>Accompagnement dans la protection intellectuelle et le dépôt de brevets</li>
                        <li>Organisation de hackathons et d'événements pour stimuler l'innovation locale</li>
                    </ul>
                    <p>
                        Notre objectif est de créer un écosystème fertile où les idées novatrices rencontrent les
                        ressources nécessaires à leur concrétisation, contribuant ainsi au développement économique
                        et technologique de notre région.
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Détails des Services -->
<div class="container-fluid detail-section bg-light">
    <div class="container">
        <div class="text-center mx-auto mb-5" style="max-width: 800px;">
            <h4 class="text-primary">Nos Services en Détail</h4>
            <h1 class="display-5 mb-4">Des solutions sur mesure pour répondre à tous vos besoins numériques</h1>
            <p class="mb-0">
                Découvrez comment nos services peuvent transformer votre présence digitale et optimiser vos
                opérations grâce à des technologies de pointe et une expertise approfondie.
            </p>
        </div>

        <div class="row g-4">
            <!-- Conception Web & Mobile Details -->
            <div id="conception" class="col-12 wow fadeInUp" data-wow-delay="0.2s">
                <div class="detail-card p-5">
                    <div class="detail-icon">
                        <i class="fas fa-laptop-code fa-3x text-primary"></i>
                    </div><br>
                    <h3 class="text-center mb-4">Conception Web & Mobile</h3>
                    <p class="mb-4">
                        Notre approche de conception web et mobile combine créativité, technique et expérience
                        utilisateur pour créer des solutions digitales qui marquent les esprits et convertissent les
                        visiteurs en clients.
                    </p>
                    <h5>Notre processus comprend :</h5>
                    <ul class="mb-4">
                        <li><strong>Audit et stratégie :</strong> Analyse de votre secteur, de vos objectifs et de
                            votre audience cible</li>
                        <li><strong>Design UX/UI :</strong> Création d'interfaces intuitives et esthétiques avec
                            prototypage interactif</li>
                        <li><strong>Développement front-end :</strong> Implementation responsive avec HTML5, CSS3,
                            JavaScript moderne</li>
                        <li><strong>Développement back-end :</strong> Solutions robustes avec PHP, Node.js, Python
                            ou Java selon les besoins</li>
                        <li><strong>Applications mobiles :</strong> Développement natif (iOS/Android) et
                            cross-platform (React Native, Flutter)</li>
                        <li><strong>Référencement (SEO) :</strong> Optimisation technique et contenu pour une
                            visibilité maximale</li>
                    </ul>
                    <h5>Technologies utilisées :</h5>
                    <p>
                        React, Angular, Vue.js, React Native, Flutter, Laravel, Symfony, WordPress, Shopify, et bien
                        d'autres selon les spécificités de votre projet.
                    </p>
                </div>
            </div>

            <!-- Design Graphique Details -->
            <div id="design" class="col-12 wow fadeInUp" data-wow-delay="0.4s">
                <div class="detail-card p-5">
                    <div class="detail-icon">
                        <i class="fas fa-paint-brush fa-3x text-primary"></i>
                    </div><br>
                    <h3 class="text-center mb-4">Design Graphique</h3>
                    <p class="mb-4">
                        Notre studio de design crée des identités visuelles fortes qui communiquent efficacement vos
                        valeurs et vous différencient de la concurrence.
                    </p>
                    <h5>Nos prestations incluent :</h5>
                    <ul class="mb-4">
                        <li><strong>Identité visuelle complète :</strong> Logo, charte graphique, guidelines</li>
                        <li><strong>Design print :</strong> Cartes de visite, flyers, brochures, affiches</li>
                        <li><strong>Design digital :</strong> Bannières, interfaces, illustrations sur mesure</li>
                        <li><strong>Packaging :</strong> Conception d'emballages attractifs et fonctionnels</li>
                        <li><strong>Signalétique :</strong> Design d'espaces physiques et d'orientation</li>
                        <li><strong>Motion design :</strong> Animations et vidéos explicatives</li>
                    </ul>
                    <h5>Outils et méthodologie :</h5>
                    <p>
                        Nous utilisons la suite Adobe Creative Cloud (Photoshop, Illustrator, InDesign, After
                        Effects) et suivons un processus créatif structuré incluant brief, recherche,
                        conceptualisation, présentation de maquettes et finalisation.
                    </p>
                </div>
            </div>

            <!-- Maintenance Informatique Details -->
            <div id="maintenance" class="col-12 wow fadeInUp" data-wow-delay="0.6s">
                <div class="detail-card p-5">
                    <div class="detail-icon">
                        <i class="fas fa-tools fa-3x text-primary"></i>
                    </div><br>
                    <h3 class="text-center mb-4">Maintenance Informatique</h3>
                    <p class="mb-4">
                        Notre service de maintenance garantit le bon fonctionnement de vos équipements informatiques
                        et la continuité de vos activités grâce à une approche proactive et préventive.
                    </p>
                    <h5>Nos services de maintenance :</h5>
                    <ul class="mb-4">
                        <li><strong>Maintenance curative :</strong> Diagnostic et réparation rapide des pannes</li>
                        <li><strong>Maintenance préventive :</strong> Nettoyage, vérification et optimisation
                            régulière</li>
                        <li><strong>Support technique :</strong> Assistance à distance et sur site</li>
                        <li><strong>Gestion de parc :</strong> Inventaire, suivi et gestion des actifs informatiques
                        </li>
                        <li><strong>Sauvegarde et récupération :</strong> Solutions de backup et plan de reprise
                            d'activité</li>
                        <li><strong>Mise à jour et upgrade :</strong> Mises à jour logicielles et améliorations
                            matérielles</li>
                    </ul>
                    <h5>Pour quels équipements ?</h5>
                    <p>
                        Ordinateurs fixes et portables, serveurs, imprimantes, périphériques, smartphones,
                        tablettes, et tous types d'équipements électroniques.
                    </p>
                </div>
            </div>

            <!-- Solutions Énergétiques Details -->
            <div id="solution" class="col-12 wow fadeInUp" data-wow-delay="0.8s">
                <div class="detail-card p-5">
                    <div class="detail-icon">
                        <i class="fas fa-solar-panel fa-3x text-primary"></i>
                    </div><br>
                    <h3 class="text-center mb-4">Solutions Énergétiques</h3>
                    <p class="mb-4">
                        Nous proposons des solutions énergétiques modernes et durables pour répondre aux défis de
                        l'accès à l'énergie et de la transition écologique.
                    </p>
                    <h5>Nos domaines d'expertise :</h5>
                    <ul class="mb-4">
                        <li><strong>Installations électriques :</strong> Câblage, tableaux, mise aux normes</li>
                        <li><strong>Énergie solaire :</strong> Étude, installation et maintenance de systèmes
                            photovoltaïques</li>
                        <li><strong>Éclairage LED :</strong> Solutions d'éclairage économique et durable</li>
                        <li><strong>Gestion de l'énergie :</strong> Systèmes de monitoring et d'optimisation de la
                            consommation</li>
                        <li><strong>Onduleurs et batteries :</strong> Solutions de secours et d'autonomie
                            énergétique</li>
                        <li><strong>Formation :</strong> Sensibilisation aux économies d'énergie et bonnes pratiques
                        </li>
                    </ul>
                    <h5>Bénéfices pour nos clients :</h5>
                    <p>
                        Réduction des coûts énergétiques, autonomie partielle ou totale, contribution à la
                        protection de l'environnement, et conformité aux normes de sécurité en vigueur.
                    </p>
                </div>
            </div>

            <!-- Formations Details -->
            <div id="formation" class="col-12 wow fadeInUp" data-wow-delay="1.0s">
                <div class="detail-card p-5">
                    <div class="detail-icon">
                        <i class="fas fa-graduation-cap fa-3x text-primary"></i>
                    </div><br>
                    <h3 class="text-center mb-4">Formations</h3>
                    <p class="mb-4">
                        Notre centre de formation propose des programmes adaptés aux besoins du marché, alliant
                        théorie et pratique pour une montée en compétences effective.
                    </p>
                    <h5>Notre pédagogie :</h5>
                    <ul class="mb-4">
                        <li><strong>Approche pratique :</strong> 70% de pratique, 30% de théorie</li>
                        <li><strong>Formateurs experts :</strong> Des professionnels en activité</li>
                        <li><strong>Effectifs réduits :</strong> Maximum 10 apprenants par session</li>
                        <li><strong>Supports complets :</strong> Documentation, vidéos, exercices</li>
                        <li><strong>Projet final :</strong> Application concrète des acquis</li>
                        <li><strong>Certification :</strong> Attestation de compétences en fin de formation</li>
                    </ul>
                    <h5>Modalités :</h5>
                    <p>
                        Formations en présentiel dans nos locaux équipés, ou en ligne via notre plateforme
                        interactive. Sessions intensives ou en soirée selon les disponibilités.
                    </p>
                </div>
            </div>

            <!-- Systèmes Embarqués Details -->
            <div id="système" class="col-12 wow fadeInUp" data-wow-delay="1.2s">
                <div class="detail-card p-5">
                    <div class="detail-icon">
                        <i class="fas fa-microchip fa-3x text-primary"></i>
                    </div><br>
                    <h3 class="text-center mb-4">Systèmes Embarqués</h3>
                    <p class="mb-4">
                        Nous concevons et développons des solutions électroniques sur mesure pour l'automatisation,
                        l'IoT et les applications industrielles.
                    </p>
                    <h5>Nos compétences techniques :</h5>
                    <ul class="mb-4">
                        <li><strong>Conception électronique :</strong> Schémas, PCB, sélection des composants</li>
                        <li><strong>Programmation :</strong> C/C++, Python, Arduino, ESP, Raspberry Pi</li>
                        <li><strong>Prototypage :</strong> Maquettes fonctionnelles et tests</li>
                        <li><strong>Intégration :</strong> Interface avec systèmes existants</li>
                        <li><strong>Industrialisation :</strong> Passage du prototype à la production</li>
                        <li><strong>Maintenance :</strong> Support technique et mises à jour logicielles</li>
                    </ul>
                    <h5>Domaines d'application :</h5>
                    <p>
                        Automatisation domestique et industrielle, objets connectés (IoT), robotique,
                        instrumentation, systèmes de mesure et contrôle, affichage, domotique, et bien d'autres.
                    </p>
                </div>
            </div>

            <!-- Sécurité & Surveillance Details -->
            <div id="sécurité" class="col-12 wow fadeInUp" data-wow-delay="1.4s">
                <div class="detail-card p-5">
                    <div class="detail-icon">
                        <i class="fas fa-camera fa-3x text-primary"></i>
                    </div><br>
                    <h3 class="text-center mb-4">Sécurité & Surveillance</h3>
                    <p class="mb-4">
                        Nous proposons des solutions complètes de sécurité électronique adaptées aux particuliers,
                        entreprises et institutions.
                    </p>
                    <h5>Nos solutions de sécurité :</h5>
                    <ul class="mb-4">
                        <li><strong>Vidéosurveillance :</strong> Caméras analogiques, IP, HD, 4K avec enregistrement
                        </li>
                        <li><strong>Contrôle d'accès :</strong> Badges, codes, biométrie, reconnaissance faciale
                        </li>
                        <li><strong>Alarmes intrusion :</strong> Détection périmétrique et volumétrique</li>
                        <li><strong>Incendie :</strong> Détecteurs, alarmes, systèmes d'extinction</li>
                        <li><strong>Centralisation :</strong> Supervision unifiée de tous les systèmes</li>
                        <li><strong>Maintenance :</strong> Contrats d'entretien et interventions d'urgence</li>
                    </ul>
                    <h5>Notre valeur ajoutée :</h5>
                    <p>
                        Étude personnalisée, installation professionnelle, formation des utilisateurs, conformité
                        légale, et support technique permanent. Nous privilégions les solutions évolutives qui
                        s'adaptent à vos besoins futurs.
                    </p>
                </div>
            </div>

            <!-- Vente d'Équipements Details -->
            <div id="vente" class="col-12 wow fadeInUp" data-wow-delay="1.6s">
                <div class="detail-card p-5">
                    <div class="detail-icon">
                        <i class="fas fa-desktop fa-3x text-primary"></i>
                    </div><br>
                    <h3 class="text-center mb-4">Vente d'Équipements</h3>
                    <p class="mb-4">
                        Nous distribuons du matériel informatique et électrique de qualité, soigneusement
                        sélectionné pour sa performance, sa durabilité et son rapport qualité-prix.
                    </p>
                    <h5>Notre catalogue comprend :</h5>
                    <ul class="mb-4">
                        <li><strong>Informatique :</strong> Ordinateurs, composants, périphériques, accessoires</li>
                        <li><strong>Réseau :</strong> Routeurs, switches, points d'accès, câbles</li>
                        <li><strong>Électrique :</strong> Matériel d'installation, protection, commande</li>
                        <li><strong>Énergie :</strong> Panneaux solaires, régulateurs, onduleurs, batteries</li>
                        <li><strong>Sécurité :</strong> Caméras, systèmes d'alarme, contrôle d'accès</li>
                        <li><strong>Outillage :</strong> Matériel de mesure, d'installation et de maintenance</li>
                    </ul>
                    <h5>Services associés :</h5>
                    <p>
                        Conseil personnalisé, configuration sur mesure, livraison, installation, garantie étendue,
                        et service après-vente réactif. Nous travaillons avec les meilleures marques du marché et
                        proposons également des alternatives économiques pour tous les budgets.
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Détails des Formations -->
<div class="container-fluid detail-section">
    <div class="container">
        <div class="text-center mx-auto mb-5" style="max-width: 800px;">
            <h4 class="text-primary">Nos Formations en Détail</h4>
            <h1 class="display-5 mb-4">Programmes complets pour développer vos compétences techniques</h1>
            <p class="mb-0">
                Des formations pratiques et intensives dispensées par des experts pour vous permettre de maîtriser
                les technologies les plus demandées sur le marché.
            </p>
        </div>

        <div id="application" class="row g-4">
            <!-- Conception de site Web et applications mobile Details -->
            <div class="col-12 wow fadeInUp" data-wow-delay="0.2s">
                <div class="detail-card p-5">
                    <div class="detail-icon">
                        <i class="fas fa-laptop-code fa-3x text-primary"></i>
                    </div><br>
                    <h3 class="text-center mb-4">Conception de Sites Web et Applications Mobile</h3>
                    <p class="mb-4">
                        Formation complète pour devenir développeur web et mobile full-stack, capable de concevoir,
                        développer et déployer des applications modernes et responsives.
                    </p>
                    <h5>Programme détaillé :</h5>
                    <ul class="mb-4">
                        <li><strong>Front-end:</strong> HTML5, CSS3, JavaScript ES6+, React,
                            responsive design</li>
                        <li><strong>Back-end :</strong> Node.js, Express, bases de données SQL et NoSQL
                        </li>
                        <li><strong>Mobile :</strong> React Native, développement iOS et Android</li>
                        <li><strong>Outils et méthodes :</strong> Git, DevOps, méthodologies agiles</li>
                        <li><strong>Projet pratique :</strong> Développement d'une application complète
                        </li>
                    </ul>
                    <h5>Prérequis :</h5>
                    <p>
                        Bases de l'informatique et logique algorithmique. Formation accessible aux débutants
                        motivés.
                    </p>
                    <h5>Durée et modalités :</h5>
                    <p>
                        400 heures réparties sur 3 mois en intensif, ou 6 mois en cours du soir. Formation
                        disponible en présentiel et en ligne.
                    </p>
                </div>
            </div>

            <!-- Maintenance cellulaire Details -->
            <div id="cellulaire" class="col-12 wow fadeInUp" data-wow-delay="0.4s">
                <div class="detail-card p-5">
                    <div class="detail-icon">
                        <i class="fas fa-mobile-alt fa-3x text-success"></i>
                    </div><br>
                    <h3 class="text-center mb-4">Maintenance Cellulaire</h3>
                    <p class="mb-4">
                        Formation technique complète pour apprendre la réparation de smartphones et tablettes,
                        incluant diagnostic, réparation et gestion d'un atelier.
                    </p>
                    <h5>Programme détaillé :</h5>
                    <ul class="mb-4">
                        <li><strong>Électronique fondamentale :</strong> Composants, circuits, soudure
                        </li>
                        <li><strong>Diagnostic :</strong> Méthodologie de diagnostic, outils de test
                        </li>
                        <li><strong>Réparation hardware :</strong> Écrans, batteries, connecteurs,
                            caméras</li>
                        <li><strong>Software :</strong> Réinitialisation, flash, déblocage, root</li>
                        <li><strong>Gestion et business :</strong> Gestion de stock, devis, relation
                            client</li>
                        <li><strong>Pratique :</strong> Cas réels sur différents modèles et marques</li>
                    </ul>
                    <h5>Équipement fourni :</h5>
                    <p>
                        Chaque apprenant dispose d'un poste de travail équipé avec tous les outils professionnels
                        nécessaires : stations de soudage, microscopes, outils de précision, etc.
                    </p>
                    <h5>Certification :</h5>
                    <p>
                        Attestation de compétences en maintenance mobile avec mention des marques maîtrisées (Apple,
                        Samsung, Huawei, etc.).
                    </p>
                </div>
            </div>

            <!-- Graphisme Details -->
            <div id="graphisme" class="col-12 wow fadeInUp" data-wow-delay="0.6s">
                <div class="detail-card p-5">
                    <div class="detail-icon">
                        <i class="fas fa-paint-brush fa-3x text-danger"></i>
                    </div><br>
                    <h3 class="text-center mb-4">Graphisme</h3>
                    <p class="mb-4">
                        Formation complète aux métiers du design graphique, alliant création artistique, technique
                        et stratégie de communication.
                    </p>
                    <h5>Programme détaillé :</h5>
                    <ul class="mb-4">
                        <li><strong>Fondamentaux du design :</strong> Composition, couleur, typographie
                        </li>
                        <li><strong>Suite Adobe :</strong> Photoshop, Illustrator, InDesign, After
                            Effects</li>
                        <li><strong>Design d'identité :</strong> Logo, charte graphique, branding</li>
                        <li><strong>Design UI/UX :</strong> Interfaces digitales, expérience utilisateur
                        </li>
                        <li><strong>Production print :</strong> Préparation des fichiers pour
                            l'impression</li>
                        <li><strong>Projet portfolio :</strong> Création d'une identité personnelle et
                            d'un book</li>
                    </ul>
                    <h5>Approche pédagogique :</h5>
                    <p>
                        Apprentissage par projets concrets : création d'identités visuelles, campagnes
                        publicitaires, interfaces d'applications, etc.
                    </p>
                    <h5>Debouchés :</h5>
                    <p>
                        Designer graphique, illustrateur, directeur artistique, web designer, infographiste, etc.
                    </p>
                </div>
            </div>

            <!-- Installation de caméra de surveillance et contrôle d'accès Details -->
            <div id="installation" class="col-12 wow fadeInUp" data-wow-delay="0.8s">
                <div class="detail-card p-5">
                    <div class="detail-icon">
                        <i class="fas fa-camera fa-3x text-purple"></i>
                    </div><br>
                    <h3 class="text-center mb-4">Installation de Caméras & Contrôle d'Accès</h3>
                    <p class="mb-4">
                        Formation technique complète pour installer, configurer et maintenir des systèmes de
                        vidéosurveillance et de contrôle d'accès professionnels.
                    </p>
                    <h5>Programme détaillé :</h5>
                    <ul class="mb-4">
                        <li><strong>Théorie de la vidéosurveillance :</strong> Technologies,
                            résolutions, lois</li>
                        <li><strong>Installation pratique :</strong> Câblage, montage, configuration
                        </li>
                        <li><strong>Réseau et IP :</strong> Configuration réseau, PoE, VPN, remote
                            access</li>
                        <li><strong>Contrôle d'accès :</strong> Badges, codes, biométrie, intégration
                        </li>
                        <li><strong>Maintenance et dépannage :</strong> Diagnostic, réparation,
                            entretien</li>
                        <li><strong>Étude de cas :</strong> Solutions pour particuliers, entreprises,
                            collectivités</li>
                    </ul>
                    <h5>Équipements pratiqués :</h5>
                    <p>
                        Caméras analogiques, HD-TVI, IP, drones de surveillance, enregistreurs DVR/NVR, systèmes
                        biométriques, portiques, etc.
                    </p>
                    <h5>Certification :</h5>
                    <p>
                        Attestation de technicien en systèmes de sécurité électronique, reconnue par les
                        professionnels du secteur.
                    </p>
                </div>
            </div>

            <!-- Secrétaire informatique Details -->
            <div id="sécrétaire" class="col-12 wow fadeInUp" data-wow-delay="1.0s">
                <div class="detail-card p-5">
                    <div class="detail-icon">
                        <i class="fas fa-desktop fa-3x text-info"></i>
                    </div><br>
                    <h3 class="text-center mb-4">Secrétariat Informatique</h3>
                    <p class="mb-4">
                        Formation polyvalente alliant maîtrise des outils bureautiques, compétences administratives
                        et digitales pour devenir assistant(e) de direction moderne.
                    </p>
                    <h5>Programme détaillé :</h5>
                    <ul class="mb-4">
                        <li><strong>Bureautique avancée :</strong> Word, Excel, PowerPoint, Outlook
                        </li>
                        <li><strong>Communication :</strong> Rédaction, orthographe, communication
                            professionnelle</li>
                        <li><strong>Gestion administrative :</strong> Classement, archivage, planning,
                            organisation</li>
                        <li><strong>Digital skills :</strong> Réseaux sociaux, outils collaboratifs,
                            visioconférence</li>
                        <li><strong>Comptabilité de base :</strong> Facturation, suivi budgétaire, paie
                        </li>
                        <li><strong>Projet simulation :</strong> Mise en situation professionnelle
                            réelle</li>
                    </ul>
                    <h5>Plus-value digitale :</h5>
                    <p>
                        En plus des compétences traditionnelles, nous formons à l'utilisation des outils digitaux
                        modernes (Slack, Trello, Google Workspace, etc.) indispensables dans les environnements de
                        travail actuels.
                    </p>
                    <h5>Debouchés :</h5>
                    <p>
                        Assistant(e) de direction, secrétaire médicale, assistant(e) administratif(ve), etc.
                    </p>
                </div>
            </div>

            <!-- Électricien bâtiment courant fort et faible Details -->
            <div id="électricien" class="col-12 wow fadeInUp" data-wow-delay="1.2s">
                <div class="detail-card p-5">
                    <div class="detail-icon">
                        <i class="fas fa-bolt fa-3x text-warning"></i>
                    </div><br>
                    <h3 class="text-center mb-4">Électricien Bâtiment & Panneaux Solaires</h3>
                    <p class="mb-4">
                        Formation complète aux métiers de l'électricité du bâtiment et des énergies renouvelables,
                        alliant théorie normative et pratique de terrain.
                    </p>
                    <h5>Programme détaillé :</h5>
                    <ul class="mb-4">
                        <li><strong>Électricité générale :</strong> Théorie, normes, sécurité</li>
                        <li><strong>Installation courants forts :</strong> Tableaux, circuits,
                            protection</li>
                        <li><strong>Installation courants faibles :</strong> VDI, réseau, domotique</li>
                        <li><strong>Énergie solaire :</strong> Photovoltaïque, thermique, stockage</li>
                        <li><strong>Diagnostic et dépannage :</strong> Méthodologie, mesures, réparation
                        </li>
                        <li><strong>Chantier-école :</strong> Réalisation d'installations complètes</li>
                    </ul>
                    <h5>Normes et sécurité :</h5>
                    <p>
                        Une attention particulière est portée sur le respect des normes en vigueur (NFC 15-100) et
                        les procedures de sécurité.
                    </p>
                    <h5>Debouchés :</h5>
                    <p>
                        Électricien du bâtiment, installateur photovoltaïque, technicien de maintenance, etc.
                    </p>
                </div>
            </div>

            <!-- Installation d'antenne parabolique Details -->
            <div id="antenne" class="col-12 wow fadeInUp" data-wow-delay="1.4s">
                <div class="detail-card p-5">
                    <div class="detail-icon">
                        <i class="fas fa-satellite fa-3x text-teal"></i>
                    </div><br>
                    <h3 class="text-center mb-4">Installation d'Antennes Paraboliques</h3>
                    <p class="mb-4">
                        Formation spécialisée pour maîtriser l'installation, l'alignement et la maintenance des
                        systèmes de réception satellite professionnels et grand public.
                    </p>
                    <h5>Programme détaillé :</h5>
                    <ul class="mb-4">
                        <li><strong>Théorie satellite :</strong> Orbites, fréquences, polarisation</li>
                        <li><strong>Installation pratique :</strong> Montage, câblage, étanchéité</li>
                        <li><strong>Alignement et réglage :</strong> Pointage, mesure signal,
                            optimisation</li>
                        <li><strong>Multiplexage :</strong> Distribution multi-postes, têtes multiples
                        </li>
                        <li><strong>Dépannage :</strong> Diagnostic, réparation, maintenance</li>
                        <li><strong>Réglementation :</strong> Droits, obligations, normes</li>
                    </ul>
                    <h5>Technologies couvertes :</h5>
                    <p>
                        Réception TV satellite (Astra, Eutelsat, etc.), internet satellite (Starlink, etc.),
                        systèmes professionnels VSAT.
                    </p>
                    <h5>Debouchés :</h5>
                    <p>
                        Installateur satellite indépendant, technicien pour opérateurs, maintenance pour
                        collectivités, etc.
                    </p>
                </div>
            </div>
        </div><br>
        <!-- Marketing Digital Details -->
        <div id="marketing" class="col-12 wow fadeInUp" data-wow-delay="1.4s">
            <div class="detail-card p-5">
                <div class="detail-icon">
                    <i class="fas fa-bullhorn fa-3x text-info"></i>
                </div><br>
                <h3 class="text-center mb-4">Marketing Digital</h3>
                <p class="mb-4">
                    Formation complète pour maîtriser les stratégies digitales modernes et développer une présence
                    en ligne efficace pour les entreprises et les marques.
                </p>
                <h5>Programme détaillé :</h5>
                <ul class="mb-4">
                    <li><strong>Fondamentaux du marketing digital :</strong> Écosystème digital,
                        stratégie de marque en ligne, parcours client</li>
                    <li><strong>Référencement naturel - SEO :</strong> Optimisation on-page et off-page,
                        recherche de mots-clés, netlinking</li>
                    <li><strong>Publicité en ligne - SEA :</strong> Google Ads, campagnes display,
                        remarketing, analytics</li>
                    <li><strong>Marketing des médias sociaux :</strong> Stratégie de contenu, community
                        management, publicité sociale</li>
                    <li><strong>Email marketing et automatisation :</strong> Campagnes
                        transactionnelles, lead nurturing, segmentation</li>
                    <li><strong>Analyse de données :</strong> Google Analytics, tableaux de bord, mesure
                        de performance</li>
                </ul>
                <h5>Outils maîtrisés :</h5>
                <p>
                    Google Analytics, Google Ads, Meta Business Suite, SEMrush, Mailchimp, Canva, Google Search
                    Console, outils de social listening.
                </p>
                <h5>Débouchés :</h5>
                <p>
                    Responsable marketing digital, consultant SEO/SEA, community manager, spécialiste en publicité
                    en ligne, analyste web, chef de projet digital.
                </p>
            </div>
        </div>

        <!-- Bouton pour prendre rendez-vous -->
        <div class="text-center mt-5">
            <a href="{{ route('site.contact') }}" class="btn btn-primary px-5 py-3 rounded-pill">
                <i class="fas fa-calendar-check me-2"></i>Prendre un rendez-vous
            </a>
        </div>
    </div>
</div>


<!-- Abvout Start -->
<div class="container-fluid about py-5">
    <div class="container py-5">
        <div class="row g-5 align-items-center">
            <div class="col-xl-7 wow fadeInLeft" data-wow-delay="0.2s">
                <div>
                    <h4 class="text-primary">À propos</h4>
                    <h1 class="display-5 mb-4">Hougni Lab accompagne les jeunes bacheliers vers leur avenir</h1>
                    <p class="mb-4">
                        Hougni Lab guide les jeunes bacheliers dans le choix de leur centre de formation et leur
                        offre un accompagnement personnalisé pour construire leur parcours éducatif et
                        professionnel.
                    </p>
                    <div class="row g-4">
                        <div class="col-md-6 col-lg-6 col-xl-6">
                            <div class="d-flex">
                                <div><i class="fas fa-lightbulb fa-3x text-primary"></i></div>
                                <div class="ms-4">
                                    <h4>Conseil aux jeunes</h4>
                                    <p>Accompagnement et orientation personnalisée pour chaque étudiant.</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 col-lg-6 col-xl-6">
                            <div class="d-flex">
                                <div><i class="bi bi-bookmark-heart-fill fa-3x text-primary"></i></div>
                                <div class="ms-4">
                                    <h4>Années d’expérience</h4>
                                    <p>Plusieurs années de savoir-faire dans l’orientation et la formation des
                                        jeunes.</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <a href="{{ route('site.index') }}" class="btn btn-primary rounded-pill py-3 px-5 flex-shrink-0">Découvrir
                                maintenant</a>
                        </div>
                        <div class="col-sm-6">
                            <div class="d-flex">
                                <i class="fas fa-phone-alt fa-2x text-primary me-4"></i>
                                <div>
                                    <h4>Appelez-nous</h4>
                                    <p class="mb-0 fs-5" style="letter-spacing: 1px;">+229 0160381016</p>
                                    <p class="mb-0 fs-5" style="letter-spacing: 1px;">hougnilab@gmail.com</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-5 wow fadeInRight" data-wow-delay="0.2s">
                <div class="bg-primary rounded position-relative overflow-hidden">
                    <div class="rounded-bottom">
                        <img src="assets/img/QEZ.png" class="img-fluid rounded-bottom w-100" alt="">
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- About End -->

<!-- Team Start -->
<!-- Team End -->

@endsection