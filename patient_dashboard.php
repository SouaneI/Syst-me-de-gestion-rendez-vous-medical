<?php
require_once 'config.php';
requireUserType('patient');

// Récupérer les informations du patient
$stmt = $pdo->prepare("SELECT * FROM patients WHERE id = ?");
$stmt->execute([$_SESSION['user_id']]);
$patient = $stmt->fetch(PDO::FETCH_ASSOC);

// Récupérer les rendez-vous du patient
$stmt = $pdo->prepare("
    SELECT a.*, d.first_name as doctor_first_name, d.last_name as doctor_last_name, d.speciality 
    FROM appointments a 
    JOIN doctors d ON a.doctor_id = d.id 
    WHERE a.patient_id = ? 
    ORDER BY a.appointment_date DESC, a.appointment_time DESC
");
$stmt->execute([$_SESSION['user_id']]);
$appointments = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Récupérer les médecins disponibles
$stmt = $pdo->query("SELECT * FROM doctors ORDER BY speciality, last_name");
$doctors = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Récupérer les spécialités
$stmt = $pdo->query("SELECT * FROM specialities ORDER BY name");
$specialities = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Statistiques
$total_appointments = count($appointments);
$upcoming_appointments = count(array_filter($appointments, function($apt) {
    return $apt['appointment_date'] >= date('Y-m-d') && $apt['status'] !== 'cancelled';
}));
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Patient - MediCare Center</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body class="bg-gray-50">
    <!-- Navigation -->
    <nav class="bg-white shadow-lg border-b-4 border-blue-600">
        <div class="container mx-auto px-4 py-4">
            <div class="flex justify-between items-center">
                <div class="flex items-center space-x-4">
                    <div class="bg-blue-100 p-2 rounded-lg">
                        <i class="fas fa-hospital text-blue-600 text-xl"></i>
                    </div>
                    <div>
                        <h1 class="text-xl font-bold text-gray-800">Gestion de RV Santé</h1>
                        <p class="text-sm text-gray-600">Espace Patient</p>
                    </div>
                </div>
                <div class="hidden md:flex space-x-6">
                    <a href="index.php" class="hover:text-blue-200 transition">Accueil</a>
                </div>

                <div class="flex items-center space-x-4">
                    <div class="hidden md:block text-right">
                        <p class="text-sm font-medium text-gray-800">
                            <?php echo htmlspecialchars($_SESSION['user_name']); ?></p>
                        <p class="text-xs text-gray-600">Patient</p>
                    </div>
                    <div class="relative">
                        <button id="profile-menu-btn"
                            class="flex items-center space-x-2 bg-blue-50 hover:bg-blue-100 px-3 py-2 rounded-lg transition">
                            <div class="w-8 h-8 bg-blue-600 rounded-full flex items-center justify-center">
                                <i class="fas fa-user text-white text-sm"></i>
                            </div>
                            <i class="fas fa-chevron-down text-gray-600 text-xs"></i>
                        </button>

                        <div id="profile-menu"
                            class="absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-lg border hidden z-50">
                            <div class="border-t"></div>
                            <a href="logout.php" class="block px-4 py-2 text-red-600 hover:bg-red-50 rounded-b-lg">
                                <i class="fas fa-sign-out-alt mr-2"></i>Déconnexion
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <div class="container mx-auto px-4 py-8">
        <!-- En-tête de bienvenue -->
        <div class="bg-gradient-to-r from-blue-600 to-blue-800 text-white rounded-2xl p-8 mb-8">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-3xl font-bold mb-2">Bonjour, <?php echo htmlspecialchars($patient['first_name']); ?>
                        !</h2>
                    <p class="text-blue-100 text-lg">Gérez vos rendez-vous médicaux en toute simplicité</p>
                </div>
                <div class="hidden md:block">
                    <div class="bg-white bg-opacity-20 p-4 rounded-xl">
                        <i class="fas fa-heartbeat text-4xl"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Statistiques -->
        <div class="grid md:grid-cols-3 gap-6 mb-8">
            <div class="bg-white rounded-xl shadow-md p-6 border-l-4 border-blue-500">
                <div class="flex items-center justify-between">
                    <div>
                        <h3 class="text-2xl font-bold text-gray-800"><?php echo $total_appointments; ?></h3>
                        <p class="text-gray-600">Total rendez-vous</p>
                    </div>
                    <div class="bg-blue-100 p-3 rounded-full">
                        <i class="fas fa-calendar-alt text-blue-600 text-xl"></i>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-md p-6 border-l-4 border-green-500">
                <div class="flex items-center justify-between">
                    <div>
                        <h3 class="text-2xl font-bold text-gray-800"><?php echo $upcoming_appointments; ?></h3>
                        <p class="text-gray-600">À venir</p>
                    </div>
                    <div class="bg-green-100 p-3 rounded-full">
                        <i class="fas fa-clock text-green-600 text-xl"></i>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-md p-6 border-l-4 border-purple-500">
                <div class="flex items-center justify-between">
                    <div>
                        <h3 class="text-2xl font-bold text-gray-800"><?php echo count($doctors); ?></h3>
                        <p class="text-gray-600">Médecins disponibles</p>
                    </div>
                    <div class="bg-purple-100 p-3 rounded-full">
                        <i class="fas fa-user-md text-purple-600 text-xl"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="grid lg:grid-cols-3 gap-8">
            <!-- Actions rapides -->
            <div class="lg:col-span-1">
                <div class="bg-white rounded-xl shadow-md p-6 mb-6">
                    <h3 class="text-xl font-bold text-gray-800 mb-4">
                        <i class="fas fa-lightning-bolt text-yellow-500 mr-2"></i>Actions rapides
                    </h3>
                    <div class="space-y-3">
                        <button onclick="openAppointmentModal()"
                            class="w-full bg-blue-600 text-white py-3 px-4 rounded-lg hover:bg-blue-700 transition flex items-center justify-center">
                            <i class="fas fa-plus mr-2"></i>Nouveau rendez-vous
                        </button>
                        <button
                            class="w-full bg-gray-100 text-gray-700 py-3 px-4 rounded-lg hover:bg-gray-200 transition flex items-center justify-center">
                            <i class="fas fa-file-medical mr-2"></i>Mes documents
                        </button>
                        <button
                            class="w-full bg-gray-100 text-gray-700 py-3 px-4 rounded-lg hover:bg-gray-200 transition flex items-center justify-center">
                            <i class="fas fa-history mr-2"></i>Historique médical
                        </button>
                    </div>
                </div>

                <!-- Prochains rendez-vous -->
                <div class="bg-white rounded-xl shadow-md p-6">
                    <h3 class="text-xl font-bold text-gray-800 mb-4">
                        <i class="fas fa-calendar-check text-green-500 mr-2"></i>Prochains rendez-vous
                    </h3>
                    <?php 
                    $upcoming = array_filter($appointments, function($apt) {
                        return $apt['appointment_date'] >= date('Y-m-d') && $apt['status'] !== 'cancelled';
                    });
                    $upcoming = array_slice($upcoming, 0, 3);
                    ?>

                    <?php if (empty($upcoming)): ?>
                    <div class="text-center py-8 text-gray-500">
                        <i class="fas fa-calendar-times text-4xl mb-3"></i>
                        <p>Aucun rendez-vous à venir</p>
                        <button onclick="openAppointmentModal()" class="mt-3 text-blue-600 font-medium hover:underline">
                            Prendre un rendez-vous
                        </button>
                    </div>
                    <?php else: ?>
                    <div class="space-y-3">
                        <?php foreach ($upcoming as $apt): ?>
                        <div class="border border-gray-200 rounded-lg p-4 hover:bg-gray-50 transition">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="font-medium text-gray-800">
                                        Dr.
                                        <?php echo htmlspecialchars($apt['doctor_first_name'] . ' ' . $apt['doctor_last_name']); ?>
                                    </p>
                                    <p class="text-sm text-gray-600"><?php echo htmlspecialchars($apt['speciality']); ?>
                                    </p>
                                    <p class="text-sm text-blue-600 mt-1">
                                        <i class="fas fa-calendar mr-1"></i>
                                        <?php echo formatDateFr($apt['appointment_date']); ?> à
                                        <?php echo date('H:i', strtotime($apt['appointment_time'])); ?>
                                    </p>
                                </div>
                                <div class="text-right">
                                    <span class="inline-block px-2 py-1 text-xs rounded-full <?php 
                                                echo $apt['status'] === 'confirmed' ? 'bg-green-100 text-green-800' : 
                                                    ($apt['status'] === 'pending' ? 'bg-yellow-100 text-yellow-800' : 'bg-gray-100 text-gray-800'); 
                                            ?>">
                                        <?php echo ucfirst($apt['status']); ?>
                                    </span>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Liste complète des rendez-vous -->
            <div class="lg:col-span-2">
                <div class="bg-white rounded-xl shadow-md p-6">
                    <div class="flex items-center justify-between mb-6">
                        <h3 class="text-xl font-bold text-gray-800">
                            <i class="fas fa-list text-blue-500 mr-2"></i>Tous mes rendez-vous
                        </h3>
                        <div class="flex space-x-2">
                            <select class="px-3 py-2 border border-gray-300 rounded-lg text-sm">
                                <option>Tous les statuts</option>
                                <option>Confirmé</option>
                                <option>En attente</option>
                                <option>Terminé</option>
                                <option>Annulé</option>
                            </select>
                        </div>
                    </div>

                    <?php if (empty($appointments)): ?>
                    <div class="text-center py-12 text-gray-500">
                        <i class="fas fa-calendar-times text-6xl mb-4"></i>
                        <h4 class="text-xl font-medium mb-2">Aucun rendez-vous</h4>
                        <p class="mb-4">Vous n'avez pas encore pris de rendez-vous</p>
                        <button onclick="openAppointmentModal()"
                            class="bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 transition">
                            <i class="fas fa-plus mr-2"></i>Prendre mon premier rendez-vous
                        </button>
                    </div>
                    <?php else: ?>
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead>
                                <tr class="border-b border-gray-200">
                                    <th class="text-left py-3 px-4 font-medium text-gray-600">Médecin</th>
                                    <th class="text-left py-3 px-4 font-medium text-gray-600">Date & Heure</th>
                                    <th class="text-left py-3 px-4 font-medium text-gray-600">Statut</th>
                                    <th class="text-left py-3 px-4 font-medium text-gray-600">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($appointments as $apt): ?>
                                <tr class="border-b border-gray-100 hover:bg-gray-50 transition">
                                    <td class="py-4 px-4">
                                        <div>
                                            <p class="font-medium text-gray-800">
                                                Dr.
                                                <?php echo htmlspecialchars($apt['doctor_first_name'] . ' ' . $apt['doctor_last_name']); ?>
                                            </p>
                                            <p class="text-sm text-gray-600">
                                                <?php echo htmlspecialchars($apt['speciality']); ?></p>
                                        </div>
                                    </td>
                                    <td class="py-4 px-4">
                                        <div>
                                            <p class="font-medium text-gray-800">
                                                <?php echo formatDateFr($apt['appointment_date']); ?></p>
                                            <p class="text-sm text-gray-600">
                                                <?php echo date('H:i', strtotime($apt['appointment_time'])); ?></p>
                                        </div>
                                    </td>
                                    <td class="py-4 px-4">
                                        <span class="inline-block px-3 py-1 text-sm rounded-full <?php 
                                                    echo $apt['status'] === 'confirmed' ? 'bg-green-100 text-green-800' : 
                                                        ($apt['status'] === 'pending' ? 'bg-yellow-100 text-yellow-800' : 
                                                        ($apt['status'] === 'completed' ? 'bg-blue-100 text-blue-800' : 'bg-red-100 text-red-800')); 
                                                ?>">
                                            <?php 
                                                    $statuses = [
                                                        'pending' => 'En attente',
                                                        'confirmed' => 'Confirmé',
                                                        'completed' => 'Terminé',
                                                        'cancelled' => 'Annulé'
                                                    ];
                                                    echo $statuses[$apt['status']] ?? ucfirst($apt['status']);
                                                    ?>
                                        </span>
                                    </td>
                                    <td class="py-4 px-4">
                                        <div class="flex space-x-2">
                                            <button class="text-blue-600 hover:text-blue-800 text-sm">
                                                <i class="fas fa-eye mr-1"></i>Voir
                                            </button>
                                            <?php if ($apt['status'] === 'pending' || $apt['status'] === 'confirmed'): ?>
                                            <button class="text-red-600 hover:text-red-800 text-sm">
                                                <i class="fas fa-trash mr-1"></i>Annuler
                                            </button>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal de prise de rendez-vous -->
    <div id="appointment-modal"
        class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center p-4 z-50 hidden">
        <div class="bg-white rounded-2xl shadow-2xl max-w-2xl w-full p-6 max-h-90vh overflow-y-auto">
            <div class="flex justify-between items-center mb-6">
                <h3 class="text-2xl font-bold text-gray-800">
                    <i class="fas fa-calendar-plus text-blue-600 mr-2"></i>Nouveau rendez-vous
                </h3>
                <button onclick="closeAppointmentModal()" class="text-gray-500 hover:text-gray-700 text-2xl">
                    <i class="fas fa-times"></i>
                </button>
            </div>

            <form id="appointment-form" class="space-y-6">
                <div>
                    <label class="block text-gray-700 font-medium mb-2">Spécialité</label>
                    <select id="speciality-select"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                        onchange="filterDoctors()">
                        <option value="">Toutes les spécialités</option>
                        <?php foreach ($specialities as $spec): ?>
                        <option value="<?php echo htmlspecialchars($spec['name']); ?>">
                            <?php echo htmlspecialchars($spec['name']); ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div>
                    <label class="block text-gray-700 font-medium mb-2">Médecin</label>
                    <select id="doctor-select"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                        required>
                        <option value="">Sélectionnez un médecin</option>
                        <?php foreach ($doctors as $doctor): ?>
                        <option value="<?php echo $doctor['id']; ?>"
                            data-speciality="<?php echo htmlspecialchars($doctor['speciality']); ?>">
                            Dr. <?php echo htmlspecialchars($doctor['first_name'] . ' ' . $doctor['last_name']); ?> -
                            <?php echo htmlspecialchars($doctor['speciality']); ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="grid md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-gray-700 font-medium mb-2">Date</label>
                        <input type="date" id="appointment-date"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                            required min="<?php echo date('Y-m-d'); ?>">
                    </div>
                    <div>
                        <label class="block text-gray-700 font-medium mb-2">Heure</label>
                        <select id="appointment-time"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                            required>
                            <option value="">Sélectionnez une heure</option>
                            <option value="09:00">09:00</option>
                            <option value="09:30">09:30</option>
                            <option value="10:00">10:00</option>
                            <option value="10:30">10:30</option>
                            <option value="11:00">11:00</option>
                            <option value="11:30">11:30</option>
                            <option value="14:00">14:00</option>
                            <option value="14:30">14:30</option>
                            <option value="15:00">15:00</option>
                            <option value="15:30">15:30</option>
                            <option value="16:00">16:00</option>
                            <option value="16:30">16:30</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block text-gray-700 font-medium mb-2">Motif de consultation</label>
                    <textarea id="appointment-reason"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                        rows="3" placeholder="Décrivez brièvement le motif de votre consultation..."></textarea>
                </div>

                <div class="flex space-x-4">
                    <button type="button" onclick="closeAppointmentModal()"
                        class="flex-1 bg-gray-300 text-gray-700 py-3 px-4 rounded-lg hover:bg-gray-400 transition">
                        Annuler
                    </button>
                    <button type="submit"
                        class="flex-1 bg-blue-600 text-white py-3 px-4 rounded-lg hover:bg-blue-700 transition">
                        <i class="fas fa-check mr-2"></i>Confirmer
                    </button>
                </div>
            </form>
        </div>
    </div>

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
</body>
<script src="js/script_patient.js"></script>

</html>