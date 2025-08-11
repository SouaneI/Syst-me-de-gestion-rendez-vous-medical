    <!DOCTYPE html>
    <html lang="fr">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Système de Rendez-vous Médicaux</title>
        <script src="https://cdn.tailwindcss.com"></script>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
        <link rel="stylesheet" href="css/style.css">
    </head>

    <body class="bg-gray-50 min-h-screen">
        <!-- Navigation -->
        <nav class="bg-blue-600 text-white shadow-lg">
            <div class="container mx-auto px-4 py-3 flex justify-between items-center">
                <div class="flex items-center space-x-2">
                    <i class="fas fa-hospital text-2xl"></i>
                    <h1 class="text-xl font-bold">Gestion de RV Santé</h1>
                </div>
                <div class="hidden md:flex space-x-6">
                    <a href="index.php" class="hover:text-blue-200 transition">Accueil</a>
                    <a href="service.php" class="hover:text-blue-200 transition">Services</a>
                    <a href="contact.php" class="hover:text-blue-200 transition">Contact</a>
                </div>
                <div class="flex space-x-4">
                    <button id="patient-login-btn"
                        class="bg-white text-blue-600 px-4 py-2 rounded-lg font-medium hover:bg-blue-50 transition"
                        onclick="window.location.href='login.php';">
                        Connexion
                    </button>
                    <button id="doctor-login-btn"
                        class="bg-blue-700 px-4 py-2 rounded-lg font-medium hover:bg-blue-800 transition"
                        onclick="window.location.href='register.php';">
                        Inscription
                    </button>
                </div>
                <button class="md:hidden text-2xl" id="mobile-menu-btn">
                    <i class="fas fa-bars"></i>
                </button>
            </div>
        </nav>
        <!-- Hero Section -->
        <section class="bg-blue-700 text-white py-20">
            <div class="container mx-auto px-4 text-center">
                <h2 class="text-4xl font-bold mb-4">Nos Services Médicaux</h2>
                <p class="text-xl max-w-2xl mx-auto">Des soins de qualité par des professionnels expérimentés dans un
                    environnement moderne et sécurisé.</p>
            </div>
        </section>

        <!-- Emergency Banner -->
        <div class="emergency-banner text-white py-3 text-center">
            <div class="container mx-auto px-4 flex items-center justify-center">
                <i class="fas fa-ambulance text-2xl mr-3"></i>
                <p class="font-bold">URGENCES : 24h/24 - 7j/7 | Appelez le <span class="text-2xl">15</span> ou le <span
                        class="text-2xl">112</span></p>
            </div>
        </div>

        <!-- Services Grid -->
        <section class="py-16">
            <div class="container mx-auto px-4">
                <h2 class="text-3xl font-bold text-center mb-12 text-gray-800">Nos Services Spécialisés</h2>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                    <!-- Service Card 1 -->
                    <div class="service-card bg-white rounded-lg overflow-hidden shadow-md transition-all duration-300">
                        <div class="h-48 bg-blue-600 flex items-center justify-center">
                            <i class="fas fa-heartbeat text-white text-6xl"></i>
                        </div>
                        <div class="p-6">
                            <h3 class="text-xl font-bold mb-3 text-gray-800">Cardiologie</h3>
                            <p class="text-gray-600 mb-4">Diagnostic et traitement des maladies cardiaques avec des
                                équipements de pointe.</p>
                            <button class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 transition">En
                                savoir plus</button>
                        </div>
                    </div>

                    <!-- Service Card 2 -->
                    <div class="service-card bg-white rounded-lg overflow-hidden shadow-md transition-all duration-300">
                        <div class="h-48 bg-green-600 flex items-center justify-center">
                            <i class="fas fa-brain text-white text-6xl"></i>
                        </div>
                        <div class="p-6">
                            <h3 class="text-xl font-bold mb-3 text-gray-800">Neurologie</h3>
                            <p class="text-gray-600 mb-4">Prise en charge des troubles du système nerveux par des
                                spécialistes reconnus.</p>
                            <button class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700 transition">En
                                savoir plus</button>
                        </div>
                    </div>

                    <!-- Service Card 3 -->
                    <div class="service-card bg-white rounded-lg overflow-hidden shadow-md transition-all duration-300">
                        <div class="h-48 bg-purple-600 flex items-center justify-center">
                            <i class="fas fa-baby text-white text-6xl"></i>
                        </div>
                        <div class="p-6">
                            <h3 class="text-xl font-bold mb-3 text-gray-800">Pédiatrie</h3>
                            <p class="text-gray-600 mb-4">Soins adaptés aux enfants dans un environnement chaleureux et
                                rassurant.</p>
                            <button class="bg-purple-600 text-white px-4 py-2 rounded hover:bg-purple-700 transition">En
                                savoir plus</button>
                        </div>
                    </div>

                    <!-- Service Card 4 -->
                    <div class="service-card bg-white rounded-lg overflow-hidden shadow-md transition-all duration-300">
                        <div class="h-48 bg-red-500 flex items-center justify-center">
                            <i class="fas fa-x-ray text-white text-6xl"></i>
                        </div>
                        <div class="p-6">
                            <h3 class="text-xl font-bold mb-3 text-gray-800">Radiologie</h3>
                            <p class="text-gray-600 mb-4">Imagerie médicale de haute technologie pour un diagnostic
                                précis.</p>
                            <button class="bg-red-500 text-white px-4 py-2 rounded hover:bg-red-600 transition">En
                                savoir plus</button>
                        </div>
                    </div>

                    <!-- Service Card 5 -->
                    <div class="service-card bg-white rounded-lg overflow-hidden shadow-md transition-all duration-300">
                        <div class="h-48 bg-yellow-500 flex items-center justify-center">
                            <i class="fas fa-bone text-white text-6xl"></i>
                        </div>
                        <div class="p-6">
                            <h3 class="text-xl font-bold mb-3 text-gray-800">Orthopédie</h3>
                            <p class="text-gray-600 mb-4">Traitement des troubles musculo-squelettiques et chirurgie
                                orthopédique.</p>
                            <button class="bg-yellow-500 text-white px-4 py-2 rounded hover:bg-yellow-600 transition">En
                                savoir plus</button>
                        </div>
                    </div>

                    <!-- Service Card 6 -->
                    <div class="service-card bg-white rounded-lg overflow-hidden shadow-md transition-all duration-300">
                        <div class="h-48 bg-pink-500 flex items-center justify-center">
                            <i class="fas fa-eye text-white text-6xl"></i>
                        </div>
                        <div class="p-6">
                            <h3 class="text-xl font-bold mb-3 text-gray-800">Ophtalmologie</h3>
                            <p class="text-gray-600 mb-4">Soins oculaires complets et chirurgie des yeux avec
                                technologies laser.</p>
                            <button class="bg-pink-500 text-white px-4 py-2 rounded hover:bg-pink-600 transition">En
                                savoir plus</button>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Testimonials -->
        <section class="py-16 bg-white">
            <div class="container mx-auto px-4">
                <h2 class="text-3xl font-bold text-center mb-12 text-gray-800">Témoignages de patients</h2>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    <!-- Testimonial 1 -->
                    <div class="bg-gray-50 p-6 rounded-lg shadow">
                        <div class="flex items-center mb-4">
                            <div
                                class="w-12 h-12 rounded-full bg-blue-200 flex items-center justify-center text-blue-700 font-bold mr-4">
                                JD</div>
                            <div>
                                <h4 class="font-bold">Jean Dupont</h4>
                                <div class="flex text-yellow-400">
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                </div>
                            </div>
                        </div>
                        <p class="text-gray-600 italic">"Excellent service en cardiologie. Le personnel est attentionné
                            et professionnel. Je recommande vivement cet hôpital."</p>
                    </div>

                    <!-- Testimonial 2 -->
                    <div class="bg-gray-50 p-6 rounded-lg shadow">
                        <div class="flex items-center mb-4">
                            <div
                                class="w-12 h-12 rounded-full bg-green-200 flex items-center justify-center text-green-700 font-bold mr-4">
                                ML</div>
                            <div>
                                <h4 class="font-bold">Marie Lambert</h4>
                                <div class="flex text-yellow-400">
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star-half-alt"></i>
                                </div>
                            </div>
                        </div>
                        <p class="text-gray-600 italic">"Ma fille a été prise en charge rapidement en pédiatrie. Les
                            médecins ont été très rassurants et compétents."</p>
                    </div>

                    <!-- Testimonial 3 -->
                    <div class="bg-gray-50 p-6 rounded-lg shadow">
                        <div class="flex items-center mb-4">
                            <div
                                class="w-12 h-12 rounded-full bg-purple-200 flex items-center justify-center text-purple-700 font-bold mr-4">
                                PT</div>
                            <div>
                                <h4 class="font-bold">Pauline Tremblay</h4>
                                <div class="flex text-yellow-400">
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                </div>
                            </div>
                        </div>
                        <p class="text-gray-600 italic">"L'équipe d'orthopédie m'a aidé à retrouver ma mobilité après
                            mon accident. Un grand merci pour leur professionnalisme."</p>
                    </div>
                </div>
            </div>
        </section>
        <!-- Footer -->
        <footer class="bg-gray-800 text-white py-12">
            <div class="container mx-auto px-4">
                <div class="grid md:grid-cols-4 gap-8">
                    <div>
                        <h3 class="text-xl font-bold mb-4">Gestion de RV Santé</h3>
                        <p class="text-gray-400">Centre médical offrant des soins de qualité avec une équipe de
                            professionnels dévoués.</p>
                    </div>
                    <div>
                        <h4 class="font-semibold mb-4">Liens rapides</h4>
                        <ul class="space-y-2">
                            <li><a href="index.php" class="text-gray-400 hover:text-white transition">Accueil</a></li>
                            <li><a href="service.php" class="text-gray-400 hover:text-white transition">Services</a>
                            </li>
                            <li><a href="contact.php" class="text-gray-400 hover:text-white transition">Contact</a></li>
                        </ul>
                    </div>
                    <div>
                        <h4 class="font-semibold mb-4">Contact</h4>
                        <ul class="space-y-2 text-gray-400">
                            <li class="flex items-center"><i class="fas fa-map-marker-alt mr-2"></i> université iba der
                                tiam
                                de thiès,
                                Paris</li>
                            <li class="flex items-center"><i class="fas fa-phone mr-2"></i>77 269 17 98</li>
                            <li class="flex items-center"><i class="fas fa-envelope mr-2"></i> contact@RVsanté.sn</li>
                        </ul>
                    </div>
                    <div>
                        <h4 class="font-semibold mb-4">Horaires</h4>
                        <ul class="space-y-2 text-gray-400">
                            <li>Lun-Ven: 8h-20h</li>
                            <li>Sam: 9h-18h</li>
                            <li>Dim: Urgences uniquement</li>
                        </ul>
                    </div>
                </div>
                <div class="border-t border-gray-700 mt-8 pt-8 text-center text-gray-400">
                    <p>&copy; 2025 Gestion de RV Santé. Tous droits réservés.</p>
                </div>
            </div>
        </footer>
    </body>

    </html>