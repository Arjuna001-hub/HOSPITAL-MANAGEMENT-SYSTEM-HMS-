<?php
include "db.php";

// Handle form submission
if(isset($_POST['add'])){
    $img = $_FILES['image']['name'];
    $tmp = $_FILES['image']['tmp_name'];

    // Move uploaded file to uploads/doctors folder
    move_uploaded_file($tmp, "uploads/doctor/".$img);

    // Insert doctor info into database
    mysqli_query($conn,
    "INSERT INTO doctors (name,specialization,contact,image)
     VALUES ('$_POST[name]','$_POST[special]','$_POST[contact]','$img')");
}
?>

<!-- Doctor Form -->
<form method="post" enctype="multipart/form-data">
    <input name="name" placeholder="Doctor Name" required>
    <input name="special" placeholder="Specialization" required>
    <input name="contact" placeholder="Contact" required>
    <input type="file" name="image" required>
    <button name="add">Add Doctor</button>
</form>

<!-- Doctor Table -->
<table border="1" cellpadding="10">
<tr>
    <th>Photo</th>
    <th>Name</th>
    <th>Specialization</th>
    <th>Contact</th>
</tr>

<?php
// Fetch doctors from database
$r = mysqli_query($conn,"SELECT * FROM doctors");
while($row = mysqli_fetch_assoc($r)){
    echo "<tr>
        <td><img src='uploads/doctor/{$row['image']}' width='70' alt='Doctor Photo'></td>
        <td>{$row['name']}</td>
        <td>{$row['specialization']}</td>
        <td>{$row['contact']}</td>
    </tr>";
}
?>
</table>
