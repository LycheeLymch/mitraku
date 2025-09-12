<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
include '../config/config.php';

// cegah cache
header("Cache-Control: no-cache, no-store, must-revalidate");
header("Pragma: no-cache");
header("Expires: 0");

// jika sudah login
if (isset($_SESSION['user_id'])) {
    header("Location: ../views/dashboard.php");
    exit;
}

$error_message = null;

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM users WHERE username=? LIMIT 1");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['role'] = $user['role'];

        header("Location: ../views/dashboard.php");
        exit;
    } else {
        $error_message = "Username atau password salah!";
    }
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Admin Login</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        primary: {
                            50: '#eff6ff',
                            100: '#dbeafe',
                            500: '#3b82f6',
                            600: '#2563eb',
                            700: '#1d4ed8',
                            800: '#1e40af',
                            900: '#1e3a8a'
                        }
                    }
                }
            }
        }
    </script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');

        * {
            transition: background-color 0.3s, color 0.3s, border-color 0.3s;
        }

        body {
            font-family: 'Inter', sans-serif;
        }

        .theme-toggle {
            position: relative;
            width: 60px;
            height: 30px;
            border-radius: 15px;
            display: flex;
            align-items: center;
            padding: 3px;
            cursor: pointer;
        }

        .theme-toggle-handle {
            position: absolute;
            width: 24px;
            height: 24px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: transform 0.3s ease;
        }

        .card-shadow {
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1);
        }

        .dark .card-shadow {
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.4);
        }

        .input-focus:focus {
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.3);
        }

        .dark .input-focus:focus {
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.5);
        }
    </style>
</head>

<body class="bg-gray-50 dark:bg-gray-900 min-h-screen flex items-center justify-center py-12 px-4">
    <div class="max-w-md w-full space-y-8 bg-white dark:bg-gray-800 p-10 rounded-xl card-shadow">
        <!-- Header with theme toggle -->
        <div class="flex justify-between items-center">
            <div class="flex items-center">
                <div class="h-10 w-10 bg-white rounded-lg flex items-center justify-center mr-3">
                    <img src="../assetsmku/logomku.png" alt="Logo" class="h-6 w-6 object-contain" />
                </div>
                <h1 class="text-xl font-bold text-gray-900 dark:text-white">Mitra-Ku</h1>
            </div>

            <!-- Theme Toggle -->
            <div class="flex items-center">
                <i class="fas fa-sun text-yellow-500 mr-2 text-sm"></i>
                <div class="theme-toggle bg-gray-200 dark:bg-gray-700" id="themeToggle">
                    <div
                        class="theme-toggle-handle bg-white dark:bg-gray-900 dark:transform dark:translate-x-6 transform translate-x-0">
                        <i class="fas fa-sun text-yellow-500 text-xs dark:hidden"></i>
                        <i class="fas fa-moon text-blue-300 text-xs hidden dark:block"></i>
                    </div>
                </div>
                <i class="fas fa-moon text-blue-300 ml-2 text-sm"></i>
            </div>
        </div>

        <!-- Login Form -->
        <div class="text-center mt-6">
            <h2 class="text-3xl font-bold text-gray-900 dark:text-white">Admin Login</h2>
            <p class="mt-2 text-gray-600 dark:text-gray-300">Enter your credentials to access the dashboard</p>
        </div>

        <!-- Error Alert -->
        <?php if ($error_message): ?>
            <div
                class="bg-red-50 dark:bg-red-900/20 border-l-4 border-red-500 p-4 rounded-md mb-4 flex justify-between items-center">
                <div class="flex items-center">
                    <i class="fas fa-exclamation-circle text-red-500 mr-2"></i>
                    <p class="text-red-700 dark:text-red-300 text-sm"><?= htmlspecialchars($error_message) ?></p>
                </div>
                <button type="button" class="text-red-500 dark:text-red-300" onclick="this.parentElement.style.display='none'">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        <?php endif; ?>

        <form class="mt-8 space-y-6" id="loginForm" method="POST" action="">
            <div class="space-y-4">
                <div>
                    <label for="username" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Username</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-user text-gray-400"></i>
                        </div>
                        <input id="username" name="username" type="text" required autofocus
                            class="py-3 px-4 pl-10 block w-full border border-gray-300 dark:border-gray-600 rounded-lg input-focus focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent bg-white dark:bg-gray-700 text-gray-900 dark:text-white"
                            placeholder="Enter your username" value="<?= isset($_POST['username']) ? htmlspecialchars($_POST['username']) : '' ?>">
                    </div>
                </div>
                <div>
                    <label for="password" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Password</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-key text-gray-400"></i>
                        </div>
                        <input id="password" name="password" type="password" required
                            class="py-3 px-4 pl-10 block w-full border border-gray-300 dark:border-gray-600 rounded-lg input-focus focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent bg-white dark:bg-gray-700 text-gray-900 dark:text-white"
                            placeholder="Enter your password">
                        <div class="absolute inset-y-0 right-0 pr-3 flex items-center">
                            <button type="button" class="text-gray-400 hover:text-gray-500 dark:hover:text-gray-300 focus:outline-none"
                                id="togglePassword">
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>
                    </div>
                </div>
                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <input id="remember-me" name="remember-me" type="checkbox"
                            class="h-4 w-4 text-primary-600 focus:ring-primary-500 border-gray-300 dark:border-gray-600 rounded bg-white dark:bg-gray-700">
                        <label for="remember-me" class="ml-2 block text-sm text-gray-700 dark:text-gray-300">Remember me</label>
                    </div>
                </div>
            </div>

            <div>
                <button type="submit"
                    class="group relative w-full flex justify-center py-3 px-4 border border-transparent rounded-lg text-white bg-primary-600 hover:bg-primary-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500 dark:focus:ring-offset-gray-800 transition-colors duration-200">
                    Sign in
                </button>
            </div>
        </form>

        <!-- Footer -->
        <div class="text-center text-sm text-gray-500 dark:text-gray-400 mt-6">
            <p>&copy; All rights reserved.</p>
        </div>
    </div>

    <script>
        // Theme toggle
        if (localStorage.theme === 'dark' || (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark');
            document.getElementById('themeToggle').querySelector('.theme-toggle-handle').classList.add('translate-x-6');
        } else {
            document.documentElement.classList.remove('dark');
            document.getElementById('themeToggle').querySelector('.theme-toggle-handle').classList.remove('translate-x-6');
        }

        document.getElementById('themeToggle').addEventListener('click', function() {
            if (document.documentElement.classList.contains('dark')) {
                document.documentElement.classList.remove('dark');
                localStorage.theme = 'light';
                this.querySelector('.theme-toggle-handle').classList.remove('translate-x-6');
            } else {
                document.documentElement.classList.add('dark');
                localStorage.theme = 'dark';
                this.querySelector('.theme-toggle-handle').classList.add('translate-x-6');
            }
        });

        // Toggle password visibility
        document.getElementById('togglePassword').addEventListener('click', function() {
            const passwordInput = document.getElementById('password');
            const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordInput.setAttribute('type', type);

            this.querySelector('i').classList.toggle('fa-eye');
            this.querySelector('i').classList.toggle('fa-eye-slash');
        });
    </script>
</body>

</html>