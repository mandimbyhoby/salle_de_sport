<?php
session_start();
$loggedIn = isset($_SESSION['user_id']);
$username = $loggedIn ? $_SESSION['username'] : '';
var_dump($_SESSION);
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Salle de sport</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css">
    <link rel="stylesheet" href="styles/style.css">
    <link rel="icon" href="images/favicon.jpg" type="image/x-icon">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/css/intlTelInput.css">

</head>

<body>

    <!-- Barre de progression -->
    <div id="scrollIndicator"></div>

    <header>
        <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
            <a class="navbar-brand" href="#">
                <img src="images/logo.png" alt="GYM FITNESS" style="height: 40px;">
            </a>
            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent"
                aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav mr-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="#hero">Accueil</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#equipements">Équipements</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#activites">Activités</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#nos-coach"> Coachs</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#tarifs">Tarifs</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#contact">Contact</a>
                    </li>
                </ul>
                <?php if ($loggedIn): ?>
                <a href="logout.php" class="btn btn-danger">Déconnexion</a>
                <div id="welcomeModal" class="modal"
                    style="display: none; position: fixed; z-index: 1000; left: 50%; top: 50%; transform: translate(-50%, -50%); width: 300px; background-color: white; border-radius: 10px; box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.3); padding: 20px; text-align: center;">
                    <div class="modal-content">
                        <span class="close" id="closeWelcome"
                            style="color: red; float: right; font-size: 20px; font-weight: bold; cursor: pointer;">&times;</span>
                        <h2>Bienvenue</h2>
                        <p>Bienvenue, <?php echo htmlspecialchars($username); ?> !</p>
                    </div>
                </div>
                <?php else: ?>
                <button class="btn btn-primary" id="authButton">Connexion</button>
                <?php endif; ?>


                <!-- Bouton bascule mode sombre -->
                <button id="themeToggle" class="btn btn-outline-light ml-auto">Mode
                    Sombre/Clair</button>
            </div>
        </nav>
    </header>

    <section id="hero" class="parallax">
        <video autoplay loop muted>
            <source src="images/hero.mp4" type="video/mp4">
            <source src="hero.webm" type="video/webm">
            <source src="hero.ogv" type="video/ogg">
        </video>
        <div class="hero-content">
            <h1 id="Bienvenue">Bienvenue à la salle de sport</h1>
            <p id="decouverte">Découvrez nos équipements de pointe et nos
                activités pour atteindre vos objectifs de fitness</p>
            <button class="btn btn-primary" id="discoverOffers">Découvrir nos offres</button>
        </div>
    </section><br><br>
    <main>
        <section id="equipements">
            <div class="container">
                <h2 class="mb-4">Équipements de pointe</h2>
                <div class="row">
                    <div class="col-md-4">
                        <img src="images/equipement1.jpg" alt="Équipement 1" class="img-fluid">
                        <h3>Équipement 1</h3>
                        <p>Lorem ipsum dolor sit amet, consectetur
                            adipiscing elit. Sed sit amet nulla auctor,
                            vestibulum magna sed, convallis ex.</p>
                    </div>
                    <div class="col-md-4">
                        <img src="images/equipement2.jpg" alt="Équipement 2" class="img-fluid">
                        <h3>Équipement 2</h3>
                        <p>Lorem ipsum dolor sit amet, consectetur
                            adipiscing elit. Sed sit amet nulla auctor,
                            vestibulum magna sed, convallis ex.</p>
                    </div>
                    <div class="col-md-4">
                        <img src="images/equipement3.jpg" alt="Équipement 3" class="img-fluid">
                        <h3>Équipement 3</h3>
                        <p>Lorem ipsum dolor sit amet, consectetur
                            adipiscing elit. Sed sit amet nulla auctor,
                            vestibulum magna sed, convallis ex.</p>
                    </div>
                </div>
            </div>
        </section>
        <section id="activites">
            <div class="container">
                <h2 class="mb-4">Activités</h2>
                <div class="row">
                    <div class="col-md-4">
                        <img src="images/activite1.jpg" alt="Activité 1" class="img-fluid">
                        <h3>Activité 1</h3>
                        <p>Lorem ipsum dolor sit amet, consectetur
                            adipiscing elit. Sed sit amet nulla auctor,
                            vestibulum magna sed, convallis ex.</p>
                    </div>
                    <div class="col-md-4">
                        <img src="images/activite2.jpg" alt="Activité 2" class="img-fluid">
                        <h3>Activité 2</h3>
                        <p>Lorem ipsum dolor sit amet, consectetur
                            adipiscing elit. Sed sit amet nulla auctor,
                            vestibulum magna sed, convallis ex.</p>
                    </div>
                    <div class="col-md-4">
                        <img src="images/activite3.jpg" alt="Activité 3" class="img-fluid">
                        <h3>Activité 3</h3>
                        <p>Lorem ipsum dolor sit amet, consectetur
                            adipiscing elit. Sed sit amet nulla auctor,
                            vestibulum magna sed, convallis ex.</p>
                    </div>
                </div>
            </div>
        </section>
        <section id="nos-coach">
            <div class="container">
                <h2 class="mb-4">Nos coach</h2>
                <div class="coach-slider">
                    <button class="prev-button">&larr;</button>
                    <button class="next-button">&rarr;</button>
                    <div class="coach-item">
                        <img src="images/coach1.jpg" alt="Coach 1" class="img-fluid">
                        <h3>John</h3>
                    </div>
                    <div class="coach-item">
                        <img src="images/coach2.jpg" alt="Coach 2" class="img-fluid">
                        <h3>Naj</h3>
                    </div>
                    <div class="coach-item">
                        <img src="images/coach3.jpg" alt="Coach 3" class="img-fluid">
                        <h3>Rayn</h3>
                    </div>
                    <div class="coach-item">
                        <img src="images/coach4.jpg" alt="Coach 4" class="img-fluid">
                        <h3>Rick</h3>
                    </div>

                </div>
            </div>
        </section>

        <section id="tarifs">

            <!-- Texte attractif avec animation -->
            <div class="tarifs-intro">
                <h1>Ne manquez pas nos offres exceptionnelles !</h1>
                <p>
                    Découvrez un abonnement fitness sur mesure, adapté à vos
                    besoins. Offres limitées, inscrivez-vous dès maintenant
                    pour profiter de nos tarifs exclusifs et améliorer votre
                    style de vie !
                </p>
                <a href="#tarifs" class="btn btn-login" id="btn-inscription">Je
                    m'inscris maintenant</a>
            </div>

            <!-- Conteneur des boîtes tarifaires -->
            <div class="pricing-container">
                <!-- Box Mensuel -->
                <div class="pricing-box mensuel">
                    <h2>MENSUEL</h2>
                    <p class="price">€19,99<span>/ mois</span></p>
                    <p class="offer">Profitez de 1 semaine offerte !</p>
                    <ul class="features">
                        <li>Entraînement illimité</li>
                        <li>Accès à toutes les salles</li>
                        <li>Coach disponible</li>
                    </ul>
                    <button class="btn btn-login">Choisir Mensuel</button>
                    <p class="fee">€0 de frais d'inscription</p>
                </div>

                <!-- Box Annuel -->
                <div class="pricing-box annuel">
                    <h2>ANNUEL</h2>
                    <p class="price">€14,99<span>/ mois</span></p>
                    <p class="offer">Profitez de 2 semaines offertes !</p>
                    <ul class="features">
                        <li>Entraînement illimité</li>
                        <li>Accès à toutes les salles</li>
                        <li>Accès aux cours en ligne</li>
                    </ul>
                    <button class="btn btn-login">Choisir Annuel</button>
                    <p class="fee">€29,99 de frais d'inscription</p>
                </div>

                <!-- Box Annuel Pro -->
                <div class="pricing-box pro">
                    <h2>ANNUEL PRO</h2>
                    <p class="price">€29,99<span>/ mois</span></p>
                    <p class="offer">Idéal pour les professionnels</p>
                    <ul class="features">
                        <li>Entraînement illimité</li>
                        <li>Accès VIP</li>
                        <li>Coaching personnalisé</li>
                    </ul>
                    <button class="btn btn-login">Choisir Pro</button>
                    <p class="fee">€49,99 de frais d'inscription</p>
                </div>
            </div>

        </section>

        <section id="contact">
            <div class="container">
                <h2 class="mb-4">Contact</h2>
                <div class="row">
                    <div class="col-md-6">
                        <form id="contactForm" action="contact_form_handler.php" method="POST">
                            <div class=" form-group">
                                <label for="nom">Nom</label>
                                <input type="text" class="form-control" id="nom" name="nom"
                                    placeholder="Entrez votre nom">
                            </div>
                            <div class="form-group">
                                <label for="email">Email</label>
                                <input type="email" class="form-control" id="email" name="email"
                                    placeholder=" Entrez votre email">
                            </div>
                            <div class="form-group">
                                <label for="message">Message</label>
                                <textarea class="form-control" id="message" name="message" ows="3"></textarea>
                            </div>
                            <button type="submit" class="btn btn-primary">Envoyer</button>
                        </form>
                    </div>
                    <div class="col-md-6">
                        <iframe
                            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2937.278712317585!2d2.352180615619999!3d48.85837007923153!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x47e66e1f06e2b70f%3A0x40b82c3688c9460!2sTour%20Eiffel!5e0!3m2!1sfr!2sfr!4v1677856550448!5m2!1sfr!2sfr"
                            width="100%" height="450" style="border:0;" allowfullscreen loading="lazy"
                            referrerpolicy="no-referrer-when-downgrade"></iframe>
                    </div>
                </div>
            </div>
        </section>
        <!-- Boîte de dialogue de connexion -->
        <div id="loginModal" class="modal">
            <div class="modal-content">
                <span class="close">&times;</span>
                <h2>Connexion</h2>
                <form id="loginForm" action="login.php" method="POST">
                    <label for="username">Nom d'utilisateur :</label>
                    <input type="text" id="username" name="username" required
                        placeholder="Entrez votre nom d'utilisateur">
                    <label for="loginPassword">Mot de passe :</label>
                    <div style="position: relative;">
                        <input type="password" id="loginPassword" name="password" required
                            placeholder="Entrez votre mot de passe">
                        <span id="toggleLoginPassword"
                            style="position: absolute; right: 10px; top: 50%; transform: translateY(-50%); cursor: pointer;">
                            👁️
                        </span>
                    </div>

                    <button type="submit" class="btn btn-primary">Se connecter</button>
                    <!-- Bouton pour afficher la boîte d'inscription -->
                    <p id="inscrire">Vous n'avez pas de compte ?
                        <button id="showRegister" class="btn btn-secondary">S'inscrire</button>
                    </p>
                    <p><a href="#" id="forgotPassword">Mot de passe oublié ?</a></p>
                </form>
            </div>
        </div>

        <!-- Boîte de dialogue d'inscription -->
        <div id="registerModal" class="modal">
            <div class="modal-content">
                <span class="close">&times;</span>
                <h2 id="registerTitle">Inscription</h2>
                <form id="registerForm" action="register.php" method="POST">
                    <label for="nom">Nom :</label>
                    <input type="text" id="nom" name="nom" required placeholder="Entrez votre nom">

                    <label for="prenom">Prénom :</label>
                    <input type="text" id="prenom" name="prenom" required placeholder="Entrez votre prénom">

                    <label for="email">Adresse email :</label>
                    <input type="email" id="email" name="email" required placeholder="Entrez votre adresse email">

                    <label for="contact">Contact :</label>
                    <input type="tel" id="registerContact" name="contact" required placeholder="Entrez votre contact">

                    <label for="adresse">Adresse :</label>
                    <input type="text" id="adresse" name="adresse" required placeholder="Entrez votre adresse">

                    <label for="ville">Ville :</label>
                    <input type="text" id="ville" name="ville" required placeholder="Entrez votre ville">

                    <label for="codePostale">Code postal :</label>
                    <input type="text" id="codePostale" name="code_postal" required
                        placeholder="Entrez votre code postal">

                    <!-- Champ pour le nom d'utilisateur -->
                    <label for="username">Nom d'utilisateur :</label>
                    <input type="text" id="username" name="username" required placeholder="Créez un nom d'utilisateur">

                    <label for="password">Mot de passe :</label>
                    <div style="position: relative; width: 100%;">
                        <input type="password" id="password1" name="password" required
                            placeholder="Entrez votre mot de passe" style="width: 100%; padding-right: 40px;">
                        <span id="togglePassword"
                            style="position: absolute; right: 10px; top: 50%; transform: translateY(-50%); cursor: pointer; font-size: 18px;">
                            👁️
                        </span>
                    </div>
                    <label for="confirmPassword">Confirmez le mot de passe :</label>
                    <div style="position: relative;">
                        <input type="password" id="confirmPassword" required placeholder="Confirmez votre mot de passe">
                        <span id="toggleConfirmPassword"
                            style="position: absolute; right: 10px; top: 50%; transform: translateY(-50%); cursor: pointer;">
                            👁️
                            <!-- Icône d'œil -->
                        </span>
                    </div>

                    <!-- Bouton pour s'inscrire -->
                    <button type="submit" class="btn btn-primary">S'inscrire</button>

                    <!-- Zone pour afficher les messages d'erreur -->
                    <p id="errorMessage" style="color: red; display: none;">Les mots de passe ne correspondent pas.</p>
                </form>

            </div>
        </div>
    </main>
    <footer>
        <div class="social-media">
            <a href="https://x.com" target="_blank" class="social-icon">
                <img src="images/twitter.jpg" alt="X" />
            </a>
            <a href="https://instagram.com" target="_blank" class="social-icon">
                <img src="images/instagram.jpg" alt="Instagram" />
            </a>
            <a href="https://facebook.com" target="_blank" class="social-icon">
                <img src="images/fb.png" alt="Facebook" />
            </a>
            <a href="https://whatsapp.com" target="_blank" class="social-icon">
                <img src="images/whatsapp.jpg" alt="whatsapp" />
            </a>
        </div>
        <p id="reserve">© 2024 - Votre Entreprise. Tous droits réservés.</p>
    </footer>

    <script src="https://code.jquery.com/jquery-3.2.1.slim.min.js"
        integrity="sha384-KJ3o2DKtIkvYIK3UENzmM7KCkRr/rE9/Qpg6aAZGJwFDMVNA/GpGFF93hXpG5KkN" crossorigin="anonymous">
    </script>

    <script>
    document.addEventListener("DOMContentLoaded", function() {
        var coachSlider = document.querySelector(".coach-slider");
        var coachItems = coachSlider.querySelectorAll(".coach-item");
        var prevButton = document.querySelector(".prev-button");
        var nextButton = document.querySelector(".next-button");
        var currentIndex = 0;

        // Afficher uniquement l'image active
        function showCoach(index) {
            coachItems.forEach(function(item, i) {
                item.classList.remove("active");
                if (i === index) {
                    item.classList.add("active");
                }
            });
        }

        // Bouton gauche
        function slideLeft() {
            currentIndex = (currentIndex - 1 + coachItems.length) % coachItems.length;
            showCoach(currentIndex);
        }

        // Bouton droit
        function slideRight() {
            currentIndex = (currentIndex + 1) % coachItems.length;
            showCoach(currentIndex);
        }

        // Afficher le premier coach par défaut
        showCoach(currentIndex);

        // Ajouter des événements aux boutons
        prevButton.addEventListener("click", slideLeft);
        nextButton.addEventListener("click", slideRight);
    });
    </script>
    <script>
    document.addEventListener("DOMContentLoaded", function() {
        const themeToggle = document.getElementById("themeToggle");
        const body = document.body;

        // Vérifiez si un mode est déjà enregistré dans le stockage local
        const savedTheme = localStorage.getItem("theme");
        if (savedTheme === "dark") {
            body.classList.add("dark-mode");
            themeToggle.textContent = "Clair";
        }

        // Basculer entre les modes
        themeToggle.addEventListener("click", function() {
            body.classList.toggle("dark-mode");
            const isDarkMode = body.classList.contains("dark-mode");

            // Mettre à jour le texte du bouton
            themeToggle.textContent = isDarkMode ? "Clair" : "Sombre";

            // Enregistrer le mode dans le stockage local
            localStorage.setItem("theme", isDarkMode ? "dark" : "light");
        });
    });
    </script>
    <script>
    document.querySelector('.btn').addEventListener('click', function(e) {
        e.preventDefault(); // Empêche le comportement par défaut
        const tarifsSection = document.getElementById('tarifs'); // Section des tarifs
        const offset = -50; // Décalage pour éviter que le haut des boîtes soit coupé

        // Calcul pour afficher toute la section des box
        const topPosition = tarifsSection.offsetTop + offset;

        window.scrollTo({
            top: topPosition,
            behavior: 'smooth'
        });
    });
    </script>
    <script>
    document.addEventListener("DOMContentLoaded", function() {
        const loginButton = document.getElementById("loginButton");
        const loginModal = document.getElementById("loginModal");
        const closeButtons = document.querySelectorAll(".close");

        // Ouvrir la boîte de dialogue de connexion
        loginButton.addEventListener("click", function() {
            loginModal.style.display = "flex";
        });

        // Fermer la boîte de dialogue lorsqu'on clique sur la croix
        closeButtons.forEach(function(btn) {
            btn.addEventListener("click", function() {
                loginModal.style.display = "none";
            });
        });

        // Fermer la boîte de dialogue lorsqu'on clique en dehors du contenu
        window.addEventListener("click", function(event) {
            if (event.target === loginModal) {
                loginModal.style.display = "none";
            }
        });
    });
    </script>
    <script>
    document.addEventListener("DOMContentLoaded", function() {
        const loginModal = document.getElementById("loginModal");
        const registerModal = document.getElementById("registerModal");
        const showRegisterButton = document.getElementById("showRegister");
        const closeButtons = document.querySelectorAll(".close");

        // Lorsque l'utilisateur clique sur "S'inscrire"
        showRegisterButton.addEventListener("click", function() {
            loginModal.style.display = "none"; // Masque la boîte de connexion
            registerModal.style.display = "flex"; // Affiche la boîte d'inscription
        });

        // Fermer les boîtes de dialogue lorsqu'on clique sur la croix
        closeButtons.forEach(function(btn) {
            btn.addEventListener("click", function() {
                loginModal.style.display = "none";
                registerModal.style.display = "none";
            });
        });

        // Fermer les boîtes de dialogue lorsqu'on clique en dehors
        window.addEventListener("click", function(event) {
            if (event.target === loginModal) {
                loginModal.style.display = "none";
            }
            if (event.target === registerModal) {
                registerModal.style.display = "none";
            }
        });
    });
    </script>
    <script>
    document.addEventListener("DOMContentLoaded", function() {
        // Références aux éléments
        const loginModal = document.getElementById("loginModal");
        const loginButtons = document.querySelectorAll(".btn-login");

        // Affiche la boîte de connexion lorsque l'un des boutons est cliqué
        loginButtons.forEach(button => {
            button.addEventListener("click", function() {
                loginModal.style.display = "flex"; // Affiche la boîte de connexion
            });
        });

        // Fermer la boîte de connexion en cliquant sur la croix ou en dehors
        const closeButton = loginModal.querySelector(".close");
        closeButton.addEventListener("click", function() {
            loginModal.style.display = "none";
        });
        window.addEventListener("click", function(event) {
            if (event.target === loginModal) {
                loginModal.style.display = "none";
            }
        });
    });
    </script>
    <script>
    document.addEventListener("DOMContentLoaded", function() {
        const discoverButton = document.getElementById("discoverOffers");
        const tarifsSection = document.getElementById("tarifs");

        discoverButton.addEventListener("click", function() {
            // Défilement fluide vers la section "tarifs"
            tarifsSection.scrollIntoView({
                behavior: "smooth",
                block: "start"
            });
        });
    });
    </script>
    <script>
    document.getElementById('toggleLoginPassword').addEventListener('click', function() {
        const passwordField = document.getElementById('loginPassword');
        const toggleIcon = document.getElementById('toggleLoginPassword');

        // Vérifiez si le champ de mot de passe est de type "password"
        if (passwordField.type === 'password') {
            // Changer le type en "text" pour afficher le mot de passe
            passwordField.type = 'text';
            // Changer l'icône (facultatif)
            toggleIcon.textContent = '🙈';
        } else {
            // Changer le type en "password" pour cacher le mot de passe
            passwordField.type = 'password';
            // Remettre l'icône d'origine (facultatif)
            toggleIcon.textContent = '👁️';
        }
    });
    </script>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/js/intlTelInput.min.js"></script>
    <script>
    document.addEventListener("DOMContentLoaded", function() {
        const registerContactInput = document.querySelector("#registerContact");

        if (registerContactInput) {
            // Initialisation de intl-tel-input
            window.intlTelInput(registerContactInput, {
                initialCountry: "mg", // Définir Madagascar comme pays initial par défaut
                geoIpLookup: function(callback) {
                    fetch("https://ipinfo.io/json?token=YOUR_TOKEN_HERE")
                        .then((response) => response.json())
                        .then((data) => {
                            callback(data.country);
                        })
                        .catch(() => {
                            callback(
                                "mg"
                            ); // Valeur par défaut si la localisation échoue (Madagascar ici)
                        });
                },
                utilsScript: "https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/js/utils.js",
                preferredCountries: ["mg", "fr", "us",
                    "gb"
                ], // Ajout de Madagascar à la liste des pays préférés
                separateDialCode: true, // Sépare l'indicatif du numéro de téléphone
            });

            // Limitation des caractères à seulement des chiffres
            registerContactInput.addEventListener('input', function() {
                // Remplace tout caractère non numérique par une chaîne vide
                registerContactInput.value = registerContactInput.value.replace(/[^0-9]/g, '');
            });
        }
    });
    </script>

    <script>
    // Sélectionne les éléments nécessaires
    const togglePassword = document.getElementById('togglePassword');
    const password1 = document.getElementById('password1');

    const toggleConfirmPassword = document.getElementById('toggleConfirmPassword');
    const confirmPassword = document.getElementById('confirmPassword');

    // Ajoute un écouteur d'événement pour le champ du mot de passe principal
    togglePassword.addEventListener('click', function() {
        // Vérifie le type d'entrée et le modifie pour afficher ou masquer le mot de passe
        const type = password1.getAttribute('type') === 'password' ? 'text' : 'password';
        password1.setAttribute('type', type);

        // Change l'icône de l'œil en fonction de l'état de visibilité
        this.textContent = type === 'password' ? '👁️' : '🙈';
    });

    // Ajoute un écouteur d'événement pour le champ de confirmation du mot de passe
    toggleConfirmPassword.addEventListener('click', function() {
        // Vérifie le type d'entrée et le modifie pour afficher ou masquer le mot de passe
        const type = confirmPassword.getAttribute('type') === 'password' ? 'text' : 'password';
        confirmPassword.setAttribute('type', type);

        // Change l'icône de l'œil en fonction de l'état de visibilité
        this.textContent = type === 'password' ? '👁️' : '🙈';
    });
    </script>
    <script>
    document.addEventListener("DOMContentLoaded", function() {
        const authButton = document.getElementById("authButton");
        const loginModal = document.getElementById("loginModal");
        const loginForm = document.getElementById("loginForm");

        function checkLoginStatus() {
            fetch("check_session.php") // Vérifie si l'utilisateur est connecté
                .then(response => response.json())
                .then(data => {
                    if (data.loggedIn) {
                        setLoggedInState(data.username);
                    } else {
                        setLoggedOutState();
                    }
                })
                .catch(error => console.error("Erreur:", error));
        }

        function setLoggedInState(username) {
            authButton.textContent = "Déconnexion (" + username + ")";
            authButton.classList.remove("btn-primary");
            authButton.classList.add("btn-danger");
            authButton.dataset.loggedIn = "true"; // Indique que l'utilisateur est connecté
        }

        function setLoggedOutState() {
            authButton.textContent = "Connexion";
            authButton.classList.remove("btn-danger");
            authButton.classList.add("btn-primary");
            authButton.dataset.loggedIn = "false"; // Indique que l'utilisateur est déconnecté
        }

        authButton.addEventListener("click", function() {
            if (authButton.dataset.loggedIn === "true") {
                // Déconnexion
                fetch("logout.php")
                    .then(response => response.json())
                    .then(data => {
                        if (data.status === "success") {
                            setLoggedOutState();
                        }
                    })
                    .catch(error => console.error("Erreur lors de la déconnexion:", error));
            } else {
                // Ouvrir la boîte de dialogue de connexion
                loginModal.style.display = "flex";
            }
        });

        loginForm.addEventListener("submit", function(event) {
            event.preventDefault();

            let formData = new FormData(this);

            fetch("login.php", {
                    method: "POST",
                    body: formData
                })
                .then(response => response.json())
                .then(data => {
                    if (data.status === "success") {
                        setLoggedInState(data.username);
                        loginModal.style.display = "none";
                    } else {
                        alert(data.message);
                    }
                })
                .catch(error => console.error("Erreur:", error));
        });

        // Vérifier l'état de connexion au chargement de la page
        checkLoginStatus();

        // Fermer la boîte de dialogue lorsqu'on clique en dehors du contenu
        window.addEventListener("click", function(event) {
            if (event.target === loginModal) {
                loginModal.style.display = "none";
            }
        });
    });
    </script>
    <script>
    document.addEventListener("DOMContentLoaded", function() {
        const welcomeModal = document.getElementById("welcomeModal");
        const closeWelcome = document.getElementById("closeWelcome");

        if (welcomeModal) {
            welcomeModal.style.display = "block";
        }

        if (closeWelcome) {
            closeWelcome.addEventListener("click", function() {
                welcomeModal.style.display = "none";
            });
        }
    });
    </script>

</html>