<?php
// config.php - Configuration de la base de données
session_start();

// Configuration de la base de données
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'medicare_system');

// Connexion à la base de données
try {
    $pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8", DB_USER, DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Erreur de connexion à la base de données : " . $e->getMessage());
}

// Fonction pour sécuriser les données
function sanitize($data) {
    return htmlspecialchars(trim($data));
}

// Fonction pour vérifier si l'utilisateur est connecté
function isLoggedIn() {
    return isset($_SESSION['user_id']) && isset($_SESSION['user_type']);
}

// Fonction pour rediriger selon le type d'utilisateur
function redirectToDashboard() {
    if (isLoggedIn()) {
        if ($_SESSION['user_type'] === 'doctor') {
            header('Location: doctor_dashboard.php');
        } else {
            header('Location: patient_dashboard.php');
        }
        exit;
    }
}

// Fonction pour vérifier le type d'utilisateur
function requireUserType($type) {
    if (!isLoggedIn() || $_SESSION['user_type'] !== $type) {
        header('Location: index.php');
        exit;
    }
}

// Format des dates en français
function formatDateFr($date) {
    $mois = [
        1 => 'janvier', 2 => 'février', 3 => 'mars', 4 => 'avril',
        5 => 'mai', 6 => 'juin', 7 => 'juillet', 8 => 'août',
        9 => 'septembre', 10 => 'octobre', 11 => 'novembre', 12 => 'décembre'
    ];
    
    $timestamp = strtotime($date);
    $jour = date('j', $timestamp);
    $mois_num = date('n', $timestamp);
    $annee = date('Y', $timestamp);
    
    return $jour . ' ' . $mois[$mois_num] . ' ' . $annee;
}
?>