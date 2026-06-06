<?php

include 'db.php';

$source = $_GET['source'];
$destination = $_GET['destination'];

$sql = "SELECT * FROM routes
WHERE source='$source'
AND destination='$destination'";

$result = mysqli_query($conn,$sql);

$row = mysqli_fetch_assoc($result);

?>

<!DOCTYPE html>
<html>
<head>
<title>Directions</title>
</head>
<body>

<h1>Route Information</h1>

<p><b>From:</b> <?php echo $source; ?></p>

<p><b>To:</b> <?php echo $destination; ?></p>

<p><b>Directions:</b>
<?php echo $row['direction']; ?>
</p>

</body>
</html>