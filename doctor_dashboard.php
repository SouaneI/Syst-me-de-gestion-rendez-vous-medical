<?php
require_once 'config.php';
requireUserType('doctor');

// Récupérer les informations du médecin
$stmt = $pdo->prepare("SELECT * FROM doctors WHERE id = ?");
$stmt->execute([$_SESSION['user_id']]);
$doctor = $stmt->fetch(PDO::FETCH_ASSOC);

// Récupérer les rendez-vous du médecin
$stmt = $pdo->prepare("
    SELECT a.*, p.first_name as patient_first_name, p.last_name as patient_last_name, p.phone, p.email as patient_email
    FROM appointments a 
    JOIN patients p ON a.patient_id = p.id 
    WHERE a.doctor_id = ? 
    ORDER BY a.appointment_date ASC, a.appointment_time ASC
");
$stmt->execute([$_SESSION['user_id']]);
$appointments = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Statistiques
$total_appointments = count($appointments);
$today_appointments = count(array_filter($appointments, function($apt) {
    return $apt['appointment_date'] === date('Y-m-d');
}));
$pending_appointments = count(array_filter($appointments, function($apt) {
    return $apt['status'] === 'pending';
}));
$this_week_appointments = count(array_filter($appointments, function($apt) {
    $week_start = date('Y-m-d', strtotime('monday this week'));
    $week_end = date('Y-m-d', strtotime('sunday this week'));
    return $apt['appointment_date'] >= $week_start && $apt['appointment_date'] <= $week_end;
}));

// Rendez-vous d'aujourd'hui
$today_appointments_list = array_filter($appointments, function($apt) {
    return $apt['appointment_date'] === date('Y-m-d');
});

// Prochains rendez-vous
$upcoming_appointments = array_filter($appointments, function($apt) {
    return $apt['appointment_date'] >= date('Y-m-d') && $apt['status'] !== 'cancelled';
});
$upcoming_appointments = array_slice($upcoming_appointments, 0, 5);
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Médecin - Gestion de RV Santé</title>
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
        <div class="bg-gradient-to-r from-green-600 to-green-800 text-white rounded-2xl p-8 mb-8">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-3xl font-bold mb-2">Bonjour, Dr.
                        <?php echo htmlspecialchars($doctor['last_name']); ?> !</h2>
                    <p class="text-green-100 text-lg">Gérez vos consultations et vos patients efficacement</p>
                    <div class="mt-4 flex items-center space-x-4 text-sm">
                        <span class="bg-white bg-opacity-20 px-3 py-1 rounded-full">
                            <i
                                class="fas fa-stethoscope mr-2"></i><?php echo htmlspecialchars($doctor['speciality']); ?>
                        </span>
                        <span class="bg-white bg-opacity-20 px-3 py-1 rounded-full">
                            <i class="fas fa-award mr-2"></i><?php echo $doctor['experience_years']; ?> ans d'expérience
                        </span>
                    </div>
                </div>
                <div class="hidden md:block">
                    <div class="bg-white bg-opacity-20 p-4 rounded-xl">
                        <i class="fas fa-user-md text-4xl"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Statistiques -->
        <div class="grid md:grid-cols-4 gap-6 mb-8">
            <div class="bg-white rounded-xl shadow-md p-6 border-l-4 border-blue-500">
                <div class="flex items-center justify-between">
                    <div>
                        <h3 class="text-2xl font-bold text-gray-800"><?php echo $today_appointments; ?></h3>
                        <p class="text-gray-600">Aujourd'hui</p>
                    </div>
                    <div class="bg-blue-100 p-3 rounded-full">
                        <i class="fas fa-calendar-day text-blue-600 text-xl"></i>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-md p-6 border-l-4 border-green-500">
                <div class="flex items-center justify-between">
                    <div>
                        <h3 class="text-2xl font-bold text-gray-800"><?php echo $this_week_appointments; ?></h3>
                        <p class="text-gray-600">Cette semaine</p>
                    </div>
                    <div class="bg-green-100 p-3 rounded-full">
                        <i class="fas fa-calendar-week text-green-600 text-xl"></i>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-md p-6 border-l-4 border-yellow-500">
                <div class="flex items-center justify-between">
                    <div>
                        <h3 class="text-2xl font-bold text-gray-800"><?php echo $pending_appointments; ?></h3>
                        <p class="text-gray-600">En attente</p>
                    </div>
                    <div class="bg-yellow-100 p-3 rounded-full">
                        <i class="fas fa-clock text-yellow-600 text-xl"></i>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-md p-6 border-l-4 border-purple-500">
                <div class="flex items-center justify-between">
                    <div>
                        <h3 class="text-2xl font-bold text-gray-800"><?php echo $total_appointments; ?></h3>
                        <p class="text-gray-600">Total</p>
                    </div>
                    <div class="bg-purple-100 p-3 rounded-full">
                        <i class="fas fa-chart-bar text-purple-600 text-xl"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="grid lg:grid-cols-3 gap-8">
            <!-- Planning du jour -->
            <div class="lg:col-span-1">
                <div class="bg-white rounded-xl shadow-md p-6 mb-6">
                    <h3 class="text-xl font-bold text-gray-800 mb-4">
                        <i class="fas fa-calendar-day text-blue-500 mr-2"></i>Planning du jour
                    </h3>

                    <div class="text-center text-sm text-gray-600 mb-4">
                        <?php echo formatDateFr(date('Y-m-d')); ?>
                    </div>

                    <?php if (empty($today_appointments_list)): ?>
                    <div class="text-center py-8 text-gray-500">
                        <i class="fas fa-calendar-times text-4xl mb-3"></i>
                        <p>Aucun rendez-vous aujourd'hui</p>
                        <p class="text-sm">Profitez de cette journée libre !</p>
                    </div>
                    <?php else: ?>
                    <div class="space-y-3 max-h-96 overflow-y-auto">
                        <?php foreach ($today_appointments_list as $apt): ?>
                        <div class="border border-gray-200 rounded-lg p-4 hover:bg-gray-50 transition">
                            <div class="flex items-center justify-between mb-2">
                                <span class="text-lg font-bold text-green-600">
                                    <?php echo date('H:i', strtotime($apt['appointment_time'])); ?>
                                </span>
                                <span class="inline-block px-2 py-1 text-xs rounded-full <?php 
                                            echo $apt['status'] === 'confirmed' ? 'bg-green-100 text-green-800' : 
                                                ($apt['status'] === 'pending' ? 'bg-yellow-100 text-yellow-800' : 'bg-gray-100 text-gray-800'); 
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
                            </div>
                            <p class="font-medium text-gray-800">
                                <?php echo htmlspecialchars($apt['patient_first_name'] . ' ' . $apt['patient_last_name']); ?>
                            </p>
                            <?php if ($apt['reason']): ?>
                            <p class="text-sm text-gray-600 mt-1">
                                <?php echo htmlspecialchars($apt['reason']); ?>
                            </p>
                            <?php endif; ?>
                            <div class="flex space-x-2 mt-3">
                                <?php if ($apt['status'] === 'pending'): ?>
                                <button onclick="updateAppointmentStatus(<?php echo $apt['id']; ?>, 'confirmed')"
                                    class="text-green-600 hover:text-green-800 text-sm font-medium">
                                    <i class="fas fa-check mr-1"></i>Confirmer
                                </button>
                                <?php endif; ?>
                                <?php if ($apt['status'] === 'confirmed'): ?>
                                <button onclick="updateAppointmentStatus(<?php echo $apt['id']; ?>, 'completed')"
                                    class="text-blue-600 hover:text-blue-800 text-sm font-medium">
                                    <i class="fas fa-check-circle mr-1"></i>Terminer
                                </button>
                                <?php endif; ?>
                                <button onclick="viewPatientDetails(<?php echo $apt['patient_id']; ?>)"
                                    class="text-gray-600 hover:text-gray-800 text-sm font-medium">
                                    <i class="fas fa-eye mr-1"></i>Voir
                                </button>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    <?php endif; ?>
                </div>

                <!-- Actions rapides -->
                <div class="bg-white rounded-xl shadow-md p-6">
                    <h3 class="text-xl font-bold text-gray-800 mb-4">
                        <i class="fas fa-lightning-bolt text-yellow-500 mr-2"></i>Actions rapides
                    </h3>
                    <div class="space-y-3">
                        <button onclick="openNewPatientModal()"
                            class="w-full bg-green-600 text-white py-3 px-4 rounded-lg hover:bg-green-700 transition flex items-center justify-center">
                            <i class="fas fa-plus mr-2"></i>Nouveau patient
                        </button>
                        <button onclick="openAvailabilityModal()"
                            class="w-full bg-gray-100 text-gray-700 py-3 px-4 rounded-lg hover:bg-gray-200 transition flex items-center justify-center">
                            <i class="fas fa-calendar-alt mr-2"></i>Gérer disponibilités
                        </button>
                        <button onclick="openPrescriptionModal()"
                            class="w-full bg-gray-100 text-gray-700 py-3 px-4 rounded-lg hover:bg-gray-200 transition flex items-center justify-center">
                            <i class="fas fa-file-medical mr-2"></i>Créer ordonnance
                        </button>
                    </div>
                </div>
            </div>


            <!-- Modal Nouveau Patient -->
            <div id="new-patient-modal"
                class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center p-4 z-50 hidden">
                <div class="bg-white rounded-2xl shadow-2xl max-w-2xl w-full p-6 max-h-[90vh] overflow-y-auto">
                    <div class="flex justify-between items-center mb-6">
                        <h3 class="text-2xl font-bold text-gray-800">
                            <i class="fas fa-user-plus text-green-600 mr-2"></i>Nouveau Patient
                        </h3>
                        <button onclick="closeNewPatientModal()" class="text-gray-500 hover:text-gray-700 text-2xl">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>

                    <form id="new-patient-form" class="space-y-4">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Prénom *</label>
                                <input type="text" name="first_name" required
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Nom *</label>
                                <input type="text" name="last_name" required
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500">
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Email *</label>
                                <input type="email" name="email" required
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Téléphone *</label>
                                <input type="tel" name="phone" required
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500">
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Date de naissance</label>
                                <input type="date" name="birth_date"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Sexe</label>
                                <select name="gender"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500">
                                    <option value="">Sélectionnez</option>
                                    <option value="M">Masculin</option>
                                    <option value="F">Féminin</option>
                                    <option value="other">Autre</option>
                                </select>
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Adresse</label>
                            <textarea name="address" rows="3"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500"></textarea>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Antécédents médicaux</label>
                            <textarea name="medical_history" rows="3"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500"
                                placeholder="Allergies, maladies chroniques, opérations..."></textarea>
                        </div>

                        <div class="flex justify-end space-x-3 pt-4">
                            <button type="button" onclick="closeNewPatientModal()"
                                class="px-6 py-2 text-gray-600 bg-gray-100 rounded-lg hover:bg-gray-200 transition">
                                Annuler
                            </button>
                            <button type="submit"
                                class="px-6 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition">
                                <i class="fas fa-save mr-2"></i>Enregistrer
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Modal Gérer Disponibilités -->
            <div id="availability-modal"
                class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center p-4 z-50 hidden">
                <div class="bg-white rounded-2xl shadow-2xl max-w-4xl w-full p-6 max-h-[90vh] overflow-y-auto">
                    <div class="flex justify-between items-center mb-6">
                        <h3 class="text-2xl font-bold text-gray-800">
                            <i class="fas fa-calendar-alt text-blue-600 mr-2"></i>Gérer mes disponibilités
                        </h3>
                        <button onclick="closeAvailabilityModal()" class="text-gray-500 hover:text-gray-700 text-2xl">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>

                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                        <!-- Horaires hebdomadaires -->
                        <div>
                            <h4 class="text-lg font-semibold text-gray-800 mb-4">Horaires hebdomadaires</h4>
                            <form id="weekly-schedule-form" class="space-y-3">
                                <div class="grid grid-cols-7 gap-2 text-xs font-medium text-gray-600 mb-2">
                                    <div>Lun</div>
                                    <div>Mar</div>
                                    <div>Mer</div>
                                    <div>Jeu</div>
                                    <div>Ven</div>
                                    <div>Sam</div>
                                    <div>Dim</div>
                                </div>

                                <div class="space-y-2">
                                    <div class="flex items-center space-x-2">
                                        <span class="w-16 text-sm font-medium">Matin:</span>
                                        <div class="grid grid-cols-7 gap-2">
                                            <input type="checkbox" name="monday_morning"
                                                class="rounded text-green-600 focus:ring-green-500">
                                            <input type="checkbox" name="tuesday_morning"
                                                class="rounded text-green-600 focus:ring-green-500">
                                            <input type="checkbox" name="wednesday_morning"
                                                class="rounded text-green-600 focus:ring-green-500">
                                            <input type="checkbox" name="thursday_morning"
                                                class="rounded text-green-600 focus:ring-green-500">
                                            <input type="checkbox" name="friday_morning"
                                                class="rounded text-green-600 focus:ring-green-500">
                                            <input type="checkbox" name="saturday_morning"
                                                class="rounded text-green-600 focus:ring-green-500">
                                            <input type="checkbox" name="sunday_morning"
                                                class="rounded text-green-600 focus:ring-green-500">
                                        </div>
                                    </div>

                                    <div class="flex items-center space-x-2">
                                        <span class="w-16 text-sm font-medium">A-midi:</span>
                                        <div class="grid grid-cols-7 gap-2">
                                            <input type="checkbox" name="monday_afternoon"
                                                class="rounded text-green-600 focus:ring-green-500">
                                            <input type="checkbox" name="tuesday_afternoon"
                                                class="rounded text-green-600 focus:ring-green-500">
                                            <input type="checkbox" name="wednesday_afternoon"
                                                class="rounded text-green-600 focus:ring-green-500">
                                            <input type="checkbox" name="thursday_afternoon"
                                                class="rounded text-green-600 focus:ring-green-500">
                                            <input type="checkbox" name="friday_afternoon"
                                                class="rounded text-green-600 focus:ring-green-500">
                                            <input type="checkbox" name="saturday_afternoon"
                                                class="rounded text-green-600 focus:ring-green-500">
                                            <input type="checkbox" name="sunday_afternoon"
                                                class="rounded text-green-600 focus:ring-green-500">
                                        </div>
                                    </div>
                                </div>

                                <div class="grid grid-cols-2 gap-4 mt-4">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">Heure début
                                            matin</label>
                                        <input type="time" name="morning_start" value="08:00"
                                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500">
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">Heure fin
                                            matin</label>
                                        <input type="time" name="morning_end" value="12:00"
                                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500">
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">Heure début
                                            A-midi</label>
                                        <input type="time" name="afternoon_start" value="14:00"
                                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500">
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">Heure fin
                                            A-midi</label>
                                        <input type="time" name="afternoon_end" value="18:00"
                                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500">
                                    </div>
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Durée consultation
                                        (minutes)</label>
                                    <select name="consultation_duration"
                                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500">
                                        <option value="15">15 minutes</option>
                                        <option value="20">20 minutes</option>
                                        <option value="30" selected>30 minutes</option>
                                        <option value="45">45 minutes</option>
                                        <option value="60">60 minutes</option>
                                    </select>
                                </div>
                            </form>
                        </div>

                        <!-- Absences exceptionnelles -->
                        <div>
                            <h4 class="text-lg font-semibold text-gray-800 mb-4">Absences exceptionnelles</h4>
                            <form id="absence-form" class="space-y-4">
                                <div class="grid grid-cols-2 gap-4">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">Date début</label>
                                        <input type="date" name="absence_start"
                                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500">
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">Date fin</label>
                                        <input type="date" name="absence_end"
                                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500">
                                    </div>
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Motif</label>
                                    <input type="text" name="absence_reason"
                                        placeholder="Ex: Congés, Formation, Maladie..."
                                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500">
                                </div>

                                <button type="button" onclick="addAbsence()"
                                    class="w-full bg-red-100 text-red-700 py-2 px-4 rounded-lg hover:bg-red-200 transition">
                                    <i class="fas fa-plus mr-2"></i>Ajouter absence
                                </button>
                            </form>

                            <!-- Liste des absences -->
                            <div id="absences-list" class="mt-4 space-y-2">
                                <div
                                    class="bg-red-50 border border-red-200 rounded-lg p-3 flex justify-between items-center">
                                    <div>
                                        <p class="text-sm font-medium text-red-800">Congés d'été</p>
                                        <p class="text-xs text-red-600">15/08/2025 - 30/08/2025</p>
                                    </div>
                                    <button class="text-red-600 hover:text-red-800">
                                        <i class="fas fa-trash text-sm"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="flex justify-end space-x-3 pt-6 border-t">
                        <button type="button" onclick="closeAvailabilityModal()"
                            class="px-6 py-2 text-gray-600 bg-gray-100 rounded-lg hover:bg-gray-200 transition">
                            Annuler
                        </button>
                        <button type="button" onclick="saveAvailabilities()"
                            class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                            <i class="fas fa-save mr-2"></i>Enregistrer
                        </button>
                    </div>
                </div>
            </div>

            <!-- Modal Créer Ordonnance -->
            <div id="prescription-modal"
                class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center p-4 z-50 hidden">
                <div class="bg-white rounded-2xl shadow-2xl max-w-4xl w-full p-6 max-h-[90vh] overflow-y-auto">
                    <div class="flex justify-between items-center mb-6">
                        <h3 class="text-2xl font-bold text-gray-800">
                            <i class="fas fa-file-medical text-purple-600 mr-2"></i>Créer une ordonnance
                        </h3>
                        <button onclick="closePrescriptionModal()" class="text-gray-500 hover:text-gray-700 text-2xl">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>

                    <form id="prescription-form" class="space-y-6">
                        <!-- Sélection patient -->
                        <div class="bg-gray-50 rounded-lg p-4">
                            <h4 class="text-lg font-semibold text-gray-800 mb-3">Informations patient</h4>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Rechercher
                                        patient</label>
                                    <input type="text" id="patient-search" placeholder="Nom, prénom ou email..."
                                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500">
                                    <div id="patient-suggestions"
                                        class="mt-1 bg-white border border-gray-200 rounded-lg hidden max-h-40 overflow-y-auto">
                                    </div>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Patient
                                        sélectionné</label>
                                    <div id="selected-patient"
                                        class="px-3 py-2 bg-white border border-gray-300 rounded-lg text-gray-500">
                                        Aucun patient sélectionné
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Médicaments -->
                        <div>
                            <h4 class="text-lg font-semibold text-gray-800 mb-3">Médicaments</h4>
                            <div id="medications-list" class="space-y-3">
                                <div class="medication-item bg-blue-50 border border-blue-200 rounded-lg p-4">
                                    <div class="grid grid-cols-1 md:grid-cols-4 gap-3">
                                        <div>
                                            <label
                                                class="block text-sm font-medium text-gray-700 mb-1">Médicament</label>
                                            <input type="text" name="medication_name[]" placeholder="Ex: Paracétamol"
                                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500">
                                        </div>
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700 mb-1">Dosage</label>
                                            <input type="text" name="medication_dosage[]" placeholder="Ex: 500mg"
                                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500">
                                        </div>
                                        <div>
                                            <label
                                                class="block text-sm font-medium text-gray-700 mb-1">Fréquence</label>
                                            <select name="medication_frequency[]"
                                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500">
                                                <option value="">Sélectionnez</option>
                                                <option value="1x/jour">1 fois par jour</option>
                                                <option value="2x/jour">2 fois par jour</option>
                                                <option value="3x/jour">3 fois par jour</option>
                                                <option value="si_besoin">Si besoin</option>
                                            </select>
                                        </div>
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700 mb-1">Durée</label>
                                            <input type="text" name="medication_duration[]" placeholder="Ex: 7 jours"
                                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500">
                                        </div>
                                    </div>
                                    <div class="mt-3">
                                        <label class="block text-sm font-medium text-gray-700 mb-1">Instructions</label>
                                        <input type="text" name="medication_instructions[]"
                                            placeholder="Ex: À prendre après les repas"
                                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500">
                                    </div>
                                    <button type="button" onclick="removeMedication(this)"
                                        class="mt-2 text-red-600 hover:text-red-800 text-sm">
                                        <i class="fas fa-trash mr-1"></i>Supprimer
                                    </button>
                                </div>
                            </div>

                            <button type="button" onclick="addMedication()"
                                class="mt-3 bg-blue-100 text-blue-700 py-2 px-4 rounded-lg hover:bg-blue-200 transition">
                                <i class="fas fa-plus mr-2"></i>Ajouter médicament
                            </button>
                        </div>

                        <!-- Instructions générales -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Instructions générales</label>
                            <textarea name="general_instructions" rows="3"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500"
                                placeholder="Instructions ou conseils généraux pour le patient..."></textarea>
                        </div>

                        <div class="flex justify-end space-x-3 pt-4 border-t">
                            <button type="button" onclick="closePrescriptionModal()"
                                class="px-6 py-2 text-gray-600 bg-gray-100 rounded-lg hover:bg-gray-200 transition">
                                Annuler
                            </button>
                            <button type="button" onclick="previewPrescription()"
                                class="px-6 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700 transition">
                                <i class="fas fa-eye mr-2"></i>Aperçu
                            </button>
                            <button type="submit"
                                class="px-6 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700 transition">
                                <i class="fas fa-save mr-2"></i>Créer ordonnance
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Liste des rendez-vous -->
            <div class="lg:col-span-2">
                <div class="bg-white rounded-xl shadow-md p-6">
                    <div class="flex items-center justify-between mb-6">
                        <h3 class="text-xl font-bold text-gray-800">
                            <i class="fas fa-list text-green-500 mr-2"></i>Mes rendez-vous
                        </h3>
                        <div class="flex space-x-2">
                            <select id="status-filter" class="px-3 py-2 border border-gray-300 rounded-lg text-sm"
                                onchange="filterAppointments()">
                                <option value="">Tous les statuts</option>
                                <option value="pending">En attente</option>
                                <option value="confirmed">Confirmé</option>
                                <option value="completed">Terminé</option>
                                <option value="cancelled">Annulé</option>
                            </select>
                            <select id="date-filter" class="px-3 py-2 border border-gray-300 rounded-lg text-sm"
                                onchange="filterAppointments()">
                                <option value="">Toutes les dates</option>
                                <option value="today">Aujourd'hui</option>
                                <option value="week">Cette semaine</option>
                                <option value="month">Ce mois</option>
                            </select>
                        </div>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full" id="appointments-table">
                            <thead>
                                <tr class="border-b border-gray-200">
                                    <th class="text-left py-3 px-4 font-medium text-gray-600">Patient</th>
                                    <th class="text-left py-3 px-4 font-medium text-gray-600">Date & Heure</th>
                                    <th class="text-left py-3 px-4 font-medium text-gray-600">Motif</th>
                                    <th class="text-left py-3 px-4 font-medium text-gray-600">Statut</th>
                                    <th class="text-left py-3 px-4 font-medium text-gray-600">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($appointments as $apt): ?>
                                <tr class="border-b border-gray-100 hover:bg-gray-50 transition appointment-row"
                                    data-status="<?php echo $apt['status']; ?>"
                                    data-date="<?php echo $apt['appointment_date']; ?>">
                                    <td class="py-4 px-4">
                                        <div>
                                            <p class="font-medium text-gray-800">
                                                <?php echo htmlspecialchars($apt['patient_first_name'] . ' ' . $apt['patient_last_name']); ?>
                                            </p>
                                            <p class="text-sm text-gray-600">
                                                <?php echo htmlspecialchars($apt['patient_email']); ?></p>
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
                                        <p class="text-sm text-gray-600 max-w-xs truncate">
                                            <?php echo $apt['reason'] ? htmlspecialchars($apt['reason']) : 'Non spécifié'; ?>
                                        </p>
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
                                            <?php if ($apt['status'] === 'pending'): ?>
                                            <button
                                                onclick="updateAppointmentStatus(<?php echo $apt['id']; ?>, 'confirmed')"
                                                class="text-green-600 hover:text-green-800 text-sm font-medium">
                                                <i class="fas fa-check mr-1"></i>Confirmer
                                            </button>
                                            <button
                                                onclick="updateAppointmentStatus(<?php echo $apt['id']; ?>, 'cancelled')"
                                                class="text-red-600 hover:text-red-800 text-sm font-medium">
                                                <i class="fas fa-times mr-1"></i>Refuser
                                            </button>
                                            <?php elseif ($apt['status'] === 'confirmed'): ?>
                                            <button
                                                onclick="updateAppointmentStatus(<?php echo $apt['id']; ?>, 'completed')"
                                                class="text-blue-600 hover:text-blue-800 text-sm font-medium">
                                                <i class="fas fa-check-circle mr-1"></i>Terminer
                                            </button>
                                            <?php endif; ?>
                                            <button onclick="viewPatientDetails(<?php echo $apt['patient_id']; ?>)"
                                                class="text-gray-600 hover:text-gray-800 text-sm font-medium">
                                                <i class="fas fa-eye mr-1"></i>Voir
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>

                    <?php if (empty($appointments)): ?>
                    <div class="text-center py-12 text-gray-500">
                        <i class="fas fa-calendar-times text-6xl mb-4"></i>
                        <h4 class="text-xl font-medium mb-2">Aucun rendez-vous</h4>
                        <p>Les patients pourront bientôt prendre rendez-vous avec vous</p>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal détails patient -->
    <div id="patient-modal"
        class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center p-4 z-50 hidden">
        <div class="bg-white rounded-2xl shadow-2xl max-w-2xl w-full p-6">
            <div class="flex justify-between items-center mb-6">
                <h3 class="text-2xl font-bold text-gray-800">
                    <i class="fas fa-user text-blue-600 mr-2"></i>Détails du patient
                </h3>
                <button onclick="closePatientModal()" class="text-gray-500 hover:text-gray-700 text-2xl">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div id="patient-details">
                <!-- Les détails du patient seront chargés ici -->
            </div>
        </div>
    </div>
    <!-- Modal Nouveau Patient -->
    <div id="new-patient-modal"
        class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center p-4 z-50 hidden">
        <div class="bg-white rounded-2xl shadow-2xl max-w-2xl w-full p-6 max-h-[90vh] overflow-y-auto">
            <div class="flex justify-between items-center mb-6">
                <h3 class="text-2xl font-bold text-gray-800">
                    <i class="fas fa-user-plus text-green-600 mr-2"></i>Nouveau Patient
                </h3>
                <button onclick="closeNewPatientModal()" class="text-gray-500 hover:text-gray-700 text-2xl">
                    <i class="fas fa-times"></i>
                </button>
            </div>

            <form id="new-patient-form" class="space-y-4">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Prénom *</label>
                        <input type="text" name="first_name" required
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Nom *</label>
                        <input type="text" name="last_name" required
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500">
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Email *</label>
                        <input type="email" name="email" required
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Téléphone *</label>
                        <input type="tel" name="phone" required
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500">
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Date de naissance</label>
                        <input type="date" name="birth_date"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Sexe</label>
                        <select name="gender"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500">
                            <option value="">Sélectionnez</option>
                            <option value="M">Masculin</option>
                            <option value="F">Féminin</option>
                            <option value="other">Autre</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Adresse</label>
                    <textarea name="address" rows="3"
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500"></textarea>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Antécédents médicaux</label>
                    <textarea name="medical_history" rows="3"
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500"
                        placeholder="Allergies, maladies chroniques, opérations..."></textarea>
                </div>

                <div class="flex justify-end space-x-3 pt-4">
                    <button type="button" onclick="closeNewPatientModal()"
                        class="px-6 py-2 text-gray-600 bg-gray-100 rounded-lg hover:bg-gray-200 transition">
                        Annuler
                    </button>
                    <button type="submit"
                        class="px-6 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition">
                        <i class="fas fa-save mr-2"></i>Enregistrer
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Gérer Disponibilités -->
    <div id="availability-modal"
        class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center p-4 z-50 hidden">
        <div class="bg-white rounded-2xl shadow-2xl max-w-4xl w-full p-6 max-h-[90vh] overflow-y-auto">
            <div class="flex justify-between items-center mb-6">
                <h3 class="text-2xl font-bold text-gray-800">
                    <i class="fas fa-calendar-alt text-blue-600 mr-2"></i>Gérer mes disponibilités
                </h3>
                <button onclick="closeAvailabilityModal()" class="text-gray-500 hover:text-gray-700 text-2xl">
                    <i class="fas fa-times"></i>
                </button>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <!-- Horaires hebdomadaires -->
                <div>
                    <h4 class="text-lg font-semibold text-gray-800 mb-4">Horaires hebdomadaires</h4>
                    <form id="weekly-schedule-form" class="space-y-3">
                        <div class="grid grid-cols-7 gap-2 text-xs font-medium text-gray-600 mb-2">
                            <div>Lun</div>
                            <div>Mar</div>
                            <div>Mer</div>
                            <div>Jeu</div>
                            <div>Ven</div>
                            <div>Sam</div>
                            <div>Dim</div>
                        </div>

                        <div class="space-y-2">
                            <div class="flex items-center space-x-2">
                                <span class="w-16 text-sm font-medium">Matin:</span>
                                <div class="grid grid-cols-7 gap-2">
                                    <input type="checkbox" name="monday_morning"
                                        class="rounded text-green-600 focus:ring-green-500">
                                    <input type="checkbox" name="tuesday_morning"
                                        class="rounded text-green-600 focus:ring-green-500">
                                    <input type="checkbox" name="wednesday_morning"
                                        class="rounded text-green-600 focus:ring-green-500">
                                    <input type="checkbox" name="thursday_morning"
                                        class="rounded text-green-600 focus:ring-green-500">
                                    <input type="checkbox" name="friday_morning"
                                        class="rounded text-green-600 focus:ring-green-500">
                                    <input type="checkbox" name="saturday_morning"
                                        class="rounded text-green-600 focus:ring-green-500">
                                    <input type="checkbox" name="sunday_morning"
                                        class="rounded text-green-600 focus:ring-green-500">
                                </div>
                            </div>

                            <div class="flex items-center space-x-2">
                                <span class="w-16 text-sm font-medium">A-midi:</span>
                                <div class="grid grid-cols-7 gap-2">
                                    <input type="checkbox" name="monday_afternoon"
                                        class="rounded text-green-600 focus:ring-green-500">
                                    <input type="checkbox" name="tuesday_afternoon"
                                        class="rounded text-green-600 focus:ring-green-500">
                                    <input type="checkbox" name="wednesday_afternoon"
                                        class="rounded text-green-600 focus:ring-green-500">
                                    <input type="checkbox" name="thursday_afternoon"
                                        class="rounded text-green-600 focus:ring-green-500">
                                    <input type="checkbox" name="friday_afternoon"
                                        class="rounded text-green-600 focus:ring-green-500">
                                    <input type="checkbox" name="saturday_afternoon"
                                        class="rounded text-green-600 focus:ring-green-500">
                                    <input type="checkbox" name="sunday_afternoon"
                                        class="rounded text-green-600 focus:ring-green-500">
                                </div>
                            </div>
                        </div>

                        <div class="grid grid-cols-2 gap-4 mt-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Heure début matin</label>
                                <input type="time" name="morning_start" value="08:00"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Heure fin matin</label>
                                <input type="time" name="morning_end" value="12:00"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Heure début A-midi</label>
                                <input type="time" name="afternoon_start" value="14:00"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Heure fin A-midi</label>
                                <input type="time" name="afternoon_end" value="18:00"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500">
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Durée consultation
                                (minutes)</label>
                            <select name="consultation_duration"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500">
                                <option value="15">15 minutes</option>
                                <option value="20">20 minutes</option>
                                <option value="30" selected>30 minutes</option>
                                <option value="45">45 minutes</option>
                                <option value="60">60 minutes</option>
                            </select>
                        </div>
                    </form>
                </div>

                <!-- Absences exceptionnelles -->
                <div>
                    <h4 class="text-lg font-semibold text-gray-800 mb-4">Absences exceptionnelles</h4>
                    <form id="absence-form" class="space-y-4">
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Date début</label>
                                <input type="date" name="absence_start"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Date fin</label>
                                <input type="date" name="absence_end"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500">
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Motif</label>
                            <input type="text" name="absence_reason" placeholder="Ex: Congés, Formation, Maladie..."
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500">
                        </div>

                        <button type="button" onclick="addAbsence()"
                            class="w-full bg-red-100 text-red-700 py-2 px-4 rounded-lg hover:bg-red-200 transition">
                            <i class="fas fa-plus mr-2"></i>Ajouter absence
                        </button>
                    </form>

                    <!-- Liste des absences -->
                    <div id="absences-list" class="mt-4 space-y-2">
                        <div class="bg-red-50 border border-red-200 rounded-lg p-3 flex justify-between items-center">
                            <div>
                                <p class="text-sm font-medium text-red-800">Congés d'été</p>
                                <p class="text-xs text-red-600">15/08/2025 - 30/08/2025</p>
                            </div>
                            <button class="text-red-600 hover:text-red-800">
                                <i class="fas fa-trash text-sm"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="flex justify-end space-x-3 pt-6 border-t">
                <button type="button" onclick="closeAvailabilityModal()"
                    class="px-6 py-2 text-gray-600 bg-gray-100 rounded-lg hover:bg-gray-200 transition">
                    Annuler
                </button>
                <button type="button" onclick="saveAvailabilities()"
                    class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                    <i class="fas fa-save mr-2"></i>Enregistrer
                </button>
            </div>
        </div>
    </div>

    <!-- Modal Créer Ordonnance -->
    <div id="prescription-modal"
        class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center p-4 z-50 hidden">
        <div class="bg-white rounded-2xl shadow-2xl max-w-4xl w-full p-6 max-h-[90vh] overflow-y-auto">
            <div class="flex justify-between items-center mb-6">
                <h3 class="text-2xl font-bold text-gray-800">
                    <i class="fas fa-file-medical text-purple-600 mr-2"></i>Créer une ordonnance
                </h3>
                <button onclick="closePrescriptionModal()" class="text-gray-500 hover:text-gray-700 text-2xl">
                    <i class="fas fa-times"></i>
                </button>
            </div>

            <form id="prescription-form" class="space-y-6">
                <!-- Sélection patient -->
                <div class="bg-gray-50 rounded-lg p-4">
                    <h4 class="text-lg font-semibold text-gray-800 mb-3">Informations patient</h4>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Rechercher patient</label>
                            <input type="text" id="patient-search" placeholder="Nom, prénom ou email..."
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500">
                            <div id="patient-suggestions"
                                class="mt-1 bg-white border border-gray-200 rounded-lg hidden max-h-40 overflow-y-auto">
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Patient sélectionné</label>
                            <div id="selected-patient"
                                class="px-3 py-2 bg-white border border-gray-300 rounded-lg text-gray-500">
                                Aucun patient sélectionné
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Médicaments -->
                <div>
                    <h4 class="text-lg font-semibold text-gray-800 mb-3">Médicaments</h4>
                    <div id="medications-list" class="space-y-3">
                        <div class="medication-item bg-blue-50 border border-blue-200 rounded-lg p-4">
                            <div class="grid grid-cols-1 md:grid-cols-4 gap-3">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Médicament</label>
                                    <input type="text" name="medication_name[]" placeholder="Ex: Paracétamol"
                                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Dosage</label>
                                    <input type="text" name="medication_dosage[]" placeholder="Ex: 500mg"
                                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Fréquence</label>
                                    <select name="medication_frequency[]"
                                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500">
                                        <option value="">Sélectionnez</option>
                                        <option value="1x/jour">1 fois par jour</option>
                                        <option value="2x/jour">2 fois par jour</option>
                                        <option value="3x/jour">3 fois par jour</option>
                                        <option value="si_besoin">Si besoin</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Durée</label>
                                    <input type="text" name="medication_duration[]" placeholder="Ex: 7 jours"
                                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500">
                                </div>
                            </div>
                            <div class="mt-3">
                                <label class="block text-sm font-medium text-gray-700 mb-1">Instructions</label>
                                <input type="text" name="medication_instructions[]"
                                    placeholder="Ex: À prendre après les repas"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500">
                            </div>
                            <button type="button" onclick="removeMedication(this)"
                                class="mt-2 text-red-600 hover:text-red-800 text-sm">
                                <i class="fas fa-trash mr-1"></i>Supprimer
                            </button>
                        </div>
                    </div>

                    <button type="button" onclick="addMedication()"
                        class="mt-3 bg-blue-100 text-blue-700 py-2 px-4 rounded-lg hover:bg-blue-200 transition">
                        <i class="fas fa-plus mr-2"></i>Ajouter médicament
                    </button>
                </div>

                <!-- Instructions générales -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Instructions générales</label>
                    <textarea name="general_instructions" rows="3"
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500"
                        placeholder="Instructions ou conseils généraux pour le patient..."></textarea>
                </div>

                <div class="flex justify-end space-x-3 pt-4 border-t">
                    <button type="button" onclick="closePrescriptionModal()"
                        class="px-6 py-2 text-gray-600 bg-gray-100 rounded-lg hover:bg-gray-200 transition">
                        Annuler
                    </button>
                    <button type="button" onclick="previewPrescription()"
                        class="px-6 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700 transition">
                        <i class="fas fa-eye mr-2"></i>Aperçu
                    </button>
                    <button type="submit"
                        class="px-6 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700 transition">
                        <i class="fas fa-save mr-2"></i>Créer ordonnance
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
<script src="js/script_doctor.js"></script>

</html>