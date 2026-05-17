<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Patient Profile</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50">
    <nav class="bg-blue-600 p-4 text-white flex justify-between">
        <h1 class="font-bold text-xl">My Profile</h1>
        <div class="flex gap-4">
            <a href="index.php?route=patient_dashboard" class="bg-white text-blue-600 font-bold px-4 py-1 rounded hover:bg-gray-200">Back to Dashboard</a>
        </div>
    </nav>

    <div class="container mx-auto p-6 max-w-2xl">
        <div class="bg-white p-8 rounded shadow-md">
            <?php if(isset($_GET['msg']) && $_GET['msg'] == 'updated') echo "<p class='bg-green-100 text-green-700 p-3 rounded mb-4'>Profile updated successfully!</p>"; ?>
            
            <form action="index.php?route=update_patient_profile" method="POST" class="space-y-4">
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-bold text-gray-700">Full Name</label>
                        <input type="text" name="name" value="<?php echo htmlspecialchars($profile['name']); ?>" class="border p-2 w-full rounded" required>
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-gray-700">Phone Number</label>
                        <input type="text" name="phone" value="<?php echo htmlspecialchars($profile['phone']); ?>" class="border p-2 w-full rounded" required>
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-bold text-gray-700">Address</label>
                    <textarea name="address" class="border p-2 w-full rounded"><?php echo htmlspecialchars($profile['address'] ?? ''); ?></textarea>
                </div>

                <div class="grid grid-cols-2 gap-4 border-t pt-4">
                    <h3 class="col-span-2 font-bold text-gray-600">Emergency Contact</h3>
                    <div>
                        <label class="block text-sm font-bold text-gray-700">Contact Name</label>
                        <input type="text" name="emergency_name" value="<?php echo htmlspecialchars($profile['emergency_contact_name'] ?? ''); ?>" class="border p-2 w-full rounded">
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-gray-700">Contact Phone</label>
                        <input type="text" name="emergency_phone" value="<?php echo htmlspecialchars($profile['emergency_contact_phone'] ?? ''); ?>" class="border p-2 w-full rounded">
                    </div>
                </div>

                <div class="bg-gray-100 p-4 rounded text-sm text-gray-500 mt-4">
                    <p><strong>Email:</strong> <?php echo $profile['email']; ?> (Read-only)</p>
                    <p><strong>DOB:</strong> <?php echo $profile['date_of_birth']; ?> | <strong>Blood Group:</strong> <?php echo $profile['blood_group']; ?></p>
                </div>

                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded w-full mt-4">Save Changes</button>
            </form>
        </div>
    </div>
</body>
</html>