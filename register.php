<?php
require_once 'config.php';

$error = '';
$success = '';

// Récupérer les spécialités pour les médecins
$stmt = $pdo->query("SELECT * FROM specialities ORDER BY name");
$specialities = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Traitement de l'inscription
if ($_POST) {
    $user_type = sanitize($_POST['user_type']);
    $first_name = sanitize($_POST['first_name']);
    $last_name = sanitize($_POST['last_name']);
    $email = sanitize($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $phone = sanitize($_POST['phone']);
    
    // Validation
    if (empty($first_name) || empty($last_name) || empty($email) || empty($password) || empty($user_type)) {
        $error = 'Veuillez remplir tous les champs obligatoires.';
    } elseif ($password !== $confirm_password) {
        $error = 'Les mots de passe ne correspondent pas.';
    } elseif (strlen($password) < 6) {
        $error = 'Le mot de passe doit contenir au moins 6 caractères.';
    } else {
        // Vérifier si l'email existe déjà
        $table = ($user_type === 'doctor') ? 'doctors' : 'patients';
        $stmt = $pdo->prepare("SELECT id FROM $table WHERE email = ?");
        $stmt->execute([$email]);
        
        if ($stmt->fetch()) {
            $error = 'Cet email est déjà utilisé.';
        } else {
            // Hash du mot de passe
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            
            if ($user_type === 'doctor') {
                $speciality = sanitize($_POST['speciality']);
                $experience = intval($_POST['experience']);
                
                if (empty($speciality)) {
                    $error = 'Veuillez sélectionner une spécialité.';
                } else {
                    $stmt = $pdo->prepare("INSERT INTO doctors (first_name, last_name, email, password, speciality, phone, experience_years) VALUES (?, ?, ?, ?, ?, ?, ?)");
                    $stmt->execute([$first_name, $last_name, $email, $hashed_password, $speciality, $phone, $experience]);
                    $success = 'Compte médecin créé avec succès ! Vous pouvez maintenant vous connecter.';
                }
            } else {
                $date_of_birth = $_POST['date_of_birth'] ? $_POST['date_of_birth'] : null;
                
                $stmt = $pdo->prepare("INSERT INTO patients (first_name, last_name, email, password, phone, date_of_birth) VALUES (?, ?, ?, ?, ?, ?)");
                $stmt->execute([$first_name, $last_name, $email, $hashed_password, $phone, $date_of_birth]);
                $success = 'Compte patient créé avec succès ! Vous pouvez maintenant vous connecter.';
            }
        }
    }
}

// Rediriger si déjà connecté
if (isLoggedIn()) {
    redirectToDashboard();
}
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription - Gestion de RV Santé</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body class="bg-gradient-to-br from-blue-500 to-blue-700 min-h-screen py-8">
    <div class="container mx-auto px-4">
        <div class="bg-white rounded-2xl shadow-2xl p-8 max-w-2xl mx-auto">
            <div class="text-center mb-8">
                <div class="bg-blue-100 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-user-plus text-blue-600 text-2xl"></i>
                </div>
                <h1 class="text-3xl font-bold text-gray-800">Créer un compte</h1>
                <p class="text-gray-600 mt-2">Rejoignez Gestion de RV Santé</p>
            </div>

            <?php if ($error): ?>
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                <i class="fas fa-exclamation-circle mr-2"></i>
                <?php echo $error; ?>
            </div>
            <?php endif; ?>

            <?php if ($success): ?>
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                <i class="fas fa-check-circle mr-2"></i>
                <?php echo $success; ?>
                <div class="mt-2">
                    <a href="login.php" class="text-green-800 font-bold hover:underline">Aller à la connexion →</a>
                </div>
            </div>
            <?php endif; ?>

            <form method="POST" class="space-y-6">
                <!-- Type de compte -->
                <div>
                    <label class="block text-gray-700 text-sm font-bold mb-2">Type de compte *</label>
                    <div class="grid grid-cols-2 gap-3">
                        <label
                            class="flex items-center p-3 border rounded-lg cursor-pointer hover:bg-blue-50 transition">
                            <input type="radio" name="user_type" value="patient" class="sr-only" required
                                onchange="toggleUserFields()">
                            <div class="user-type-option w-full text-center">
                                <i class="fas fa-user text-blue-500 text-xl mb-2"></i>
                                <div class="font-medium">Patient</div>
                            </div>
                        </label>
                        <label
                            class="flex items-center p-3 border rounded-lg cursor-pointer hover:bg-blue-50 transition">
                            <input type="radio" name="user_type" value="doctor" class="sr-only" required
                                onchange="toggleUserFields()">
                            <div class="user-type-option w-full text-center">
                                <i class="fas fa-user-md text-blue-500 text-xl mb-2"></i>
                                <div class="font-medium">Médecin</div>
                            </div>
                        </label>
                    </div>
                </div>

                <!-- Informations de base -->
                <div class="grid md:grid-cols-2 gap-4">
                    <div>
                        <label for="first_name" class="block text-gray-700 text-sm font-bold mb-2">
                            Prénom *
                        </label>
                        <input type="text" id="first_name" name="first_name" required
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition"
                            value="<?php echo isset($_POST['first_name']) ? htmlspecialchars($_POST['first_name']) : ''; ?>">
                    </div>
                    <div>
                        <label for="last_name" class="block text-gray-700 text-sm font-bold mb-2">
                            Nom *
                        </label>
                        <input type="text" id="last_name" name="last_name" required
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition"
                            value="<?php echo isset($_POST['last_name']) ? htmlspecialchars($_POST['last_name']) : ''; ?>">
                    </div>
                </div>

                <div>
                    <label for="email" class="block text-gray-700 text-sm font-bold mb-2">
                        <i class="fas fa-envelope mr-2"></i>Email *
                    </label>
                    <input type="email" id="email" name="email" required
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition"
                        value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
                </div>

                <div>
                    <label for="phone" class="block text-gray-700 text-sm font-bold mb-2">
                        <i class="fas fa-phone mr-2"></i>Téléphone
                    </label>
                    <input type="tel" id="phone" name="phone"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition"
                        value="<?php echo isset($_POST['phone']) ? htmlspecialchars($_POST['phone']) : ''; ?>">
                </div>

                <!-- Champs spécifiques aux patients -->
                <div id="patient-fields" class="hidden">
                    <div>
                        <label for="date_of_birth" class="block text-gray-700 text-sm font-bold mb-2">
                            <i class="fas fa-calendar mr-2"></i>Date de naissance
                        </label>
                        <input type="date" id="date_of_birth" name="date_of_birth"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition"
                            value="<?php echo isset($_POST['date_of_birth']) ? $_POST['date_of_birth'] : ''; ?>">
                    </div>
                </div>

                <!-- Champs spécifiques aux médecins -->
                <div id="doctor-fields" class="hidden space-y-4">
                    <div>
                        <label for="speciality" class="block text-gray-700 text-sm font-bold mb-2">
                            <i class="fas fa-stethoscope mr-2"></i>Spécialité *
                        </label>
                        <select id="speciality" name="speciality"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition">
                            <option value="">Sélectionnez une spécialité</option>
                            <?php foreach ($specialities as $spec): ?>
                            <option value="<?php echo htmlspecialchars($spec['name']); ?>"
                                <?php echo (isset($_POST['speciality']) && $_POST['speciality'] === $spec['name']) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($spec['name']); ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div>
                        <label for="experience" class="block text-gray-700 text-sm font-bold mb-2">
                            <i class="fas fa-award mr-2"></i>Années d'expérience
                        </label>
                        <input type="number" id="experience" name="experience" min="0" max="50"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition"
                            value="<?php echo isset($_POST['experience']) ? $_POST['experience'] : '0'; ?>">
                    </div>
                </div>

                <!-- Mot de passe -->
                <div class="grid md:grid-cols-2 gap-4">
                    <div>
                        <label for="password" class="block text-gray-700 text-sm font-bold mb-2">
                            <i class="fas fa-lock mr-2"></i>Mot de passe *
                        </label>
                        <div class="relative">
                            <input type="password" id="password" name="password" required
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition"
                                placeholder="Min. 6 caractères">
                            <button type="button" onclick="togglePassword('password')"
                                class="absolute right-3 top-3 text-gray-500 hover:text-gray-700">
                                <i class="fas fa-eye" id="password-toggle-icon"></i>
                            </button>
                        </div>
                    </div>
                    <div>
                        <label for="confirm_password" class="block text-gray-700 text-sm font-bold mb-2">
                            <i class="fas fa-lock mr-2"></i>Confirmer *
                        </label>
                        <div class="relative">
                            <input type="password" id="confirm_password" name="confirm_password" required
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition"
                                placeholder="Confirmer le mot de passe">
                            <button type="button" onclick="togglePassword('confirm_password')"
                                class="absolute right-3 top-3 text-gray-500 hover:text-gray-700">
                                <i class="fas fa-eye" id="confirm-password-toggle-icon"></i>
                            </button>
                        </div>
                    </div>
                </div>

                <div class="flex items-center">
                    <input type="checkbox" id="terms" name="terms" required class="mr-3">
                    <label for="terms" class="text-sm text-gray-600">
                        J'accepte les <a href="#" class="text-blue-600 hover:underline">conditions d'utilisation</a>
                        et la <a href="#" class="text-blue-600 hover:underline">politique de confidentialité</a>
                    </label>
                </div>

                <button type="submit"
                    class="w-full bg-blue-600 text-white py-3 px-4 rounded-lg font-bold text-lg hover:bg-blue-700 transition transform hover:scale-105 shadow-lg">
                    <i class="fas fa-user-plus mr-2"></i>Créer mon compte
                </button>
            </form>

            <div class="mt-6 text-center text-sm text-gray-600">
                <p>Vous avez déjà un compte ?
                    <a href="login.php" class="text-blue-600 hover:text-blue-800 font-medium">Se connecter</a>
                </p>
            </div>
        </div>
    </div>

    <script>
    // Gestion des types d'utilisateur
    function toggleUserFields() {
        const userType = document.querySelector('input[name="user_type"]:checked').value;
        const patientFields = document.getElementById('patient-fields');
        const doctorFields = document.getElementById('doctor-fields');
        const specialityField = document.getElementById('speciality');

        // Reset visual selection
        document.querySelectorAll('.user-type-option').forEach(option => {
            option.parentElement.parentElement.classList.remove('border-blue-500', 'bg-blue-50');
        });

        // Highlight selected option
        document.querySelector(`input[value="${userType}"]`).parentElement.classList.add('border-blue-500',
            'bg-blue-50');

        if (userType === 'patient') {
            patientFields.classList.remove('hidden');
            doctorFields.classList.add('hidden');
            specialityField.removeAttribute('required');
        } else {
            doctorFields.classList.remove('hidden');
            patientFields.classList.add('hidden');
            specialityField.setAttribute('required', 'required');
        }
    }

    // Toggle password visibility
    function togglePassword(fieldId) {
        const passwordField = document.getElementById(fieldId);
        const toggleIcon = document.getElementById(fieldId + '-toggle-icon');

        if (passwordField.type === 'password') {
            passwordField.type = 'text';
            toggleIcon.classList.remove('fa-eye');
            toggleIcon.classList.add('fa-eye-slash');
        } else {
            passwordField.type = 'password';
            toggleIcon.classList.remove('fa-eye-slash');
            toggleIcon.classList.add('fa-eye');
        }
    }

    // Validation du mot de passe en temps réel
    document.getElementById('confirm_password').addEventListener('input', function() {
        const password = document.getElementById('password').value;
        const confirmPassword = this.value;

        if (confirmPassword && password !== confirmPassword) {
            this.classList.add('border-red-500');
            this.classList.remove('border-gray-300');
        } else {
            this.classList.remove('border-red-500');
            this.classList.add('border-gray-300');
        }
    });

    // Auto-select patient by default
    document.querySelector('input[value="patient"]').checked = true;
    toggleUserFields();
    </script>
</body>

</html>