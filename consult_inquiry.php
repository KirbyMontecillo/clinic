<?php
include 'db.php';
$conn = mysqli_connect($hostname, $username, $password, $database);
mysqli_report(MYSQLI_REPORT_OFF);

$message = "";
$message_type = "";

// query 1 - doctors by specialization
$search_special_result = null;
$DocSpecial = "";
$count1 = 0;

if (isset($_POST['search_special'])){
    $DocSpecial = $_POST['docSpecial'];
    $search_special_result = mysqli_query($conn, "SELECT * FROM doctor WHERE docSpecial = '$DocSpecial'");
    $count1 = mysqli_num_rows($search_special_result);
    if($count1 == 0){
        // echo "<script>alert('No doctor found with that specialization!');</script>";
        $message = "No doctor found!";
        $message_type = "error";
    } else {
        $message = "Found $count1 doctor";
        $message_type = "success";
    }
}

// query 2 - patients by age range
$search_age_result = null;
$AgeFrom = "";
$AgeTo = "";
$count2 = 0;

if (isset($_POST['search_age'])){
    $AgeFrom = $_POST['ageFrom'];
    $AgeTo = $_POST['ageTo'];
    $search_age_result = mysqli_query($conn, "SELECT * FROM patient WHERE TIMESTAMPDIFF(YEAR, patBDate, CURDATE()) BETWEEN $AgeFrom AND $AgeTo");
    $count2 = mysqli_num_rows($search_age_result);
    if($count2 == 0){
        echo "<script>alert('No patients found in that age range!');</script>";
    }
}

// query 3 - consultations by patient id
$search_pat_result = null;
$SearchPatID = "";
$count3 = 0;

if (isset($_POST['search_pat'])){
    $SearchPatID = $_POST['searchPatID'];
    $search_pat_result = mysqli_query($conn, "SELECT * FROM consultation WHERE patID = $SearchPatID");
    $count3 = mysqli_num_rows($search_pat_result);
    if($count3 == 0){
        echo "<script>alert('No consultations found for that Patient ID!');</script>";
    }
}

// query 4 - consultations by doctor id
$search_doc_result = null;
$SearchDocID = "";
$count4 = 0;

if (isset($_POST['search_doc'])){
    $SearchDocID = $_POST['searchDocID'];
    $search_doc_result = mysqli_query($conn, "SELECT * FROM consultation WHERE docID = $SearchDocID");
    $count4 = mysqli_num_rows($search_doc_result);
    if($count4 == 0){
        echo "<script>alert('No consultations found for that Doctor ID!');</script>";
    }
}

// query 5 - consultations by date range
$search_date_result = null;
$DateFrom = "";
$DateTo = "";
$count5 = 0;

