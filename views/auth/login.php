<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Hospital Login</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 h-screen flex items-center justify-center">
    <div class="bg-white p-8 rounded-lg shadow-md w-96">
        <h2 class="text-2xl font-bold mb-6 text-center text-blue-600">Hospital Portal</h2>
        
        <?php if(isset($error)) echo "<p class='text-red-500 text-sm mb-4'>$error</p>"; ?>
        <?php if(isset($_GET['msg']) && $_GET['msg'] == 'registered') echo "<p class='text-green-600 bg-green-100 p-2 rounded text-sm mb-4 text-center font-bold'>Registration successful! Please login.</p>"; ?>
        
        <form action="index.php?route=login" method="POST">
            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">Email</label>
                <input type="email" name="email" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:ring-2 focus:ring-blue-500" required>
            </div>
            <div class="mb-6">
                <label class="block text-gray-700 text-sm font-bold mb-2">Password</label>
                <input type="password" name="password" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:ring-2 focus:ring-blue-500" required>
            </div>
            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded w-full focus:outline-none">
                Sign In
            </button>
        </form>

        <!-- NEW REGISTRATION BUTTON STARTS HERE -->
        <div class="mt-6 border-t pt-4">
            <p class="text-center text-sm text-gray-600 mb-2">Don't have an account?</p>
            <a href="index.php?route=register" class="block text-center bg-gray-200 hover:bg-gray-300 text-gray-800 font-bold py-2 px-4 rounded w-full transition duration-150">
                Register as Patient
            </a>
        </div>
        <!-- NEW REGISTRATION BUTTON ENDS HERE -->

    </div>
</body>
</html>