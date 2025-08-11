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
     <section class="bg-blue-700 text-white py-16">
         <div class="container mx-auto px-4 text-center">
             <h2 class="text-4xl font-bold mb-4">Contactez-nous</h2>
             <p class="text-xl max-w-2xl mx-auto">Nous sommes disponibles 24h/24 pour répondre à vos questions et
                 prendre soin de vous.</p>
         </div>
     </section>

     <!-- Main Content -->
     <main class="container mx-auto px-4 py-12">
         <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
             <!-- Contact Form -->
             <div class="bg-white rounded-lg shadow-xl p-8">
                 <h3 class="text-2xl font-bold text-gray-800 mb-6">Envoyez-nous un message</h3>
                 <form id="contactForm" class="space-y-6">
                     <div class="relative">
                         <input type="text" id="name" placeholder=" "
                             class="form-input w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500">
                         <label for="name" class="floating-label">Votre nom complet</label>
                     </div>

                     <div class="relative">
                         <input type="email" id="email" placeholder=" "
                             class="form-input w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500">
                         <label for="email" class="floating-label">Votre email</label>
                     </div>

                     <div class="relative">
                         <input type="tel" id="phone" placeholder=" "
                             class="form-input w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500">
                         <label for="phone" class="floating-label">Numéro de téléphone</label>
                     </div>

                     <div class="relative">
                         <select id="subject"
                             class="form-input w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500 appearance-none">
                             <option value="" disabled selected hidden></option>
                             <option value="urgence">Urgence médicale</option>
                             <option value="rendezvous">Prise de rendez-vous</option>
                             <option value="information">Demande d'information</option>
                             <option value="autre">Autre demande</option>
                         </select>
                         <label for="subject" class="floating-label">Sujet de votre message</label>
                         <i class="fas fa-chevron-down absolute right-4 top-4 text-gray-400 pointer-events-none"></i>
                     </div>

                     <div class="relative">
                         <textarea id="message" rows="5" placeholder=" "
                             class="form-input w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500"></textarea>
                         <label for="message" class="floating-label">Votre message</label>
                     </div>

                     <button type="submit"
                         class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-4 rounded-lg transition duration-300 flex items-center justify-center space-x-2">
                         <i class="fas fa-paper-plane"></i>
                         <span>Envoyer le message</span>
                     </button>
                 </form>
             </div>

             <!-- Contact Info -->
             <div class="space-y-8">
                 <!-- Emergency Info -->
                 <div class="bg-red-50 border-l-4 border-red-500 p-6 rounded-r-lg">
                     <div class="flex items-start space-x-4">
                         <div class="text-red-500">
                             <i class="fas fa-exclamation-triangle text-3xl"></i>
                         </div>
                         <div>
                             <h3 class="text-xl font-bold text-gray-800 mb-2">Urgences médicales</h3>
                             <p class="text-gray-700 mb-2">En cas d'urgence vitale, composez immédiatement le :</p>
                             <a href="tel:15" class="text-red-600 font-bold text-xl hover:text-red-700">15</a>
                             <p class="text-gray-700 mt-2">Ou rendez-vous directement aux urgences 24h/24.</p>
                         </div>
                     </div>
                 </div>

                 <!-- Contact Details -->
                 <div class="bg-white rounded-lg shadow-xl p-8">
                     <h3 class="text-2xl font-bold text-gray-800 mb-6">Nos coordonnées</h3>

                     <div class="space-y-6">
                         <div class="flex items-start space-x-4">
                             <div class="text-blue-600 mt-1">
                                 <i class="fas fa-map-marker-alt text-xl"></i>
                             </div>
                             <div>
                                 <h4 class="font-semibold text-gray-800">Adresse</h4>
                                 <p class="text-gray-600">Université Iba Der Thiam de Thiès<br>Thiès, Sénégal</p>
                             </div>
                         </div>

                         <div class="flex items-start space-x-4">
                             <div class="text-blue-600 mt-1">
                                 <i class="fas fa-phone-alt text-xl"></i>
                             </div>
                             <div>
                                 <h4 class="font-semibold text-gray-800">Téléphone</h4>
                                 <p class="text-gray-600">
                                     Standard: <a href="tel:+221772691798" class="hover:text-blue-600">77 269 17
                                         98</a><br>
                                     Urgences: <a href="tel:15"
                                         class="text-red-600 font-semibold hover:text-red-700">15</a>
                                 </p>
                             </div>
                         </div>

                         <div class="flex items-start space-x-4">
                             <div class="text-blue-600 mt-1">
                                 <i class="fas fa-envelope text-xl"></i>
                             </div>
                             <div>
                                 <h4 class="font-semibold text-gray-800">Email</h4>
                                 <p class="text-gray-600">
                                     <a href="mailto:contact@hopitalsaintvincent.fr"
                                         class="hover:text-blue-600">contact@RVsanté.sn</a>
                                 </p>
                             </div>
                         </div>

                         <div class="flex items-start space-x-4">
                             <div class="text-blue-600 mt-1">
                                 <i class="fas fa-clock text-xl"></i>
                             </div>
                             <div>
                                 <h4 class="font-semibold text-gray-800">Horaires</h4>
                                 <p class="text-gray-600">
                                     Urgences: 24h/24, 7j/7<br>
                                     Standard: Lundi-Vendredi 8h-20h<br>
                                     Samedi 9h-18h
                                 </p>
                             </div>
                         </div>
                     </div>
                 </div>

                 <!-- Map -->
                 <div class="bg-white rounded-lg shadow-xl overflow-hidden">
                     <div class="map-container" id="hospitalMap"></div>
                 </div>
             </div>
         </div>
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
                         <li><a href="#" class="text-gray-400 hover:text-white transition">Services</a></li>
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
     <!-- Success Modal -->
     <div id="successModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 hidden">
         <div class="bg-white rounded-lg p-8 max-w-md w-full mx-4">
             <div class="text-center">
                 <div class="mx-auto flex items-center justify-center h-12 w-12 rounded-full bg-green-100 mb-4">
                     <i class="fas fa-check text-green-600 text-xl"></i>
                 </div>
                 <h3 class="text-lg font-medium text-gray-900 mb-2">Message envoyé avec succès!</h3>
                 <p class="text-gray-500 mb-6">Nous avons bien reçu votre message et nous vous répondrons dans les plus
                     brefs délais.</p>
                 <button onclick="closeModal()"
                     class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded-lg transition duration-300">
                     Fermer
                 </button>
             </div>
         </div>
     </div>

 </body>
 <script src="js/script_index.js"></script>

 </html>