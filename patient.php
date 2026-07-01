<?php 

include 'db.php';

$conn = mysqli_connect ($hostname, $username, $password, $database);
$result = mysqli_query ($conn, "SELECT * FROM patient");

$PatID = "";
$PatFName = "";
$PatLName = "";
$PatBDate = "";
$PatTelNo = "";

//add
if (isset($_POST['add'])){
    $PatFName = $_POST['patFName'];
    $PatLName = $_POST['patLName'];
    $PatBDate = $_POST['patBDate'];
    $PatTelNo = $_POST['patTelNo'];

    $query = "INSERT INTO patient (patID, patFName, patLName, patBDate, patTelNo)
    VALUES ('$PatID', '$PatFName', '$PatLName', '$PatBDate', '$PatTelNo')";

    mysqli_query($conn, $query);
    header("Location: patient.php");
    exit();
}

//delete
if (isset($_POST['delete'])){
    $PatID = $_POST['patID'];

    $query = "DELETE FROM patient WHERE patID = $PatID";

    mysqli_query ($conn, $query);
    header("Location: patient.php");
    exit();
}

//edit
if (isset($_POST['edit'])){
    $PatID = $_POST['patID'];
    $PatFName = $_POST['patFName'];
    $PatLName = $_POST['patLName'];
    $PatBDate = $_POST['patBDate'];
    $PatTelNo = $_POST['patTelNo'];

    $query = "UPDATE patient SET `patFName` = '$PatFName', `patLName` = '$PatLName', `patBDate` = '$PatBDate', `patTelNo` = '$PatTelNo' 
    WHERE `patID` = $PatID";

    mysqli_query ($conn, $query);
    header("Location: patient.php");
    exit();
}

//search
if (isset($_POST['search'])){
    $PatID = $_POST['patID'];
    $query = "SELECT * FROM patient WHERE patID = $PatID";
    $search_result = mysqli_query($conn, $query);

    if(mysqli_num_rows($search_result) > 0){
        $rows = mysqli_fetch_assoc($search_result);

        $PatID = $rows['patID'];
        $PatFName = $rows['patFName'];
        $PatLName = $rows['patLName'];
        $PatBDate = $rows['patBDate'];
        $PatTelNo = $rows['patTelNo'];
    } else {
        echo "<script>alert(No patient record found!);</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel = "stylesheet" href = "style.css">
    <title>Patient Management</title>
</head>
<body>
    <div class = "container">
        <a href = "index.php">Back</a>
        <h1>Patient Management</h1>
        <form action = "" method = "POST">
            <table>
                <tr>
                    <td><label>Patient ID: </label></td>
                    <td><input value = "<?php echo $PatID; ?>" type = "text" name = "patID"></td>
                    <td><button type = "submit" name = "search">Search</button></td>
                    <td><button type = "submit" name = "edit">Edit</button></td>
                </tr>
                <tr>
                    <td><label>Patient First Name: </label></td>
                    <td><input value = "<?php echo $PatFName; ?>" type = "text" name = "patFName"></td>
                    <td><button type = "submit" name = "add">Add</button></td>
                    <td><button type = "submit" name = "delete">Delete</button></td>
                </tr>
                <tr>
                    <td><label>Patient Last Name: </label></td>
                    <td><input value = "<?php echo $PatLName; ?>" type = "text" name = "patLName"></td>
                </tr>
                <tr>
                    <td><label>Patient Birth Date: </label></td>
                    <td><input value = "<?php echo $PatBDate; ?>" type = "date" name = "patBDate"></td>
                </tr>
                <tr>
                    <td><label>Patient Telephone Number: </label></td>
                    <td><input value = "<?php echo $PatTelNo; ?>" type = "text" name = "patTelNo"></td>
                </tr>
            </table>
        </form>

        <h1>Patient Record</h1>
        <table>
            <tr>
                <th>Patient ID</th>
                <th>Patient First Name</th>
                <th>Patient Last Name</th>
                <th>Patient Birth Date</th>
                <th>Patient Telephone Number</th>

                <?php
                while($row = mysqli_fetch_assoc($result)){
                ?>
                    <tr>
                        <td><?php echo $row['patID']?></td>
                        <td><?php echo $row['patFName']?></td>
                        <td><?php echo $row['patLName']?></td>
                        <td><?php echo $row['patBDate']?></td>
                        <td><?php echo $row['patTelNo']?></td>
                    </tr>
                <?php
                }
                ?>
            </tr>
        </table>
    </div>
</body>
</html>