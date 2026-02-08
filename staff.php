<?php include "db.php";

if(isset($_POST['add'])){
    $img = $_FILES['image']['name'];
    $tmp = $_FILES['image']['tmp_name'];

    move_uploaded_file($tmp,"uploads/staff/".$img);

    mysqli_query($conn,
    "INSERT INTO staff (name,role,contact,image)
     VALUES ('$_POST[name]','$_POST[role]','$_POST[contact]','$img')");
}
?>

<form method="post" enctype="multipart/form-data">
    <input name="name" placeholder="Staff Name" required>
    <input name="role" placeholder="Role (Nurse, Receptionist)" required>
    <input name="contact" placeholder="Contact" required>
    <input type="file" name="image" required>
    <button name="add">Add Staff</button>
</form>

<table>
<tr><th>Photo</th><th>Name</th><th>Role</th><th>Contact</th></tr>

<?php
$r = mysqli_query($conn,"SELECT * FROM staff");
while($row=mysqli_fetch_assoc($r)){
echo "<tr>
<td><img src='uploads/staff/{$row['image']}' width='70'></td>
<td>{$row['name']}</td>
<td>{$row['role']}</td>
<td>{$row['contact']}</td>
</tr>";
}
?>
</table>
