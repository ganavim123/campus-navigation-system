<?php

include 'db.php';

$location = $_GET['location'];

$sql = "SELECT * FROM locations WHERE place_name LIKE '%$location%'";

$result = mysqli_query($conn, $sql);

?>

<!DOCTYPE html>
<html>
<head>
    <title>Search Result</title>
</head>
<body>

<h1>Location Details</h1>

<?php

if(mysqli_num_rows($result) > 0)
{
    while($row = mysqli_fetch_assoc($result))
    {
?>

<h2><?php echo $row['place_name']; ?></h2>

<p><b>Category:</b> <?php echo $row['category']; ?></p>

<p><b>Description:</b> <?php echo $row['description']; ?></p>

<p><b>Block:</b> <?php echo $row['block_name']; ?></p>

<p><b>Floor:</b> <?php echo $row['floor_no']; ?></p>

<p><b>Distance:</b> <?php echo $row['distance']; ?></p>

<p><b>Directions:</b> <?php echo $row['directions']; ?></p>

<img src="images/<?php echo $row['image']; ?>" width="300">

<?php
    }
}
else
{
    echo "<h2>Location Not Found</h2>";
}
?>

<br><br>

<a href="index.php">Back to Search</a>

</body>
</html>