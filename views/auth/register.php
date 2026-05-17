<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Patient Registration</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 h-screen flex items-center justify-center">
    <div class="bg-white p-8 rounded-lg shadow-md w-full max-w-md">
        <h2 class="text-2xl font-bold mb-6 text-center text-blue-600">Patient Registration</h2>
        <?php if(isset($error)) echo "<p class='text-red-500 text-sm mb-4'>$error</p>"; ?>
        <form action="index.php?route=register" method="POST" class="space-y-4">
            <input type="text" name="name" placeholder="Full Name" required class="border p-2 w-full rounded">
            <input type="email" name="email" placeholder="Email Address" required class="border p-2 w-full rounded">
            <input type="password" name="password" placeholder="Password" required class="border p-2 w-full rounded">
            <input type="text" name="phone" placeholder="Phone Number" required class="border p-2 w-full rounded">
            <div class="flex gap-4">
                <input type="date" name="dob" required class="border p-2 w-1/2 rounded" title="Date of Birth">
                <select name="gender" required class="border p-2 w-1/2 rounded">
                    <option value="male">Male</option>
                    <option value="female">Female</option>
                    <option value="other">Other</option>
                </select>
            </div>
            <select name="blood_group" required class="border p-2 w-full rounded">
                <option value="">Select Blood Group</option>
                <option value="A+">A+</option><option value="O+">O+</option><option value="B+">B+</option>
            </select>
            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 w-full rounded">Register</button>
        </form>
        <p class="mt-4 text-center"><a href="index.php?route=login" class="text-blue-500">Already have an account? Login</a></p>
    </div>
</body>
</html>