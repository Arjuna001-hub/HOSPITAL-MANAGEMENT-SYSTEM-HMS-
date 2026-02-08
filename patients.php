<?php
include "db.php";

if (isset($_POST['add'])) {
    mysqli_query($conn,
    "INSERT INTO patients (name, age, gender, contact)
     VALUES ('$_POST[name]', '$_POST[age]', '$_POST[gender]', '$_POST[contact]')");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Patients</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h2>Add Patient</h2>
<form method="post">
    <input name="name" placeholder="Name" required>
    <input name="age" placeholder="Age" required>
    <input name="gender" placeholder="Gender" required>
    <input name="contact" placeholder="Contact" required>
    <button name="add">Add</button>
</form>

<h2>Patient List</h2>
<table>
<tr><th>Name</th><th>Age</th><th>Gender</th><th>Contact</th></tr>

<?php
$result = mysqli_query($conn,"SELECT * FROM patients");
while ($row = mysqli_fetch_assoc($result)) {
    echo "<tr>
            <td>{$row['name']}</td>
            <td>{$row['age']}</td>
            <td>{$row['gender']}</td>
            <td>{$row['contact']}</td>
          </tr>";
}
?>
</table>

</body>
</html>
