<?php 

include 'db.php';

$conn = mysqli_connect($hostname, $username, $password, $database);

mysqli_report (MYSQLI_REPORT_OFF);

$result = mysqli_query($conn, "SELECT * FROM consultation");

$ConsultID = "";
$PatID = "";
$DocID = "";
$ConsultDate = "";
$ConsultDiag= "";
$ConsultPresc = "";

//add
if (isset($_POST['add'])){
    $PatID = $_POST['patID'];
    $DocID = $_POST['docID'];
    $ConsultDate = $_POST['consultDate'];
    $ConsultDiag= $_POST['diagnosis'];
    $ConsultPresc = $_POST['prescription'];

    $query = "INSERT INTO consultation (patID, docID, consultDate, diagnosis, prescription)
    VALUES ($PatID, $DocID, '$ConsultDate', '$ConsultDiag', '$ConsultPresc')";

    $add_result = mysqli_query ($conn, $query);

    if ($add_result){
        header("Location: consult_trans.php");
        exit();
    } else {
        echo "<script>alert('Can not add record! Patient and Doctor do not exists');</script>";
    }
}

//delete
if (isset($_POST['delete'])){
    $ConsultID = $_POST['consultID'];

    $query = "DELETE FROM consultation WHERE consultID = $ConsultID";

    mysqli_query ($conn, $query);
    header("Location: consult_trans.php");
    exit();
}

//edit
if (isset($_POST['edit'])){
    $ConsultID = $_POST['consultID'];
    $PatID = $_POST['patID'];
    $DocID = $_POST['docID'];
    $ConsultDate = $_POST['consultDate'];
    $ConsultDiag = $_POST['diagnosis'];
    $ConsultPresc = $_POST['prescription'];

    $query = "UPDATE consultation SET `consultDate` = '$ConsultDate', `diagnosis` = '$ConsultDiag', `prescription` = '$ConsultPresc' 
    WHERE consultID = $ConsultID";

    mysqli_query($conn, $query);
    header("Location: consult_trans.php");
    exit();
}

//search
if (isset($_POST['search'])){
    $ConsultID = $_POST['consultID'];
    $query = "SELECT * FROM consultation WHERE consultID = $ConsultID";
    $search_result = mysqli_query($conn, $query);
    
    if (mysqli_num_rows($search_result) > 0 ){
        $rows = mysqli_fetch_assoc($search_result);

        $PatID = $rows['patID'];
        $DocID = $rows['docID'];
        $ConsultDate = $rows['consultDate'];
        $ConsultDiag = $rows['diagnosis'];
        $ConsultPresc = $rows['prescription'];
    } else {
        echo "<script>alert('No Consultation record found!');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel = "stylesheet" href = "style.css">
    <title>Consultation Transaction Management</title>
</head>
<body>
    <div class = "container">
        <a type = "onclick "href = "index.php">Back</a>
        <h1>Consultation Transaction Management</h1>
        <form action = "" method = "POST">
            <table>
                <tr>
                    <td><label>Consultation ID: </label></td>
                    <td><input value = "<?php echo $ConsultID; ?>" type = "text" name = "consultID"></td>
                    <td><button type = "submit" name = "search">Search</button></td>
                    <td><button type = "submit" name = "edit">Edit</button></td>
                </tr>
                <tr>
                    <td><label>Patient ID: </label></td>
                    <td><input value = "<?php echo $PatID; ?>" type = "text" name = "patID"></td>
                    <td><button type = "submit" name = "add">Add</button></td>
                    <td><button type = "submit" name = "delete">Delete</button></td>
                </tr>
                <tr>
                    <td><label>Doctor ID: </label></td>
                    <td><input value = "<?php echo $DocID; ?>" type = "text" name = "docID"></td>
                </tr>
                <tr>
                    <td><label>Consultation Date: </label></td>
                    <td><input value = "<?php echo $ConsultDate; ?>" type = "datetime-local" name ="consultDate"></td>
                </tr>
                <tr>
                    <td><label>Consultation Diagnosis: </label></td>
                    <td><input value = "<?php echo $ConsultDiag; ?>" type = "text" name ="diagnosis"><td>
                </tr>
                <tr>
                    <td><label>Consultation Prescription: </label></td>
                    <td><input value = "<?php echo $ConsultPresc; ?>" type = "text" name = "prescription"><td>
                </tr>
            </table>
        </form>

        <h1>Consultation Record</h1>
        <table>
            <tr>
                <th>Consultaion ID</th>
                <th>Patient ID</th>
                <th>Doctor ID</th>
                <th>Consultaion Date</th>
                <th>Consultaion Diagnosis</th>
                <th>Consultaion Prescription</th>

                <?php 
                while($row = mysqli_fetch_assoc($result)){
                ?>
                    <tr>
                        <td><?php echo $row['consultID']?></td>
                        <td><?php echo $row['patID']?></td>
                        <td><?php echo $row['docID']?></td>
                        <td><?php echo $row['consultDate']?></td>
                        <td><?php echo $row['diagnosis']?></td>
                        <td><?php echo $row['prescription']?></td>
                    </tr>
                <?php
                }
                ?>
            </tr>
        </table>
    </div>
    
</body>
</html>