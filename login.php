<?php
session_start();
require_once 'includes/db.php';

$error = "";
$success = "";

// Check for reset success message
if (isset($_GET['reset']) && $_GET['reset'] == 'success') {
    $success = "System Reset Successful! Log in with your new credentials.";
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    try {
        $stmt = $pdo->prepare("SELECT * FROM Staff WHERE Email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user) {
            // 1. Try verifying as a secure hash (from reset.php)
            $isHashMatch = password_verify($password, $user['Password']);
            
            // 2. Try verifying as plain text (from your SQL import)
            $isPlainTextMatch = ($password === $user['Password']);

            if ($isHashMatch || $isPlainTextMatch) {
                $_SESSION['user_id'] = $user['Doctor_ID'];
                $_SESSION['user_name'] = $user['Fname'] . " " . $user['Lname'];
                $_SESSION['user_role'] = $user['Role'];
                
                header("Location: index.php");
                exit();
            } else {
                $error = "Invalid Email or Password!";
            }
        } else {
            $error = "Invalid Email or Password!";
        }
    } catch (PDOException $e) {
        $error = "Database error: " . $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HMS Professional | Innovative University Portal</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #f3f4f6; }
        .login-card { border-top: 5px solid #4f46e5; }
    </style>
</head>
<body class="min-h-screen bg-slate-50 flex flex-col justify-center py-12 sm:px-6 lg:px-8">
    <div class="sm:mx-auto sm:w-full sm:max-w-md">
        <div class="flex justify-center">
            <img src="assets/img/innovation-university-Logo-448x142.png" alt="Innovation University Logo" class="h-20 mb-4">
        </div>
        <p class="mt-2 text-center text-sm text-indigo-600 font-semibold uppercase tracking-wider">
            Hospital Management System
        </p>
    </div>

    <div class="mt-8 sm:mx-auto sm:w-full sm:max-w-md">
        <div class="bg-white py-8 px-4 shadow-xl sm:rounded-2xl sm:px-10 login-card">
            
            <p class="text-gray-500 text-center text-sm mb-6">Please sign in with your staff credentials to access the clinical portal.</p>

            <?php if ($error): ?>
                <div class="bg-red-50 border-l-4 border-red-500 p-4 mb-6 rounded-md">
                    <div class="flex">
                        <i class="fas fa-exclamation-circle text-red-500 mt-1 mr-3"></i>
                        <p class="text-sm text-red-700"><?php echo $error; ?></p>
                    </div>
                </div>
            <?php endif; ?>

            <?php if ($success): ?>
                <div class="bg-green-50 border-l-4 border-green-500 p-4 mb-6 rounded-md">
                    <div class="flex">
                        <i class="fas fa-check-circle text-green-500 mt-1 mr-3"></i>
                        <p class="text-sm text-green-700"><?php echo $success; ?></p>
                    </div>
                </div>
            <?php endif; ?>

            <form action="login.php" method="POST" class="space-y-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700">Email Address</label>
                    <div class="mt-1 relative rounded-md shadow-sm">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-envelope text-gray-400"></i>
                        </div>
                        <input type="email" name="email" required 
                               class="block w-full pl-10 border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm p-3 bg-gray-50 border"
                               placeholder="youssef.ahmed.24030126@iu.edu.eg">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Password</label>
                    <div class="mt-1 relative rounded-md shadow-sm">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-lock text-gray-400"></i>
                        </div>
                        <input type="password" name="password" required 
                               class="block w-full pl-10 border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm p-3 bg-gray-50 border"
                               placeholder="••••••••">
                    </div>
                </div>

                <div>
                    <button type="submit" 
                            class="w-full flex justify-center py-3 px-4 border border-transparent rounded-lg shadow-sm text-sm font-bold text-white bg-indigo-900 hover:bg-indigo-800 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition-all">
                        Access Command Center <i class="fas fa-arrow-right ml-2 mt-1"></i>
                    </button>
                </div>
            </form>

            <div class="mt-8 pt-6 border-t border-gray-100 text-center">
                <p class="text-xs text-gray-400 uppercase tracking-widest">
                    Innovation University | FCIT | Spring 2026
                </p>
            </div>
        </div>
    </div>
</body>
</html>