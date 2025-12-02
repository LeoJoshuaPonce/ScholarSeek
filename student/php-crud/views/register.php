<?php
session_start();
require_once __DIR__ . '/../controllers/ApplicantController.php';

use Controllers\ApplicantController;

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $firstName = trim($_POST['firstName'] ?? '');
    $lastName = trim($_POST['lastName'] ?? '');
    $age = trim($_POST['age'] ?? '');
    $address = trim($_POST['address'] ?? '');
    $academicBackground = trim($_POST['academicBackground'] ?? '');
    $financialStatus = trim($_POST['financialStatus'] ?? '');
    $educationalLevel = trim($_POST['educationalLevel'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirmPassword = $_POST['confirmPassword'] ?? '';

    // Validation
    if (empty($firstName) || empty($lastName) || empty($age) || empty($address) || 
        empty($academicBackground) || empty($financialStatus) || empty($educationalLevel) || 
        empty($email) || empty($password) || empty($confirmPassword)) {
        $error = 'All fields are required';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Invalid email format';
    } elseif ($password !== $confirmPassword) {
        $error = 'Passwords do not match';
    } elseif (strlen($password) < 8) {
        $error = 'Password must be at least 8 characters long';
    } else {
        $controller = new ApplicantController();
        $result = $controller->register($firstName, $lastName, $age, $address, $academicBackground, $financialStatus, $educationalLevel, $email, $password);
        
        if ($result) {
            $success = 'Registration successful! Redirecting to login...';
            header("refresh:2;url=login.php");
        } else {
            $error = 'Email already exists or registration failed';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - ScholarSeek</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        .gradient-bg {
            background: linear-gradient(135deg, #c81e1e 0%, #e63946 50%, #ff6b6b 100%);
        }
        .gradient-text {
            background: linear-gradient(135deg, #c81e1e 0%, #e63946 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        .input-focus:focus {
            border-color: #e63946;
            box-shadow: 0 0 0 3px rgba(230, 57, 70, 0.1);
        }
        .animate-fade-in {
            animation: fadeIn 0.5s ease-in;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body class="min-h-screen gradient-bg flex items-center justify-center p-4">
    <div class="w-full max-w-4xl">
        <div class="bg-white rounded-2xl shadow-2xl overflow-hidden">
            <div class="grid md:grid-cols-2">
                <!-- Left Side - Branding -->
                <div class="hidden md:flex gradient-bg p-12 flex-col justify-center text-white">
                    <h1 class="text-4xl font-bold mb-6">ScholarSeek</h1>
                    <p class="text-lg opacity-90 mb-8">Connecting students with scholarship opportunities for quality education</p>
                    <div class="space-y-4">
                        <div class="flex items-start space-x-3">
                            <div class="w-2 h-2 bg-white rounded-full mt-2"></div>
                            <p class="text-sm">Discover scholarships tailored to your profile</p>
                        </div>
                        <div class="flex items-start space-x-3">
                            <div class="w-2 h-2 bg-white rounded-full mt-2"></div>
                            <p class="text-sm">Access opportunities from various institutions</p>
                        </div>
                        <div class="flex items-start space-x-3">
                            <div class="w-2 h-2 bg-white rounded-full mt-2"></div>
                            <p class="text-sm">Supporting SDG 4: Quality Education</p>
                        </div>
                    </div>
                </div>

                <!-- Right Side - Registration Form -->
                <div class="p-8 md:p-12">
                    <div class="mb-8">
                        <h2 class="text-3xl font-bold gradient-text mb-2">Create Account</h2>
                        <p class="text-gray-600">Join ScholarSeek to start your scholarship journey</p>
                    </div>

                    <?php if ($error): ?>
                        <div class="mb-6 p-4 bg-red-50 border border-red-200 rounded-lg text-red-700 text-sm animate-fade-in">
                            <?php echo htmlspecialchars($error); ?>
                        </div>
                    <?php endif; ?>

                    <?php if ($success): ?>
                        <div class="mb-6 p-4 bg-green-50 border border-green-200 rounded-lg text-green-700 text-sm animate-fade-in">
                            <?php echo htmlspecialchars($success); ?>
                        </div>
                    <?php endif; ?>

                    <form method="POST" action="" class="space-y-4">
                        <!-- Name Fields -->
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label for="firstName" class="block text-sm font-medium text-gray-700 mb-2">First Name</label>
                                <input type="text" id="firstName" name="firstName" required
                                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none input-focus transition"
                                    value="<?php echo htmlspecialchars($_POST['firstName'] ?? ''); ?>">
                            </div>
                            <div>
                                <label for="lastName" class="block text-sm font-medium text-gray-700 mb-2">Last Name</label>
                                <input type="text" id="lastName" name="lastName" required
                                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none input-focus transition"
                                    value="<?php echo htmlspecialchars($_POST['lastName'] ?? ''); ?>">
                            </div>
                        </div>

                        <!-- Age and Educational Level -->
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label for="age" class="block text-sm font-medium text-gray-700 mb-2">Age</label>
                                <input type="number" id="age" name="age" required min="1" max="120"
                                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none input-focus transition"
                                    value="<?php echo htmlspecialchars($_POST['age'] ?? ''); ?>">
                            </div>
                            <div>
                                <label for="educationalLevel" class="block text-sm font-medium text-gray-700 mb-2">Educational Level</label>
                                <select id="educationalLevel" name="educationalLevel" required
                                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none input-focus transition">
                                    <option value="">Select Level</option>
                                    <option value="Senior High School" <?php echo (($_POST['educationalLevel'] ?? '') === 'Senior High School') ? 'selected' : ''; ?>>Senior High School</option>
                                    <option value="Undergraduate" <?php echo (($_POST['educationalLevel'] ?? '') === 'Undergraduate') ? 'selected' : ''; ?>>Undergraduate</option>
                                    <option value="Graduate" <?php echo (($_POST['educationalLevel'] ?? '') === 'Graduate') ? 'selected' : ''; ?>>Graduate</option>
                                </select>
                            </div>
                        </div>

                        <!-- Address -->
                        <div>
                            <label for="address" class="block text-sm font-medium text-gray-700 mb-2">Address</label>
                            <input type="text" id="address" name="address" required
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none input-focus transition"
                                value="<?php echo htmlspecialchars($_POST['address'] ?? ''); ?>">
                        </div>

                        <!-- Academic Background -->
                        <div>
                            <label for="academicBackground" class="block text-sm font-medium text-gray-700 mb-2">Academic Background</label>
                            <textarea id="academicBackground" name="academicBackground" required rows="3"
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none input-focus transition resize-none"
                                placeholder="Describe your academic history, achievements, and current program"><?php echo htmlspecialchars($_POST['academicBackground'] ?? ''); ?></textarea>
                        </div>

                        <!-- Financial Status -->
                        <div>
                            <label for="financialStatus" class="block text-sm font-medium text-gray-700 mb-2">Financial Status</label>
                            <select id="financialStatus" name="financialStatus" required
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none input-focus transition">
                                <option value="">Select Status</option>
                                <option value="Low Income" <?php echo (($_POST['financialStatus'] ?? '') === 'Low Income') ? 'selected' : ''; ?>>Low Income</option>
                                <option value="Middle Income" <?php echo (($_POST['financialStatus'] ?? '') === 'Middle Income') ? 'selected' : ''; ?>>Middle Income</option>
                                <option value="Need-based" <?php echo (($_POST['financialStatus'] ?? '') === 'Need-based') ? 'selected' : ''; ?>>Need-based</option>
                            </select>
                        </div>

                        <!-- Email -->
                        <div>
                            <label for="email" class="block text-sm font-medium text-gray-700 mb-2">Email Address</label>
                            <input type="email" id="email" name="email" required
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none input-focus transition"
                                value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>">
                        </div>

                        <!-- Password Fields -->
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label for="password" class="block text-sm font-medium text-gray-700 mb-2">Password</label>
                                <input type="password" id="password" name="password" required minlength="8"
                                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none input-focus transition">
                                <p class="text-xs text-gray-500 mt-1">Minimum 8 characters</p>
                            </div>
                            <div>
                                <label for="confirmPassword" class="block text-sm font-medium text-gray-700 mb-2">Confirm Password</label>
                                <input type="password" id="confirmPassword" name="confirmPassword" required minlength="8"
                                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none input-focus transition">
                            </div>
                        </div>

                        <!-- Submit Button -->
                        <button type="submit"
                            class="w-full gradient-bg text-white font-semibold py-3 px-6 rounded-lg hover:opacity-90 transition duration-300 shadow-lg">
                            Create Account
                        </button>

                        <!-- Login Link -->
                        <p class="text-center text-sm text-gray-600 mt-6">
                            Already have an account? 
                            <a href="login.php" class="text-red-600 hover:text-red-700 font-medium">Sign in here</a>
                        </p>
                    </form>
                </div>
            </div>
        </div>

        <!-- Mobile Branding -->
        <div class="md:hidden text-center mt-6 text-white">
            <p class="text-sm opacity-90">Supporting SDG 4: Quality Education</p>
        </div>
    </div>

    <script>
        // Password match validation
        const password = document.getElementById('password');
        const confirmPassword = document.getElementById('confirmPassword');

        confirmPassword.addEventListener('input', function() {
            if (password.value !== confirmPassword.value) {
                confirmPassword.setCustomValidity('Passwords do not match');
            } else {
                confirmPassword.setCustomValidity('');
            }
        });
    </script>
</body>
</html>