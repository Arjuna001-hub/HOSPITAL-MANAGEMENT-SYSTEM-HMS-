<?php include "db.php";

if(isset($_POST['add'])){
    mysqli_query($conn,
    "INSERT INTO appointments (patient_name, doctor_name, appointment_date, appointment_time, remarks)
     VALUES ('$_POST[pname]','$_POST[dname]','$_POST[date]','$_POST[time]','$_POST[remarks]')");
}
?>

<div class="container card">
<h2>Schedule Appointment</h2>

<form method="post">
    <input name="pname" placeholder="Patient Name" required>
    <input name="dname" placeholder="Doctor Name" required>
    <input type="date" name="date" required>
    <input type="time" name="time" required>
    <input name="remarks" placeholder="Remarks">
    <button name="add">Add Appointment</button>
</form>

<h2>Appointments List</h2>
<table>
<tr><th>Patient</th><th>Doctor</th><th>Date</th><th>Time</th><th>Remarks</th></tr>

<?php
$result=mysqli_query($conn,"SELECT * FROM appointments ORDER BY appointment_date, appointment_time");
while($row=mysqli_fetch_assoc($result)){
    echo "<tr>
        <td>{$row['patient_name']}</td>
        <td>{$row['doctor_name']}</td>
        <td>{$row['appointment_date']}</td>
        <td>{$row['appointment_time']}</td>
        <td>{$row['remarks']}</td>
    </tr>";
}
?>
</table>
</div>
