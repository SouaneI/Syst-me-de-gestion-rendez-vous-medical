<?php
require_once 'config.php';

header('Content-Type: application/json');

if (!isLoggedIn()) {
    echo json_encode(['success' => false, 'message' => 'Non autorisé']);
    exit;
}

$response = ['success' => false, 'message' => ''];

try {
    if ($_POST['action'] === 'create_appointment') {
        // Vérifier que c'est un patient
        if ($_SESSION['user_type'] !== 'patient') {
            throw new Exception('Seuls les patients peuvent créer des rendez-vous');
        }
        
        $patient_id = $_SESSION['user_id'];
        $doctor_id = intval($_POST['doctor_id']);
        $appointment_date = $_POST['appointment_date'];
        $appointment_time = $_POST['appointment_time'];
        $reason = sanitize($_POST['reason']);
        
        // Validations
        if (empty($doctor_id) || empty($appointment_date) || empty($appointment_time)) {
            throw new Exception('Tous les champs obligatoires doivent être remplis');
        }
        
        // Vérifier que la date n'est pas dans le passé
        if ($appointment_date < date('Y-m-d')) {
            throw new Exception('Impossible de prendre un rendez-vous dans le passé');
        }
        
        // Vérifier que l'heure n'est pas dans le passé pour aujourd'hui
        if ($appointment_date === date('Y-m-d') && $appointment_time <= date('H:i')) {
            throw new Exception('Impossible de prendre un rendez-vous dans le passé');
        }
        
        // Vérifier si le médecin existe
        $stmt = $pdo->prepare("SELECT id, first_name, last_name FROM doctors WHERE id = ?");
        $stmt->execute([$doctor_id]);
        $doctor = $stmt->fetch();
        if (!$doctor) {
            throw new Exception('Médecin introuvable');
        }
        
        // Vérifier si le créneau est déjà pris
        $stmt = $pdo->prepare("SELECT id FROM appointments WHERE doctor_id = ? AND appointment_date = ? AND appointment_time = ? AND status != 'cancelled'");
        $stmt->execute([$doctor_id, $appointment_date, $appointment_time]);
        if ($stmt->fetch()) {
            throw new Exception('Ce créneau est déjà réservé');
        }
        
        // Vérifier que le patient n'a pas déjà un RDV à cette heure
        $stmt = $pdo->prepare("SELECT id FROM appointments WHERE patient_id = ? AND appointment_date = ? AND appointment_time = ? AND status != 'cancelled'");
        $stmt->execute([$patient_id, $appointment_date, $appointment_time]);
        if ($stmt->fetch()) {
            throw new Exception('Vous avez déjà un rendez-vous à cette heure');
        }
        
        // Créer le rendez-vous
        $stmt = $pdo->prepare("INSERT INTO appointments (patient_id, doctor_id, appointment_date, appointment_time, reason, status, created_at) VALUES (?, ?, ?, ?, ?, 'pending', NOW())");
        $stmt->execute([$patient_id, $doctor_id, $appointment_date, $appointment_time, $reason]);
        
        $appointment_id = $pdo->lastInsertId();
        
        $response['success'] = true;
        $response['message'] = 'Rendez-vous créé avec succès';
        $response['data'] = [
            'appointment_id' => $appointment_id,
            'doctor_name' => $doctor['first_name'] . ' ' . $doctor['last_name']
        ];
        
        // Log de l'activité
        error_log("Nouveau RDV créé - Patient: {$patient_id}, Médecin: {$doctor_id}, Date: {$appointment_date} {$appointment_time}");
        
    } elseif ($_POST['action'] === 'update_status') {
        // Vérifier que c'est un médecin
        if ($_SESSION['user_type'] !== 'doctor') {
            throw new Exception('Seuls les médecins peuvent modifier le statut des rendez-vous');
        }
        
        $appointment_id = intval($_POST['appointment_id']);
        $status = sanitize($_POST['status']);
        $doctor_id = $_SESSION['user_id'];
        $notes = isset($_POST['notes']) ? sanitize($_POST['notes']) : null;
        
        // Valider le statut
        $valid_statuses = ['pending', 'confirmed', 'completed', 'cancelled'];
        if (!in_array($status, $valid_statuses)) {
            throw new Exception('Statut invalide');
        }
        
        // Vérifier que le rendez-vous appartient bien au médecin connecté
        $stmt = $pdo->prepare("SELECT id, status, patient_id FROM appointments WHERE id = ? AND doctor_id = ?");
        $stmt->execute([$appointment_id, $doctor_id]);
        $appointment = $stmt->fetch();
        
        if (!$appointment) {
            throw new Exception('Rendez-vous introuvable ou non autorisé');
        }
        
        // Empêcher certaines transitions de statut
        if ($appointment['status'] === 'completed' && $status !== 'completed') {
            throw new Exception('Impossible de modifier un rendez-vous terminé');
        }
        
        // Mettre à jour le statut et les notes
        if ($notes) {
            $stmt = $pdo->prepare("UPDATE appointments SET status = ?, notes = ?, updated_at = NOW() WHERE id = ?");
            $stmt->execute([$status, $notes, $appointment_id]);
        } else {
            $stmt = $pdo->prepare("UPDATE appointments SET status = ?, updated_at = NOW() WHERE id = ?");
            $stmt->execute([$status, $appointment_id]);
        }
        
        $response['success'] = true;
        $response['message'] = 'Statut mis à jour avec succès';
        
        // Log de l'activité
        error_log("Statut RDV mis à jour - ID: {$appointment_id}, Nouveau statut: {$status}, Médecin: {$doctor_id}");
        
    } elseif ($_POST['action'] === 'cancel_appointment') {
        // Les patients peuvent annuler leurs propres rendez-vous
        if ($_SESSION['user_type'] !== 'patient') {
            throw new Exception('Action non autorisée');
        }
        
        $appointment_id = intval($_POST['appointment_id']);
        $patient_id = $_SESSION['user_id'];
        
        // Vérifier que le rendez-vous appartient bien au patient connecté
        $stmt = $pdo->prepare("SELECT id, appointment_date, appointment_time, status FROM appointments WHERE id = ? AND patient_id = ?");
        $stmt->execute([$appointment_id, $patient_id]);
        $appointment = $stmt->fetch();
        
        if (!$appointment) {
            throw new Exception('Rendez-vous introuvable ou non autorisé');
        }
        
        // Vérifier que le rendez-vous peut être annulé
        if ($appointment['status'] === 'cancelled') {
            throw new Exception('Ce rendez-vous est déjà annulé');
        }
        
        if ($appointment['status'] === 'completed') {
            throw new Exception('Impossible d\'annuler un rendez-vous terminé');
        }
        
        // Vérifier le délai d'annulation (au moins 2 heures avant)
        $appointment_datetime = $appointment['appointment_date'] . ' ' . $appointment['appointment_time'];
        $appointment_timestamp = strtotime($appointment_datetime);
        $current_timestamp = time();
        $time_difference = $appointment_timestamp - $current_timestamp;
        
        if ($time_difference < 7200) { // 2 heures = 7200 secondes
            throw new Exception('Impossible d\'annuler un rendez-vous moins de 2 heures avant l\'heure prévue');
        }
        
        // Annuler le rendez-vous
        $stmt = $pdo->prepare("UPDATE appointments SET status = 'cancelled', updated_at = NOW() WHERE id = ?");
        $stmt->execute([$appointment_id]);
        
        $response['success'] = true;
        $response['message'] = 'Rendez-vous annulé avec succès';
        
        // Log de l'activité
        error_log("RDV annulé par patient - ID: {$appointment_id}, Patient: {$patient_id}");
        
    } elseif ($_POST['action'] === 'add_notes') {
        // Seuls les médecins peuvent ajouter des notes
        if ($_SESSION['user_type'] !== 'doctor') {
            throw new Exception('Seuls les médecins peuvent ajouter des notes');
        }
        
        $appointment_id = intval($_POST['appointment_id']);
        $notes = sanitize($_POST['notes']);
        $doctor_id = $_SESSION['user_id'];
        
        if (empty($notes)) {
            throw new Exception('Les notes ne peuvent pas être vides');
        }
        
        // Vérifier que le rendez-vous appartient au médecin
        $stmt = $pdo->prepare("SELECT id FROM appointments WHERE id = ? AND doctor_id = ?");
        $stmt->execute([$appointment_id, $doctor_id]);
        if (!$stmt->fetch()) {
            throw new Exception('Rendez-vous introuvable ou non autorisé');
        }
        
        // Ajouter les notes
        $stmt = $pdo->prepare("UPDATE appointments SET notes = ?, updated_at = NOW() WHERE id = ?");
        $stmt->execute([$notes, $appointment_id]);
        
        $response['success'] = true;
        $response['message'] = 'Notes ajoutées avec succès';
        
    } elseif ($_POST['action'] === 'get_appointment_details') {
        $appointment_id = intval($_POST['appointment_id']);
        $user_id = $_SESSION['user_id'];
        $user_type = $_SESSION['user_type'];
        
        // Construire la requête selon le type d'utilisateur
        if ($user_type === 'doctor') {
            $stmt = $pdo->prepare("
                SELECT a.*, p.first_name as patient_first_name, p.last_name as patient_last_name, p.email as patient_email, p.phone as patient_phone
                FROM appointments a 
                JOIN patients p ON a.patient_id = p.id 
                WHERE a.id = ? AND a.doctor_id = ?
            ");
            $stmt->execute([$appointment_id, $user_id]);
        } else {
            $stmt = $pdo->prepare("
                SELECT a.*, d.first_name as doctor_first_name, d.last_name as doctor_last_name, d.speciality
                FROM appointments a 
                JOIN doctors d ON a.doctor_id = d.id 
                WHERE a.id = ? AND a.patient_id = ?
            ");
            $stmt->execute([$appointment_id, $user_id]);
        }
        
        $appointment = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if (!$appointment) {
            throw new Exception('Rendez-vous introuvable');
        }
        
        $response['success'] = true;
        $response['data'] = $appointment;
        
    } elseif ($_POST['action'] === 'reschedule_appointment') {
        // Permettre aux patients de reporter leurs RDV
        if ($_SESSION['user_type'] !== 'patient') {
            throw new Exception('Action non autorisée');
        }
        
        $appointment_id = intval($_POST['appointment_id']);
        $new_date = $_POST['new_date'];
        $new_time = $_POST['new_time'];
        $patient_id = $_SESSION['user_id'];
        
        // Validations
        if (empty($new_date) || empty($new_time)) {
            throw new Exception('Nouvelle date et heure requises');
        }
        
        if ($new_date < date('Y-m-d')) {
            throw new Exception('Impossible de reporter à une date passée');
        }
        
        // Vérifier que le RDV appartient au patient
        $stmt = $pdo->prepare("SELECT doctor_id, status FROM appointments WHERE id = ? AND patient_id = ?");
        $stmt->execute([$appointment_id, $patient_id]);
        $appointment = $stmt->fetch();
        
        if (!$appointment) {
            throw new Exception('Rendez-vous introuvable');
        }
        
        if ($appointment['status'] !== 'pending' && $appointment['status'] !== 'confirmed') {
            throw new Exception('Impossible de reporter ce rendez-vous');
        }
        
        // Vérifier que le nouveau créneau est libre
        $stmt = $pdo->prepare("SELECT id FROM appointments WHERE doctor_id = ? AND appointment_date = ? AND appointment_time = ? AND status != 'cancelled' AND id != ?");
        $stmt->execute([$appointment['doctor_id'], $new_date, $new_time, $appointment_id]);
        if ($stmt->fetch()) {
            throw new Exception('Ce nouveau créneau est déjà réservé');
        }
        
        // Reporter le RDV
        $stmt = $pdo->prepare("UPDATE appointments SET appointment_date = ?, appointment_time = ?, status = 'pending', updated_at = NOW() WHERE id = ?");
        $stmt->execute([$new_date, $new_time, $appointment_id]);
        
        $response['success'] = true;
        $response['message'] = 'Rendez-vous reporté avec succès';
        
    } else {
        throw new Exception('Action non reconnue');
    }
    
} catch (Exception $e) {
    $response['message'] = $e->getMessage();
    error_log("Erreur appointment_handler: " . $e->getMessage());
}

echo json_encode($response);
?>