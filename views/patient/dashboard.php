<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Patient Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50">
    <nav class="bg-blue-600 p-4 text-white flex justify-between">
        <h1 class="font-bold text-xl">Welcome, <?php echo $_SESSION['name']; ?></h1>
        <div class="flex gap-4">
            <a href="index.php?route=patient_profile" class="bg-white text-blue-600 font-bold px-4 py-1 rounded hover:bg-gray-200">My Profile</a>
            <a href="index.php?route=logout" class="bg-red-500 px-4 py-1 rounded hover:bg-red-600">Logout</a>
        </div>
    </nav>

    <div class="container mx-auto p-6 flex gap-6">
        <div class="w-1/3 bg-white p-6 rounded shadow-md h-fit">
            <h2 class="text-xl font-bold mb-4 border-b pb-2">Book Appointment</h2>
            <form id="bookingForm">
                <label class="block mb-2 text-sm font-bold text-gray-700">Select Doctor</label>
                <select id="doctorId" class="border p-2 w-full mb-4 rounded" onchange="fetchSlots()">
                    <option value="">-- Choose a Doctor --</option>
                    <?php foreach($doctors as $doc): ?>
                        <!-- Added Fee to the Dropdown -->
                        <option value="<?php echo $doc['id']; ?>">Dr. <?php echo $doc['name']; ?> ($<?php echo $doc['consultation_fee']; ?>)</option>
                    <?php endforeach; ?>
                </select>
                
                <label class="block mb-2 text-sm font-bold text-gray-700">Select Date</label>
                <!-- Added 'min' via JS at the bottom to block past dates -->
                <input type="date" id="apptDate" class="border p-2 w-full mb-4 rounded" onchange="fetchSlots()">

                <label class="block mb-2 text-sm font-bold text-gray-700">Available Slots</label>
                <select id="slotSelect" class="border p-2 w-full mb-4 rounded bg-gray-100" disabled>
                    <option>Select doctor and date first...</option>
                </select>

                <button type="button" onclick="submitBooking()" class="bg-green-600 text-white w-full py-2 rounded font-bold hover:bg-green-700">Confirm Booking</button>
            </form>
        </div>

        <div class="w-2/3 bg-white p-6 rounded shadow-md">
            <h2 class="text-xl font-bold mb-4 border-b pb-2">Your Appointments</h2>
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-gray-100">
                        <th class="p-3 border-b">Doctor</th>
                        <th class="p-3 border-b">Fee</th>
                        <th class="p-3 border-b">Date & Time</th>
                        <th class="p-3 border-b">Status</th>
                        <th class="p-3 border-b">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($appointments as $appt): ?>
                    <tr>
                        <td class="p-3 border-b"><?php echo $appt['doctor_name']; ?></td>
                        <!-- Displaying Fee -->
                        <td class="p-3 border-b font-bold text-green-600">$<?php echo $appt['consultation_fee']; ?></td>
                        <td class="p-3 border-b text-sm"><?php echo $appt['appointment_date'] . '<br>' . $appt['appointment_time']; ?></td>
                        <td class="p-3 border-b">
                            <span class="px-2 py-1 bg-gray-200 rounded text-sm"><?php echo ucfirst($appt['status']); ?></span>
                        </td>
                        <td class="p-3 border-b">
                            <?php if($appt['status'] == 'pending' || $appt['status'] == 'confirmed'): ?>
                                <button onclick="cancelAppt(<?php echo $appt['id']; ?>)" class="text-red-500 text-sm hover:underline font-bold">Cancel</button>
                            <?php elseif($appt['status'] == 'completed'): ?>
                                <!-- View Prescription Button -->
                                <button onclick="viewPrescription(`<?php echo htmlspecialchars($appt['prescription']); ?>`)" class="bg-blue-100 text-blue-700 px-2 py-1 rounded text-sm font-bold hover:bg-blue-200">View Notes</button>
                            <?php elseif($appt['status'] == 'cancelled'): ?>
                                <span class="text-red-600 font-bold text-sm">Cancelled</span>
                            <?php else: ?>
                                <span class="text-gray-400 text-sm">N/A</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <script>
        // BLOCK PAST DATES: Set minimum date to today
        document.getElementById('apptDate').min = new Date().toISOString().split("T")[0];

        function fetchSlots() {
            const date = document.getElementById('apptDate').value;
            const docId = document.getElementById('doctorId').value;
            const slotSelect = document.getElementById('slotSelect');
            if(!date || !docId) return;
            slotSelect.innerHTML = '<option>Loading...</option>';
            fetch(`index.php?route=api_get_slots&date=${date}&doctor_id=${docId}`)
                .then(res => res.json())
                .then(data => {
                    slotSelect.innerHTML = '';
                    slotSelect.disabled = false;
                    slotSelect.classList.remove('bg-gray-100');
                    data.slots.forEach(slot => { slotSelect.innerHTML += `<option value="${slot}">${slot}</option>`; });
                });
        }

        function submitBooking() {
            const docId = document.getElementById('doctorId').value;
            const date = document.getElementById('apptDate').value;
            const time = document.getElementById('slotSelect').value;
            if(!docId || !date || !time) return alert("Please fill all fields!");
            fetch('index.php?route=api_book_appointment', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ doctor_id: docId, date: date, time: time })
            }).then(res => res.json()).then(data => {
                if(data.success) {
                    alert("Appointment Booked!");
                    window.location.reload();
                } else { alert(data.error); }
            });
        }

        function cancelAppt(id) {
            if(!confirm("Are you sure you want to cancel?")) return;
            fetch('index.php?route=api_cancel_appointment', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ id: id })
            }).then(res => res.json()).then(data => { if(data.success) window.location.reload(); });
        }

        // Pop-up to view prescription
        function viewPrescription(text) {
            if(!text || text.trim() === '') {
                alert("No prescription or notes were provided by the doctor.");
            } else {
                alert("Doctor's Notes / Prescription:\n\n" + text);
            }
        }
    </script>
</body>
</html>