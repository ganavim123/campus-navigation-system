<!DOCTYPE html>
<html>
<head>
<title>Route Navigation</title>
</head>
<body>

<h1>Campus Route Navigation</h1>

<form action="route_result.php" method="GET">

<label>From:</label>

<select name="source">
<option>Main Gate</option>
</select>

<br><br>

<label>To:</label>

<select name="destination">
<option>Library</option>
<option>EEE Lab</option>
<option>Canteen</option>
<option>Auditorium</option>
</select>

<br><br>

<button type="submit">
Get Directions
</button>

</form>

</body>
</html>