if (isset($_POST['search_date'])){
    $DateFrom = $_POST['dateFrom'];
    $DateTo = $_POST['dateTo'];
    $search_date_result = mysqli_query($conn, "SELECT * FROM consultation WHERE consultDate BETWEEN '$DateFrom' AND '$DateTo'");
    $count5 = mysqli_num_rows($search_date_result);
    if($count5 == 0){
        echo "<script>alert('No consultations found in that date range!');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Consultation Inquiry</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<h1>Consultation Inquiry</h1>

<?php if ($message != ""): ?>
    <div class = "message">
        <?php echo $message; ?>
    </div>
<?php endif; ?>

<a href="index.php"><button type="button">Back</button></a>

<!-- QUERY 1 -->
<h2>1. Doctors by specialization</h2>
<form action="" method="POST">
    <table>
        <tr>
            <td><label>Specialization:</label></td>
            <td><input type="text" name="docSpecial" value="<?php echo $DocSpecial; ?>" placeholder="e.g. Cardiology"></td>
            <td><button type="submit" name="search_special">Search</button></td>
        </tr>
    </table>
</form>
<?php if ($search_special_result && $count1 > 0): ?>
    <p><strong>COUNT: <?php echo $count1; ?></strong> doctor(s) found</p>
    <table>
        <tr>
            <th>Doctor ID</th>
            <th>First Name</th>
            <th>Last Name</th>
            <th>Address</th>
            <th>Specialization</th>
        </tr>
        <?php while($row = mysqli_fetch_assoc($search_special_result)): ?>
        <tr>
            <td><?php echo $row['docID']; ?></td>
            <td><?php echo $row['docFName']; ?></td>
            <td><?php echo $row['docLName']; ?></td>
            <td><?php echo $row['docAddress']; ?></td>
            <td><?php echo $row['docSpecial']; ?></td>
        </tr>
        <?php endwhile; ?>
    </table>
<?php endif; ?>

<!-- QUERY 2 -->
<h2>2. Patients by age range</h2>
<form action="" method="POST">
    <table>
        <tr>
            <td><label>Age from:</label></td>
            <td><input type="text" name="ageFrom" value="<?php echo $AgeFrom; ?>" placeholder="e.g. 20" style="width:60px"></td>
            <td><label>to:</label></td>
            <td><input type="text" name="ageTo" value="<?php echo $AgeTo; ?>" placeholder="e.g. 40" style="width:60px"></td>
            <td><button type="submit" name="search_age">Search</button></td>
        </tr>
    </table>
</form>
<?php if ($search_age_result && $count2 > 0): ?>
    <p><strong>COUNT: <?php echo $count2; ?></strong> patient(s) found</p>
    <table>
        <tr>
            <th>Patient ID</th>
            <th>First Name</th>
            <th>Last Name</th>
            <th>Birth Date</th>
            <th>Tel. No.</th>
        </tr>
        <?php while($row = mysqli_fetch_assoc($search_age_result)): ?>
        <tr>
            <td><?php echo $row['patID']; ?></td>
            <td><?php echo $row['patFName']; ?></td>
            <td><?php echo $row['patLName']; ?></td>
            <td><?php echo $row['patBDate']; ?></td>
            <td><?php echo $row['patTelNo']; ?></td>
        </tr>
        <?php endwhile; ?>
    </table>
<?php endif; ?>

<!-- QUERY 3 -->
<h2>3. Consultations by patient ID</h2>
<form action="" method="POST">
    <table>
        <tr>
            <td><label>Patient ID:</label></td>
            <td><input type="text" name="searchPatID" value="<?php echo $SearchPatID; ?>" placeholder="e.g. 1" style="width:80px"></td>
            <td><button type="submit" name="search_pat">Search</button></td>
        </tr>
    </table>
</form>
<?php if ($search_pat_result && $count3 > 0): ?>
    <p><strong>COUNT: <?php echo $count3; ?></strong> consultation(s) found</p>
    <table>
        <tr>
            <th>Consult ID</th>
            <th>Patient ID</th>
            <th>Doctor ID</th>
            <th>Date</th>
            <th>Diagnosis</th>
            <th>Prescription</th>
        </tr>
        <?php while($row = mysqli_fetch_assoc($search_pat_result)): ?>
        <tr>
            <td><?php echo $row['consultID']; ?></td>
            <td><?php echo $row['patID']; ?></td>
            <td><?php echo $row['docID']; ?></td>
            <td><?php echo $row['consultDate']; ?></td>
            <td><?php echo $row['diagnosis']; ?></td>
            <td><?php echo $row['prescription']; ?></td>
        </tr>
        <?php endwhile; ?>
    </table>
<?php endif; ?>

<!-- QUERY 4 -->
<h2>4. Consultations by doctor ID</h2>
<form action="" method="POST">
    <table>
        <tr>
            <td><label>Doctor ID:</label></td>
            <td><input type="text" name="searchDocID" value="<?php echo $SearchDocID; ?>" placeholder="e.g. 1" style="width:80px"></td>
            <td><button type="submit" name="search_doc">Search</button></td>
        </tr>
    </table>
</form>
<?php if ($search_doc_result && $count4 > 0): ?>
    <p><strong>COUNT: <?php echo $count4; ?></strong> consultation(s) found</p>
    <table>
        <tr>
            <th>Consult ID</th>
            <th>Patient ID</th>
            <th>Doctor ID</th>
            <th>Date</th>
            <th>Diagnosis</th>
            <th>Prescription</th>
        </tr>
        <?php while($row = mysqli_fetch_assoc($search_doc_result)): ?>
        <tr>
            <td><?php echo $row['consultID']; ?></td>
            <td><?php echo $row['patID']; ?></td>
            <td><?php echo $row['docID']; ?></td>
            <td><?php echo $row['consultDate']; ?></td>
            <td><?php echo $row['diagnosis']; ?></td>
            <td><?php echo $row['prescription']; ?></td>
        </tr>
        <?php endwhile; ?>
    </table>
<?php endif; ?>

<!-- QUERY 5 -->
<h2>5. Consultations by date range</h2>
<form action="" method="POST">
    <table>
        <tr>
            <td><label>From:</label></td>
            <td><input type="date" name="dateFrom" value="<?php echo $DateFrom; ?>"></td>
            <td><label>To:</label></td>
            <td><input type="date" name="dateTo" value="<?php echo $DateTo; ?>"></td>
            <td><button type="submit" name="search_date">Search</button></td>
        </tr>
    </table>
</form>
<?php if ($search_date_result && $count5 > 0): ?>
    <p><strong>COUNT: <?php echo $count5; ?></strong> consultation(s) found</p>
    <table>
        <tr>
            <th>Consult ID</th>
            <th>Patient ID</th>
            <th>Doctor ID</th>
            <th>Date</th>
            <th>Diagnosis</th>
            <th>Prescription</th>
        </tr>
        <?php while($row = mysqli_fetch_assoc($search_date_result)): ?>
        <tr>
            <td><?php echo $row['consultID']; ?></td>
            <td><?php echo $row['patID']; ?></td>
            <td><?php echo $row['docID']; ?></td>
            <td><?php echo $row['consultDate']; ?></td>
            <td><?php echo $row['diagnosis']; ?></td>
            <td><?php echo $row['prescription']; ?></td>
        </tr>
        <?php endwhile; ?>
    </table>
<?php endif; ?>

</body>
</html>