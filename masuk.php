<?php
session_start();
// Cek apakah user sudah login
if (isset($_SESSION['logged_in']) && $_SESSION['logged_in']) {  
    header('Location: index.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    $captcha  = $_POST['captcha'] ?? '';

    if (empty($captcha) || strtolower($captcha) !== strtolower($_SESSION['captcha'])) {
        $error = "Captcha salah!";
    } elseif ($username === 'admin' && $password === 'admin123') {
        $_SESSION['logged_in'] = true;
        $_SESSION['username'] = $username;
        header('Location: index.php');
        exit;
    } else {
        $error = "Username atau password salah!";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login</title>
<script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex items-center justify-center h-screen">
<div class="bg-white p-8 rounded-2xl shadow-lg w-full max-w-sm">
    <h2 class="text-2xl font-bold text-center mb-6">Masuk</h2>
    <?php if($error): ?>
        <div class="bg-red-100 text-red-700 p-2 mb-4 rounded"><?= $error ?></div>
    <?php endif; ?>

    <form method="POST" class="space-y-4">
        <div>
            <label class="block text-gray-700 font-medium mb-1">Username</label>
            <input type="text" name="username" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-400" required>
        </div>

        <div class="relative">
            <label class="block text-gray-700 font-medium mb-1">Password</label>
            <input type="password" id="password" name="password" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-400" required>
            <button type="button" id="togglePassword" class="absolute right-3 top-9 text-gray-500">Lihat</button>
        </div>

        <div>
            <label class="block text-gray-700 font-medium mb-1">Captcha</label>
            <div class="flex items-center space-x-2 mb-2">
                <img src="captcha.php" alt="Captcha" id="captchaImage" class="border rounded-lg">
                <button type="button" id="refreshCaptcha" class="text-blue-500 text-sm">Refresh</button>
            </div>
            <input type="text" name="captcha" placeholder="Masukkan kode captcha" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-400" required>
        </div>

        <button type="submit" class="w-full bg-blue-500 text-white py-2 rounded-lg hover:bg-blue-600 transition">Login</button>
    </form>
</div>

<script>
// Toggle password
const passwordInput = document.getElementById('password');
document.getElementById('togglePassword').addEventListener('click', () => {
    if(passwordInput.type === 'password'){
        passwordInput.type = 'text';
        passwordInput.nextElementSibling.textContent = 'Sembunyikan';
    } else {
        passwordInput.type = 'password';
        passwordInput.nextElementSibling.textContent = 'Lihat';
    }
});

// Refresh captcha
document.getElementById('refreshCaptcha').addEventListener('click', function(){
    document.getElementById('captchaImage').src = 'captcha.php?' + Date.now();
});
</script>
</body>
</html>
