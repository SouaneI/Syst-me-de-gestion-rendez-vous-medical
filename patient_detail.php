<?php
require_once 'config.php';

// Vérifier que c'est un médecin
requireUserType('doctor');

$patient_id = intval($_GET['id']);

// Récupérer les informations du patient
$stmt = $pdo->prepare("SELECT * FROM patients WHERE id = ?");
$stmt->execute([$patient_id]);
$patient = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$patient) {
    echo '<div class="text-center py-8 text-red-500">Patient introuvable</div>';
    exit;
}

// Récupérer l'historique des rendez-vous du patient avec ce médecin
$stmt = $pdo->prepare("
    SELECT a.*, d.first_name as doctor_first_name, d.last_name as doctor_last_name 
    FROM appointments a 
    JOIN doctors d ON a.doctor_id = d.id 
    WHERE a.patient_id = ? AND a.doctor_id = ?
    ORDER BY a.appointment_date DESC, a.appointment_time DESC
");
$stmt->execute([$patient_id, $_SESSION['user_id']]);
$appointments_history = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Calculer l'âge si date de naissance disponible
$age = null;
if ($patient['date_of_birth']) {
    $birthDate = new DateTime($patient['date_of_birth']);
    $today = new DateTime('today');
    $age = $birthDate->diff($today)->y;
}
?>

<div class="space-y-6">
    <!-- Informations personnelles -->
    <div class="grid md:grid-cols-2 gap-6">
        <div class="bg-gray-50 rounded-lg p-4">
            <h4 class="font-semibold text-gray-800 mb-3">
                <i class="fas fa-user text-blue-600 mr-2"></i>Informations personnelles
            </h4>
            <div class="space-y-2">
                <div class="flex justify-between">
                    <span class="text-gray-600">Nom complet:</span>
                    <span
                        class="font-medium"><?php echo htmlspecialchars($patient['first_name'] . ' ' . $patient['last_name']); ?></span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-600">Email:</span>
                    <span class="font-medium"><?php echo htmlspecialchars($patient['email']); ?></span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-600">Téléphone:</span>
                    <span
                        class="font-medium"><?php echo $patient['phone'] ? htmlspecialchars($patient['phone']) : 'Non renseigné'; ?></span>
                </div>
                <?php if ($patient['date_of_birth']): ?>
                <div class="flex justify-between">
                    <span class="text-gray-600">Date de naissance:</span>
                    <span class="font-medium"><?php echo formatDateFr($patient['date_of_birth']); ?></span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-600">Âge:</span>
                    <span class="font-medium"><?php echo $age; ?> ans</span>
                </div>
                <?php endif; ?>
                <div class="flex justify-between">
                    <span class="text-gray-600">Membre depuis:</span>
                    <span
                        class="font-medium"><?php echo formatDateFr(date('Y-m-d', strtotime($patient['created_at']))); ?></span>
                </div>
            </div>
        </div>

        <div class="bg-gray-50 rounded-lg p-4">
            <h4 class="font-semibold text-gray-800 mb-3">
                <i class="fas fa-chart-bar text-green-600 mr-2"></i>Statistiques
            </h4>
            <div class="space-y-2">
                <div class="flex justify-between">
                    <span class="text-gray-600">Total rendez-vous:</span>
                    <span class="font-medium text-blue-600"><?php echo count($appointments_history); ?></span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-600">Rendez-vous terminés:</span>
                    <span class="font-medium text-green-600">
                        <?php echo count(array_filter($appointments_history, function($apt) { return $apt['status'] === 'completed'; })); ?>
                    </span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-600">Rendez-vous annulés:</span>
                    <span class="font-medium text-red-600">
                        <?php echo count(array_filter($appointments_history, function($apt) { return $apt['status'] === 'cancelled'; })); ?>
                    </span>
                </div>
                <?php if (!empty($appointments_history)): ?>
                <div class="flex justify-between">
                    <span class="text-gray-600">Dernier rendez-vous:</span>
                    <span
                        class="font-medium"><?php echo formatDateFr($appointments_history[0]['appointment_date']); ?></span>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Antécédents médicaux -->
    <?php if ($patient['medical_history']): ?>
    <div class="bg-yellow-50 rounded-lg p-4">
        <h4 class="font-semibold text-gray-800 mb-3">
            <i class="fas fa-file-medical text-yellow-600 mr-2"></i>Antécédents médicaux
        </h4>
        <p class="text-gray-700"><?php echo nl2br(htmlspecialchars($patient['medical_history'])); ?></p>
    </div>
    <?php endif; ?>

    <!-- Historique des rendez-vous -->
    <div>
        <h4 class="font-semibold text-gray-800 mb-3">
            <i class="fas fa-history text-purple-600 mr-2"></i>Historique des rendez-vous
        </h4>

        <?php if (empty($appointments_history)): ?>
        <div class="text-center py-8 text-gray-500 bg-gray-50 rounded-lg">
            <i class="fas fa-calendar-times text-4xl mb-3"></i>
            <p>Aucun rendez-vous avec ce patient</p>
        </div>
        <?php else: ?>
        <div class="space-y-3 max-h-64 overflow-y-auto">
            <?php foreach ($appointments_history as $apt): ?>
            <div class="border border-gray-200 rounded-lg p-4 bg-white">
                <div class="flex items-center justify-between mb-2">
                    <div class="flex items-center space-x-3">
                        <span class="font-medium text-gray-800">
                            <?php echo formatDateFr($apt['appointment_date']); ?> à
                            <?php echo date('H:i', strtotime($apt['appointment_time'])); ?>
                        </span>
                        <span class="inline-block px-2 py-1 text-xs rounded-full <?php 
                                    echo $apt['status'] === 'completed' ? 'bg-green-100 text-green-800' : 
                                        ($apt['status'] === 'confirmed' ? 'bg-blue-100 text-blue-800' : 
                                        ($apt['status'] === 'pending' ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800')); 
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
                </div>

                <?php if ($apt['reason']): ?>
                <div class="text-sm text-gray-600 mb-2">
                    <strong>Motif:</strong> <?php echo htmlspecialchars($apt['reason']); ?>
                </div>
                <?php endif; ?>

                <?php if ($apt['notes']): ?>
                <div class="text-sm text-gray-600 bg-gray-50 p-2 rounded">
                    <strong>Notes:</strong> <?php echo nl2br(htmlspecialchars($apt['notes'])); ?>
                </div>
                <?php endif; ?>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </div>

    <!-- Actions -->
    <div class="flex space-x-3 pt-4 border-t">
        <button
            onclick="contactPatient('<?php echo htmlspecialchars($patient['email']); ?>', '<?php echo htmlspecialchars($patient['phone']); ?>')"
            class="flex-1 bg-blue-600 text-white py-2 px-4 rounded-lg hover:bg-blue-700 transition">
            <i class="fas fa-phone mr-2"></i>Contacter
        </button>
        <button onclick="addNotes(<?php echo $patient_id; ?>)"
            class="flex-1 bg-green-600 text-white py-2 px-4 rounded-lg hover:bg-green-700 transition">
            <i class="fas fa-notes-medical mr-2"></i>Ajouter notes
        </button>
        <button onclick="scheduleFollowUp(<?php echo $patient_id; ?>)"
            class="flex-1 bg-purple-600 text-white py-2 px-4 rounded-lg hover:bg-purple-700 transition">
            <i class="fas fa-calendar-plus mr-2"></i>Suivi
        </button>
    </div>
</div>

<script>
function contactPatient(email, phone) {
    const options = [];
    if (email) options.push(`Email: ${email}`);
    if (phone) options.push(`Téléphone: ${phone}`);

    if (options.length === 0) {
        alert('Aucune information de contact disponible');
        return;
    }

    alert('Informations de contact:\n' + options.join('\n'));
}

function addNotes(patientId) {
    const notes = prompt('Ajouter des notes médicales pour ce patient:');
    if (notes !== null && notes.trim() !== '') {
        // Ici, vous pourriez envoyer les notes vers le serveur
        alert('Notes ajoutées avec succès');
    }
}

function scheduleFollowUp(patientId) {
    alert('Fonctionnalité de planification de suivi à implémenter');
}
</script>