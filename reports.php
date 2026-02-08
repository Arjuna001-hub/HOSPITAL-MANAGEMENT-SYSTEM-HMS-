<?php include "db.php";

if(isset($_POST['upload'])){
    $pdf = $_FILES['pdf_file']['name'];
    $tmp = $_FILES['pdf_file']['tmp_name'];

    // Move PDF to uploads folder
    move_uploaded_file($tmp,"uploads/reports/".$pdf);

    mysqli_query($conn,
    "INSERT INTO reports (patient_name,report_title,pdf_file,report_date)
     VALUES ('$_POST[pname]','$_POST[title]','$pdf',CURDATE())");
}
?>

<div class="container card">
<h2>Upload Patient Report (PDF)</h2>

<form method="post" enctype="multipart/form-data">
    <input name="pname" placeholder="Patient Name" required>
    <input name="title" placeholder="Report Title" required>
    <input type="file" name="pdf_file" accept="application/pdf" required>
    <button name="upload">Upload PDF</button>
</form>

<h2>Reports List</h2>
<table>
<tr><th>Patient</th><th>Title</th><th>PDF</th><th>Date</th></tr>

<?php
$result=mysqli_query($conn,"SELECT * FROM reports");
while($row=mysqli_fetch_assoc($result)){
    echo "<tr>
        <td>{$row['patient_name']}</td>
        <td>{$row['report_title']}</td>
        <td><a href='uploads/reports/{$row['pdf_file']}' target='_blank'>View PDF</a></td>
        <td>{$row['report_date']}</td>
    </tr>";
}
?>
</table>
</div>
