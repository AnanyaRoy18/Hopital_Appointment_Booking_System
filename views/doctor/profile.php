<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Doctor Profile</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50">
    <nav class="bg-green-700 p-4 text-white flex justify-between items-center">
        <h1 class="font-bold text-xl">Manage Profile</h1>
        <a href="index.php?route=doctor_dashboard" class="bg-white text-green-700 font-bold px-4 py-1 rounded hover:bg-gray-200">Back to Dashboard</a>
    </nav>

    <div class="container mx-auto p-6 max-w-xl">
        <div class="bg-white p-8 rounded shadow-md">
            <h3 class="text-xl font-bold border-b pb-2 mb-4">Professional Details</h3>
            <form action="index.php?route=update_doctor_profile" method="POST" class="space-y-4">
                <label class="block text-sm font-bold text-gray-700">Consultation Fee ($)</label>
                <input type="number" name="fee" value="<?php echo $profile['consultation_fee']; ?>" class="border w-full p-2 rounded">
                
                <label class="block text-sm font-bold text-gray-700">Years of Experience</label>
                <input type="number" name="experience" value="<?php echo $profile['experience_years']; ?>" class="border w-full p-2 rounded">
                
                <label class="block text-sm font-bold text-gray-700">License Number</label>
                <input type="text" name="license" value="<?php echo $profile['license_number']; ?>" class="border w-full p-2 rounded">
                
                <button type="submit" class="w-full bg-blue-600 text-white py-2 rounded font-bold hover:bg-blue-700 mt-4">Save Profile Changes</button>
            </form>
        </div>
    </div>
</body>
</html>