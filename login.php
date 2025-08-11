<?php
require_once 'config.php';

$error = '';
$success = '';

// Traitement de la connexion
if ($_POST) {
    $email = sanitize($_POST['email']);
    $password = $_POST['password'];
    $user_type = sanitize($_POST['user_type']);
    
    if (!empty($email) && !empty($password) && !empty($user_type)) {
        $table = ($user_type === 'doctor') ? 'doctors' : 'patients';
        
        $stmt = $pdo->prepare("SELECT id, first_name, last_name, email, password FROM $table WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_type'] = $user_type;
            $_SESSION['user_name'] = $user['first_name'] . ' ' . $user['last_name'];
            $_SESSION['user_email'] = $user['email'];
            
            redirectToDashboard();
        } else {
            $error = 'Email ou mot de passe incorrect.';
        }
    } else {
        $error = 'Veuillez remplir tous les champs.';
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
    <title>Connexion - Gestion de RV Santé</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body class="bg-gradient-to-br from-blue-500 to-blue-700 min-h-screen flex items-center justify-center">
    <div class="bg-white rounded-2xl shadow-2xl p-8 w-full max-w-md">
        <div class="text-center mb-8">
            <div class="bg-blue-100 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                <i class="fas fa-hospital text-blue-600 text-2xl"></i>
            </div>
            <h1 class="text-3xl font-bold text-gray-800">Gestion de RV Santé</h1>
            <p class="text-gray-600 mt-2">Connectez-vous à votre compte</p>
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
        </div>
        <?php endif; ?>

        <form method="POST" class="space-y-6">
            <div>
                <label class="block text-gray-700 text-sm font-bold mb-2">Type de compte</label>
                <div class="grid grid-cols-2 gap-3">
                    <label class="flex items-center p-3 border rounded-lg cursor-pointer hover:bg-blue-50 transition">
                        <input type="radio" name="user_type" value="patient" class="sr-only" required>
                        <div class="user-type-option w-full text-center">
                            <i class="fas fa-user text-blue-500 text-xl mb-2"></i>
                            <div class="font-medium">Patient</div>
                        </div>
                    </label>
                    <label class="flex items-center p-3 border rounded-lg cursor-pointer hover:bg-blue-50 transition">
                        <input type="radio" name="user_type" value="doctor" class="sr-only" required>
                        <div class="user-type-option w-full text-center">
                            <i class="fas fa-user-md text-blue-500 text-xl mb-2"></i>
                            <div class="font-medium">Médecin</div>
                        </div>
                    </label>
                </div>
            </div>

            <div>
                <label for="email" class="block text-gray-700 text-sm font-bold mb-2">
                    <i class="fas fa-envelope mr-2"></i>Email
                </label>
                <input type="email" id="email" name="email" required
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition"
                    placeholder="votre@email.com">
            </div>

            <div>
                <label for="password" class="block text-gray-700 text-sm font-bold mb-2">
                    <i class="fas fa-lock mr-2"></i>Mot de passe
                </label>
                <div class="relative">
                    <input type="password" id="password" name="password" required
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition"
                        placeholder="••••••••">
                    <button type="button" onclick="togglePassword()"
                        class="absolute right-3 top-3 text-gray-500 hover:text-gray-700">
                        <i class="fas fa-eye" id="password-toggle-icon"></i>
                    </button>
                </div>
            </div>

            <button type="submit"
                class="w-full bg-blue-600 text-white py-3 px-4 rounded-lg font-bold text-lg hover:bg-blue-700 transition transform hover:scale-105 shadow-lg">
                <i class="fas fa-sign-in-alt mr-2"></i>Se connecter
            </button>
        </form>

        <div class="mt-6 text-center text-sm text-gray-600">
            <p>Pas encore de compte ?
                <a href="register.php" class="text-blue-600 hover:text-blue-800 font-medium">S'inscrire</a>
            </p>
            <a href="#" class="text-blue-600 hover:text-blue-800 mt-2 inline-block">Mot de passe oublié ?</a>
        </div>

        <div class="mt-8 pt-6 border-t border-gray-200 text-center">
            <a href="index.php" class="text-blue-600 hover:text-blue-800 font-medium">Retour à la page d'accueil</a>
        </div>
    </div>

    <script>
    // Gestion des types d'utilisateur
    document.querySelectorAll('input[name="user_type"]').forEach(radio => {
        radio.addEventListener('change', function() {
            document.querySelectorAll('.user-type-option').forEach(option => {
                option.parentElement.parentElement.classList.remove('border-blue-500',
                    'bg-blue-50');
            });

            if (this.checked) {
                this.parentElement.classList.add('border-blue-500', 'bg-blue-50');
            }
        });
    });

    // Toggle password visibility
    function togglePassword() {
        const passwordField = document.getElementById('password');
        const toggleIcon = document.getElementById('password-toggle-icon');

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

    // Auto-select patient by default
    document.querySelector('input[value="patient"]').checked = true;
    document.querySelector('input[value="patient"]').parentElement.classList.add('border-blue-500', 'bg-blue-50');
    </script>
</body>

</html>