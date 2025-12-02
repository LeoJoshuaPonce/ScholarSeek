<?php
session_start();
require_once __DIR__ . '/../controllers/ApplicantController.php';

use Controllers\ApplicantController;

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    // Validation
    if (empty($email) || empty($password)) {
        $error = 'All fields are required';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Invalid email format';
    } else {
        $controller = new ApplicantController();
        $result = $controller->login($email, $password);
        
        if ($result) {
            $_SESSION['applicant_id'] = $result['id'];
            $_SESSION['applicant_email'] = $result['email'];
            $_SESSION['applicant_name'] = $result['firstName'] . ' ' . $result['lastName'];
            header("Location: /ScholarSeek/student/php-crud/views/applicant_dashboard.php");
            exit();
        } else {
            $error = 'Invalid email or password';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - ScholarSeek</title>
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
        .pattern-dots {
            background-image: radial-gradient(rgba(255, 255, 255, 0.1) 1px, transparent 1px);
            background-size: 20px 20px;
        }
    </style>
</head>
<body class="min-h-screen gradient-bg flex items-center justify-center p-4">
    <div class="w-full max-w-5xl">
        <div class="bg-white rounded-2xl shadow-2xl overflow-hidden">
            <div class="grid md:grid-cols-5">
                <!-- Left Side - Branding -->
                <div class="hidden md:flex md:col-span-2 gradient-bg pattern-dots p-12 flex-col justify-center text-white relative">
                    <div class="relative z-10">
                        <h1 class="text-5xl font-bold mb-6 gradient-text mb-2" >ScholarSeek</h1>
                        <p class="text-lg opacity-90 mb-8 text-black">Your gateway to quality education through accessible scholarship opportunities</p>
                        <div class="space-y-4">
                            <div class="flex items-start space-x-3">
                                <div class="w-2 h-2 bg-white rounded-full mt-2 flex-shrink-0"></div>
                                <p class="text-sm text-black">Centralized scholarship database</p>
                            </div>
                            <div class="flex items-start space-x-3">
                                <div class="w-2 h-2 bg-white rounded-full mt-2 flex-shrink-0"></div>
                                <p class="text-sm text-black">Personalized recommendations</p>
                            </div>
                            <div class="flex items-start space-x-3">
                                <div class="w-2 h-2 bg-white rounded-full mt-2 flex-shrink-0"></div>
                                <p class="text-sm text-black">Advanced search and filtering</p>
                            </div>
                            <div class="flex items-start space-x-3">
                                <div class="w-2 h-2 bg-white rounded-full mt-2 flex-shrink-0"></div>
                                <p class="text-sm text-black">Supporting SDG 4: Quality Education</p>
                            </div>
                        </div>
                    </div>
                    <div class="absolute bottom-0 right-0 w-32 h-32 bg-white opacity-5 rounded-tl-full"></div>
                    <div class="absolute top-0 left-0 w-24 h-24 bg-white opacity-5 rounded-br-full"></div>
                </div>

                <!-- Right Side - Login Form -->
                <div class="md:col-span-3 p-8 md:p-12 lg:p-16 flex items-center">
                    <div class="w-full">
                        <div class="mb-8">
                            <h2 class="text-3xl md:text-4xl font-bold gradient-text mb-2">Welcome Back</h2>
                            <p class="text-gray-600">Sign in to continue your scholarship journey</p>
                        </div>

                        <?php if ($error): ?>
                            <div class="mb-6 p-4 bg-red-50 border border-red-200 rounded-lg text-red-700 text-sm animate-fade-in">
                                <?php echo htmlspecialchars($error); ?>
                            </div>
                        <?php endif; ?>

                        <form method="POST" action="" class="space-y-6">
                            <!-- Email -->
                            <div>
                                <label for="email" class="block text-sm font-medium text-gray-700 mb-2">Email Address</label>
                                <input type="email" id="email" name="email" required
                                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none input-focus transition"
                                    placeholder="your.email@example.com"
                                    value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>">
                            </div>

                            <!-- Password -->
                            <div>
                                <label for="password" class="block text-sm font-medium text-gray-700 mb-2">Password</label>
                                <input type="password" id="password" name="password" required
                                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none input-focus transition"
                                    placeholder="Enter your password">
                            </div>

                            <!-- Remember Me & Forgot Password -->
                            <div class="flex items-center justify-between">
                                <label class="flex items-center">
                                    <input type="checkbox" name="remember" class="w-4 h-4 text-red-600 border-gray-300 rounded focus:ring-red-500">
                                    <span class="ml-2 text-sm text-gray-600">Remember me</span>
                                </label>
                                <a href="forgot-password.php" class="text-sm text-red-600 hover:text-red-700 font-medium">
                                    Forgot password?
                                </a>
                            </div>

                            <!-- Submit Button -->
                            <button type="submit"
                                class="w-full gradient-bg text-white font-semibold py-3 px-6 rounded-lg hover:opacity-90 transition duration-300 shadow-lg">
                                Sign In
                            </button>

                            <!-- Divider -->
                            <div class="relative my-6">
                                <div class="absolute inset-0 flex items-center">
                                    <div class="w-full border-t border-gray-300"></div>
                                </div>
                                <div class="relative flex justify-center text-sm">
                                    <span class="px-4 bg-white text-gray-500">New to ScholarSeek?</span>
                                </div>
                            </div>

                            <!-- Register Link -->
                            <div class="text-center">
                                <a href="/../ScholarSeek/student/php-crud/views/register.php" 
                                    class="inline-block w-full text-center border-2 border-red-600 text-red-600 font-semibold py-3 px-6 rounded-lg hover:bg-red-50 transition duration-300">
                                    Create an Account
                                </a>
                            </div>
                        </form>

                        <!-- Additional Info -->
                        <div class="mt-8 pt-6 border-t border-gray-200">
                            <p class="text-xs text-gray-500 text-center">
                                By signing in, you agree to our Terms of Service and Privacy Policy
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Mobile Branding -->
        <div class="md:hidden text-center mt-6 text-white">
            <h2 class="text-2xl font-bold mb-2">ScholarSeek</h2>
            <p class="text-sm opacity-90">Supporting SDG 4: Quality Education</p>
        </div>
    </div>

    <script>
        // Add focus animation to inputs
        const inputs = document.querySelectorAll('input');
        inputs.forEach(input => {
            input.addEventListener('focus', function() {
                this.parentElement.classList.add('animate-fade-in');
            });
        });

        // Form validation feedback
        const form = document.querySelector('form');
        form.addEventListener('submit', function(e) {
            const email = document.getElementById('email').value;
            const password = document.getElementById('password').value;

            if (!email || !password) {
                e.preventDefault();
                alert('Please fill in all fields');
            }
        });
    </script>
</body>
</html>