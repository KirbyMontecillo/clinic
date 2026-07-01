<?php 

include 'db.php';
$conn = mysqli_connect ($hostname, $username, $password, $database);
$result = mysqli_query ($conn, "SELECT * FROM doctor");

$DocID = "";
$DocFName = "";
$DocLName = "";
$DocAddress = "";
$DocSpecial = "";

//add
if (isset($_POST['add'])){
    $DocFName = $_POST['docFName'];
    $DocLName = $_POST['docLName'];
    $DocAddress = $_POST['docAddress'];
    $DocSpecial = $_POST['docSpecial'];

    $query = "INSERT INTO doctor (docFName, docLName, docAddress, docSpecial)
    VALUES ('$DocFName', '$DocLName', '$DocAddress', '$DocSpecial')";

    mysqli_query($conn, $query);
    header("Location: doctor.php");
    exit();
}

//delete
if (isset($_POST['delete'])){
    $DocID = $_POST['docID'];

    $query = "DELETE FROM doctor WHERE docID = $DocID";

    mysqli_query($conn, $query);
    header("Location: doctor.php");
    exit();
}

//edit
if (isset($_POST['edit'])){
    $DocID = $_POST['docID'];
    $DocFName = $_POST['docFName'];
    $DocLName = $_POST['docLName'];
    $DocAddress = $_POST['docAddress'];
    $DocSpecial = $_POST['docSpecial'];

    $query = "UPDATE doctor SET `docFName` =  '$DocFName', `docLName` = '$DocLName', `docAddress` = '$DocAddress', `docSpecial` = '$DocSpecial' 
    WHERE `docID` = $DocID";
    mysqli_query($conn, $query);
    header("Location: doctor.php");
    exit();
}

//search
if (isset($_POST['search'])){
    $DocID = $_POST['docID'];

    $query = "SELECT * FROM doctor WHERE docID = $DocID";
    $search_result = mysqli_query($conn, $query);

    if (mysqli_num_rows($search_result) > 0){
        $row = mysqli_fetch_assoc($search_result);

        $DocID = $row['docID'];
        $DocFName = $row['docFName'];
        $DocLName = $row['docLName'];
        $DocAddress = $row['docAddress'];
        $DocSpecial = $row['docSpecial'];
    } else {
        echo "<script>alert('No doctor record found!');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel = "stylesheet" href = "style.css">
    <title>Doctor Management</title>
</head>
<body>
    <div class = "container">
        <a href = "index.php">Back</a>
        <h1>Doctor Management</h1>
        <form action = "" method = "POST">
            <table>
                <tr>
                   <td><label>Doctor ID: </label></td> 
                   <td><input value = "<?php echo $DocID; ?>"  type = "text" name = "docID"></td> 
                   <td><button type = "submit" name = "search">Search</button></td> 
                   <td><button type = "submit" name = "edit">Edit</button></td> 
                </tr>
                <tr>
                   <td><label>Doctor First Name: </label></td> 
                   <td><input value = "<?php echo $DocFName; ?>"  type = "text" name = "docFName"></td> 
                   <td><button type = "submit" name = "add">Add</button></td> 
                   <td><button type = "submit" name = "delete">Delete</button></td> 
                </tr>
                <tr>
                    <td><label>Doctor Last Name: </label></td>
                    <td><input value = "<?php echo $DocLName; ?>" type = "text" name = "docLName"></td>
                </tr>
                <tr>
                    <td><label>Doctor Address: </label></td>
                    <td><input value = "<?php echo $DocAddress; ?>" type = "text" name = "docAddress"></td>
                </tr>
                <tr>
                    <td><label>Doctor Specialization: </label></td>
                    <td><input value = "<?php echo $DocSpecial?>" type = "text" name = "docSpecial"></td>
                </tr>
            </table>
        </form>
        
        <h1>Doctor Records</h1>
        <table>
            <tr>
                <th>Doctor ID</th>
                <th>Doctor First Name</th>
                <th>Doctor Last Name</th>
                <th>Doctor Address</th>
                <th>Doctor Specialization</th>

                <?php
                while ($row = mysqli_fetch_assoc($result)){
                ?>
                    <tr>
                        <td><?php echo $row['docID']?></td>
                        <td><?php echo $row['docFName']?></td>
                        <td><?php echo $row['docLName']?></td>
                        <td><?php echo $row['docAddress']?></td>
                        <td><?php echo $row['docSpecial']?></td>
                    </tr>
                <?php
                }
                ?>
            </tr>
        </table>
    </div>
</body>
</html>