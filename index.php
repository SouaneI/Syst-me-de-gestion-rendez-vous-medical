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
    <section class="bg-gradient-to-r from-blue-500 to-blue-700 text-white py-16">
        <div class="container mx-auto px-4 text-center"
            style="background-image: url('image/Hospital.jpeg'); height: 500px;">
            <h2 class="text-4xl font-bold mb-4">Prenez rendez-vous en ligne</h2>
            <p class="text-xl mb-8 max-w-2xl mx-auto">Réservez facilement vos consultations médicales avec nos
                professionnels de santé.</p>
            <button id="book-appointment-btn"
                class="bg-white text-blue-600 px-8 py-3 rounded-lg font-bold text-lg hover:bg-blue-50 transition shadow-lg">
                RV Santé SN
            </button>
        </div>
    </section>

    <!-- Main Content -->
    <main class="container mx-auto px-4 py-12">
        <!-- Services Section -->
        <section class="mb-16">
            <h2 class="text-3xl font-bold text-center mb-12 text-gray-800">Nos Services Médicaux</h2>
            <div class="grid md:grid-cols-3 gap-8">
                <div class="bg-white p-6 rounded-xl shadow-md hover:shadow-lg transition">
                    <div class="text-blue-500 mb-4">
                        <i class="fas fa-heartbeat text-4xl"></i>
                    </div>
                    <h3 class="text-xl font-semibold mb-3">Cardiologie</h3>
                    <p class="text-gray-600">Consultations et suivi des maladies cardiovasculaires avec nos cardiologues
                        expérimentés.</p>
                </div>
                <div class="bg-white p-6 rounded-xl shadow-md hover:shadow-lg transition">
                    <div class="text-blue-500 mb-4">
                        <i class="fas fa-brain text-4xl"></i>
                    </div>
                    <h3 class="text-xl font-semibold mb-3">Neurologie</h3>
                    <p class="text-gray-600">Diagnostic et traitement des troubles du système nerveux par des
                        spécialistes qualifiés.</p>
                </div>
                <div class="bg-white p-6 rounded-xl shadow-md hover:shadow-lg transition">
                    <div class="text-blue-500 mb-4">
                        <i class="fas fa-bone text-4xl"></i>
                    </div>
                    <h3 class="text-xl font-semibold mb-3">Orthopédie</h3>
                    <p class="text-gray-600">Prise en charge des problèmes musculo-squelettiques avec nos chirurgiens
                        orthopédistes.</p>
                </div>
            </div>
        </section>

        <!-- Doctors Section -->
        <section class="mb-16">
            <h2 class="text-3xl font-bold text-center mb-12 text-gray-800">Nos Médecins</h2>
            <div class="grid md:grid-cols-3 gap-8">
                <div class="bg-white rounded-xl overflow-hidden shadow-md hover:shadow-lg transition">
                    <img src="image/Medicin1.jpeg" alt="Dr. Niang" class="w-full h-64 object-cover">
                    <div class="p-6">
                        <h3 class="text-xl font-semibold mb-1">Dr. Yaye Sophie Niang</h3>
                        <p class="text-blue-600 mb-3">Cardiologue</p>
                        <p class="text-gray-600 mb-4">Spécialiste des maladies cardiovasculaires avec plus de 08 ans
                            d'expérience.</p>
                    </div>
                </div>
                <div class="bg-white rounded-xl overflow-hidden shadow-md hover:shadow-lg transition">
                    <img src="image/Medicin2.jpg" alt="Dr. Ndour" class="w-full h-64 object-cover">
                    <div class="p-6">
                        <h3 class="text-xl font-semibold mb-1">Dr. Codou Ndour</h3>
                        <p class="text-blue-600 mb-3">Neurologue</p>
                        <p class="text-gray-600 mb-4">Expert en troubles neurologiques et maladies neurodégénératives.
                        </p>
                    </div>
                </div>
                <div class="bg-white rounded-xl overflow-hidden shadow-md hover:shadow-lg transition">
                    <img src="image/Medicin3.jpeg" alt="Dr. Sambou" class="w-full h-64 object-cover">
                    <div class="p-6">
                        <h3 class="text-xl font-semibold mb-1">Dr. Ndeye Fatou Fall</h3>
                        <p class="text-blue-600 mb-3">Orthopédiste</p>
                        <p class="text-gray-600 mb-4">Chirurgienne spécialisée en traumatologie et chirurgie du rachis.
                        </p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Testimonials -->
        <section>
            <h2 class="text-3xl font-bold text-center mb-12 text-gray-800">Témoignages</h2>
            <div class="grid md:grid-cols-2 gap-8">
                <div class="bg-white p-8 rounded-xl shadow-md">
                    <div class="flex items-center mb-4">
                        <div class="text-yellow-400 mr-2">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                        </div>
                    </div>
                    <p class="text-gray-600 mb-6">"La prise de rendez-vous en ligne est très pratique. J'ai pu choisir
                        un créneau qui correspondait à mon emploi du temps sans avoir à appeler."</p>
                    <div class="flex items-center">
                        <img src="https://randomuser.me/api/portraits/women/32.jpg" alt="Claire D."
                            class="w-12 h-12 rounded-full mr-4">
                        <div>
                            <h4 class="font-semibold">Claire D.</h4>
                            <p class="text-gray-500 text-sm">Patient</p>
                        </div>
                    </div>
                </div>
                <div class="bg-white p-8 rounded-xl shadow-md">
                    <div class="flex items-center mb-4">
                        <div class="text-yellow-400 mr-2">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star-half-alt"></i>
                        </div>
                    </div>
                    <p class="text-gray-600 mb-6">"En tant que médecin, ce système me permet de mieux gérer mon planning
                        et de réduire les rendez-vous manqués grâce aux rappels automatiques."</p>
                    <div class="flex items-center">
                        <img src="https://randomuser.me/api/portraits/men/44.jpg" alt="Dr. Thomas L."
                            class="w-12 h-12 rounded-full mr-4">
                        <div>
                            <h4 class="font-semibold">Dr. Thomas L.</h4>
                            <p class="text-gray-500 text-sm">Médecin généraliste</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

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
                        <li><a href="service.php" class="text-gray-400 hover:text-white transition">Services</a></li>
                        <li><a href="contact.php" class="text-gray-400 hover:text-white transition">Contact</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="font-semibold mb-4">Contact</h4>
                    <ul class="space-y-2 text-gray-400">
                        <li class="flex items-center"><i class="fas fa-map-marker-alt mr-2"></i> université iba der tiam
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

    <!-- Step 2: Select Doctor (hidden initially) -->
    <div id="step-2" class="hidden">
        <h4 class="text-lg font-semibold mb-4 text-gray-700">2. Choisissez un médecin</h4>
        <div class="space-y-3">
            <div
                class="flex items-center p-4 border rounded-lg cursor-pointer hover:bg-blue-50 transition doctor-option">
                <img src="https://images.unsplash.com/photo-1559839734-2b71ea197ec2?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=100&q=80"
                    alt="Dr. Sophie Martin" class="w-12 h-12 rounded-full mr-4">
                <div>
                    <h5 class="font-medium">Dr. Sophie Martin</h5>
                    <p class="text-sm text-gray-500">Cardiologue</p>
                </div>
            </div>
            <div
                class="flex items-center p-4 border rounded-lg cursor-pointer hover:bg-blue-50 transition doctor-option">
                <img src="https://images.unsplash.com/photo-1622253692010-333f2da6031d?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=100&q=80"
                    alt="Dr. Jean Dupont" class="w-12 h-12 rounded-full mr-4">
                <div>
                    <h5 class="font-medium">Dr. Jean Dupont</h5>
                    <p class="text-sm text-gray-500">Neurologue</p>
                </div>
            </div>
            <div
                class="flex items-center p-4 border rounded-lg cursor-pointer hover:bg-blue-50 transition doctor-option">
                <img src="https://images.unsplash.com/photo-1594824476967-48c8b964273f?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=100&q=80"
                    alt="Dr. Marie Leroy" class="w-12 h-12 rounded-full mr-4">
                <div>
                    <h5 class="font-medium">Dr. Marie Leroy</h5>
                    <p class="text-sm text-gray-500">Orthopédiste</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Step 3: Select Date & Time (hidden initially) -->
    <div id="step-3" class="hidden">
        <h4 class="text-lg font-semibold mb-4 text-gray-700">3. Choisissez une date et heure</h4>

        <div class="mb-6">
            <div class="flex justify-between items-center mb-4">
                <h5 class="font-medium">Calendrier</h5>
                <div class="flex space-x-2">
                    <button class="p-1 rounded-full hover:bg-gray-100">
                        <i class="fas fa-chevron-left"></i>
                    </button>
                    <span class="font-medium">Juillet 2023</span>
                    <button class="p-1 rounded-full hover:bg-gray-100">
                        <i class="fas fa-chevron-right"></i>
                    </button>
                </div>
            </div>

            <div class="grid grid-cols-7 gap-2 text-center mb-2">
                <div class="text-sm font-medium text-gray-500">Lun</div>
                <div class="text-sm font-medium text-gray-500">Mar</div>
                <div class="text-sm font-medium text-gray-500">Mer</div>
                <div class="text-sm font-medium text-gray-500">Jeu</div>
                <div class="text-sm font-medium text-gray-500">Ven</div>
                <div class="text-sm font-medium text-gray-500">Sam</div>
                <div class="text-sm font-medium text-gray-500">Dim</div>
            </div>

            <div class="grid grid-cols-7 gap-2">
                <div class="calendar-day disabled text-gray-300 p-2 rounded-lg">26</div>
                <div class="calendar-day disabled text-gray-300 p-2 rounded-lg">27</div>
                <div class="calendar-day disabled text-gray-300 p-2 rounded-lg">28</div>
                <div class="calendar-day disabled text-gray-300 p-2 rounded-lg">29</div>
                <div class="calendar-day disabled text-gray-300 p-2 rounded-lg">30</div>
                <div class="calendar-day p-2 rounded-lg">1</div>
                <div class="calendar-day p-2 rounded-lg">2</div>
                <div class="calendar-day p-2 rounded-lg">3</div>
                <div class="calendar-day p-2 rounded-lg">4</div>
                <div class="calendar-day p-2 rounded-lg">5</div>
                <div class="calendar-day p-2 rounded-lg">6</div>
                <div class="calendar-day p-2 rounded-lg">7</div>
                <div class="calendar-day p-2 rounded-lg">8</div>
                <div class="calendar-day p-2 rounded-lg">9</div>
                <div class="calendar-day p-2 rounded-lg">10</div>
                <div class="calendar-day p-2 rounded-lg">11</div>
                <div class="calendar-day p-2 rounded-lg">12</div>
                <div class="calendar-day p-2 rounded-lg">13</div>
                <div class="calendar-day p-2 rounded-lg">14</div>
                <div class="calendar-day selected bg-blue-100 text-blue-600 font-medium p-2 rounded-lg">15
                </div>
                <div class="calendar-day p-2 rounded-lg">16</div>
                <div class="calendar-day p-2 rounded-lg">17</div>
                <div class="calendar-day p-2 rounded-lg">18</div>
                <div class="calendar-day p-2 rounded-lg">19</div>
                <div class="calendar-day p-2 rounded-lg">20</div>
                <div class="calendar-day p-2 rounded-lg">21</div>
                <div class="calendar-day p-2 rounded-lg">22</div>
                <div class="calendar-day p-2 rounded-lg">23</div>
                <div class="calendar-day p-2 rounded-lg">24</div>
                <div class="calendar-day p-2 rounded-lg">25</div>
                <div class="calendar-day p-2 rounded-lg">26</div>
                <div class="calendar-day p-2 rounded-lg">27</div>
                <div class="calendar-day p-2 rounded-lg">28</div>
                <div class="calendar-day p-2 rounded-lg">29</div>
                <div class="calendar-day p-2 rounded-lg">30</div>
                <div class="calendar-day p-2 rounded-lg">31</div>
                <div class="calendar-day disabled text-gray-300 p-2 rounded-lg">1</div>
            </div>
        </div>

        <div>
            <h5 class="font-medium mb-3">Créneaux disponibles</h5>
            <div class="grid grid-cols-3 gap-3">
                <div class="time-slot p-2 border rounded-lg text-center cursor-pointer hover:border-blue-500">
                    09:00</div>
                <div class="time-slot p-2 border rounded-lg text-center cursor-pointer hover:border-blue-500">
                    09:30</div>
                <div class="time-slot p-2 border rounded-lg text-center cursor-pointer hover:border-blue-500">
                    10:00</div>
                <div class="time-slot p-2 border rounded-lg text-center cursor-pointer hover:border-blue-500">
                    10:30</div>
                <div class="time-slot booked p-2 border rounded-lg text-center text-gray-400 cursor-not-allowed">
                    11:00</div>
                <div class="time-slot booked p-2 border rounded-lg text-center text-gray-400 cursor-not-allowed">
                    11:30</div>
                <div class="time-slot p-2 border rounded-lg text-center cursor-pointer hover:border-blue-500">
                    14:00</div>
                <div class="time-slot p-2 border rounded-lg text-center cursor-pointer hover:border-blue-500">
                    14:30</div>
                <div class="time-slot p-2 border rounded-lg text-center cursor-pointer hover:border-blue-500">
                    15:00</div>
            </div>
        </div>
    </div>

    <!-- Step 4: Patient Information (hidden initially) -->
    <div id="step-4" class="hidden">
        <h4 class="text-lg font-semibold mb-4 text-gray-700">4. Vos informations</h4>

        <div class="space-y-4">
            <div>
                <label class="block text-gray-700 mb-2">Nom complet</label>
                <input type="text"
                    class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>
            <div>
                <label class="block text-gray-700 mb-2">Email</label>
                <input type="email"
                    class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>
            <div>
                <label class="block text-gray-700 mb-2">Téléphone</label>
                <input type="tel"
                    class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>
            <div>
                <label class="block text-gray-700 mb-2">Date de naissance</label>
                <input type="date"
                    class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>
            <div>
                <label class="block text-gray-700 mb-2">Motif de consultation</label>
                <textarea class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                    rows="3"></textarea>
            </div>
        </div>
    </div>

    <!-- Step 5: Confirmation (hidden initially) -->
    <div id="step-5" class="hidden">
        <div class="text-center py-8">
            <div class="text-green-500 text-5xl mb-4">
                <i class="fas fa-check-circle"></i>
            </div>
            <h4 class="text-xl font-semibold mb-2">Rendez-vous confirmé !</h4>
            <p class="text-gray-600 mb-6">Votre rendez-vous a été enregistré avec succès.</p>

            <div class="bg-gray-50 p-4 rounded-lg mb-6 text-left">
                <div class="flex items-center mb-3">
                    <i class="fas fa-calendar-alt text-blue-500 mr-3"></i>
                    <div>
                        <p class="text-gray-500 text-sm">Date</p>
                        <p class="font-medium">15 juillet 2023 à 09:30</p>
                    </div>
                </div>
                <div class="flex items-center mb-3">
                    <i class="fas fa-user-md text-blue-500 mr-3"></i>
                    <div>
                        <p class="text-gray-500 text-sm">Médecin</p>
                        <p class="font-medium">Dr. Sophie Martin (Cardiologie)</p>
                    </div>
                </div>
                <div class="flex items-center">
                    <i class="fas fa-user text-blue-500 mr-3"></i>
                    <div>
                        <p class="text-gray-500 text-sm">Patient</p>
                        <p class="font-medium">Jean Dupont</p>
                    </div>
                </div>
            </div>

            <p class="text-sm text-gray-500 mb-4">Un email de confirmation vous a été envoyé avec les
                détails du rendez-vous.</p>

            <button id="finish-appointment"
                class="w-full bg-blue-600 text-white py-2 px-4 rounded-lg hover:bg-blue-700 transition font-medium">
                Terminer
            </button>
        </div>
    </div>
    </div>

</body>
<script src=js/script.js></script>

</html>