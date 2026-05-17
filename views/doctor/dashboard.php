<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Doctor Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50">
    <nav class="bg-green-700 p-4 text-white flex justify-between items-center">
        <h1 class="font-bold text-xl">Dr. <?php echo $_SESSION['name']; ?>'s Portal</h1>
        <div class="flex gap-4">
            <a href="index.php?route=doctor_profile" class="bg-white text-green-700 font-bold px-4 py-1 rounded hover:bg-gray-200">My Profile</a>
            <a href="index.php?route=logout" class="bg-red-500 px-4 py-1 rounded hover:bg-red-600">Logout</a>
        </div>
    </nav>

    <div class="container mx-auto p-6 grid grid-cols-3 gap-6">
        <div class="col-span-2 bg-white p-6 rounded shadow-md h-fit">
            <div class="flex justify-between items-center mb-4 border-b pb-2">
                <h2 class="text-2xl font-bold">Appointments</h2>
                <form method="GET" action="index.php" class="flex items-center gap-2">
                    <input type="hidden" name="route" value="doctor_dashboard">
                    <label class="text-sm font-bold text-gray-600">Select Date:</label>
                    <input type="date" name="date" value="<?php echo $viewDate; ?>" onchange="this.form.submit()" class="border p-1 rounded bg-gray-100 cursor-pointer">
                </form>
            </div>
            
            <?php 
                // Determine if the selected date is in the future
                $today = date('Y-m-d');
                $isFuture = ($viewDate > $today);
            ?>

            <?php if($isFuture): ?>
                <div class="bg-yellow-100 text-yellow-800 p-3 rounded mb-4 text-sm font-bold">
                    Notice: You are viewing a future date. Check-in and Complete actions are disabled.
                </div>
            <?php endif; ?>

            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-gray-100">
                        <th class="p-3 border-b">Time</th>
                        <th class="p-3 border-b">Patient</th>
                        <th class="p-3 border-b">Status</th>
                        <th class="p-3 border-b">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($appointments as $appt): ?>
                    <tr>
                        <td class="p-3 border-b font-bold"><?php echo $appt['appointment_time']; ?></td>
                        <td class="p-3 border-b"><?php echo htmlspecialchars($appt['patient_name']); ?></td>
                        <td class="p-3 border-b">
                            <span class="px-2 py-1 bg-yellow-100 text-yellow-800 rounded text-xs uppercase font-bold">
                                <?php echo $appt['status']; ?>
                            </span>
                        </td>
                        <td class="p-3 border-b space-x-2">
                            <?php 
                                // Disable if already completed/cancelled OR if it's a future date
                                $disableCheckin = ($appt['status'] == 'completed' || $appt['status'] == 'cancelled' || $isFuture) ? 'opacity-50 cursor-not-allowed pointer-events-none' : ''; 
                                $disableComplete = ($isFuture) ? 'opacity-50 cursor-not-allowed pointer-events-none' : '';
                            ?>
                            
                            <button onclick="updateStatus(<?php echo $appt['id']; ?>, 'checked_in')" class="text-sm bg-blue-500 hover:bg-blue-600 text-white px-2 py-1 rounded <?php echo $disableCheckin; ?>">Check In</button>
                            
                            <?php if($appt['status'] != 'completed' && $appt['status'] != 'cancelled'): ?>
                                <button onclick="completeAppointment(<?php echo $appt['id']; ?>)" class="text-sm bg-green-500 hover:bg-green-600 text-white px-2 py-1 rounded <?php echo $disableComplete; ?>">Complete</button>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php if(empty($appointments)) echo "<tr><td colspan='4' class='p-4 text-center text-gray-500'>No appointments scheduled for this date.</td></tr>"; ?>
                </tbody>
            </table>
        </div>

        <div class="space-y-6">
            <div class="bg-white p-6 rounded shadow-md border-l-4 border-green-500">
                <h3 class="text-lg font-bold text-gray-700">Total Earnings</h3>
                <p class="text-3xl font-black text-green-600 mt-2">$<?php echo $earnings['total_earnings'] ?? '0.00'; ?></p>
                <p class="text-sm text-gray-500"><?php echo $earnings['completed_count']; ?> Completed Appointments</p>
            </div>

            <div class="bg-white p-6 rounded shadow-md border-l-4 border-red-500">
                <h3 class="text-lg font-bold border-b pb-2 mb-4">Absence / Leave Dates</h3>
                <ul class="mb-4 space-y-2 text-sm text-gray-700 bg-red-50 p-2 rounded">
                    <?php foreach($leaves as $leave): ?>
                        <li class="border-b border-red-200 pb-1 font-semibold">
                            <?php echo $leave['leave_date']; ?> 
                            <span class="text-xs font-normal text-gray-500 block"><?php echo $leave['reason']; ?></span>
                        </li>
                    <?php endforeach; ?>
                    <?php if(empty($leaves)) echo "<li class='text-gray-500'>No upcoming absence marked.</li>"; ?>
                </ul>
                <form action="index.php?route=add_leave_date" method="POST" class="space-y-3 pt-2 border-t">
                    <label class="block text-sm font-bold">Mark New Absence</label>
                    <input type="date" name="leave_date" required class="border w-full p-2 rounded text-sm">
                    <input type="text" name="reason" placeholder="e.g. Sick Leave" class="border w-full p-2 rounded text-sm">
                    <button type="submit" class="w-full bg-red-500 text-white py-2 rounded font-bold hover:bg-red-600">Confirm Absence</button>
                </form>
            </div>
        </div>
    </div>

    <script>
        function updateStatus(id, status, prescription = null) {
            fetch('index.php?route=api_update_status', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ id: id, status: status, prescription: prescription })
            }).then(res => res.json()).then(data => {
                if(data.success) {
                    window.location.reload(); 
                }
            });
        }

        // New function specifically for completing an appointment to capture text
        function completeAppointment(id) {
            // Prompt the doctor for prescription text
            let prescriptionText = prompt("Enter Prescription or Test Notes for the patient:\n(Leave blank if none)");
            
            // If they click Cancel on the prompt, abort the process
            if (prescriptionText === null) {
                return;
            }
            
            // Send the status update with the typed text
            updateStatus(id, 'completed', prescriptionText);
        }
    </script>
</body>
</html>