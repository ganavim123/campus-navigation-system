<!DOCTYPE html>
<html>
<head>
    <title>Smart Campus Navigation System</title>

    <style>

        body{
            font-family: Arial, sans-serif;
            background: linear-gradient(to right, #4facfe, #00f2fe);
            text-align: center;
            margin-top: 50px;
        }

        .container{
            background: white;
            width: 500px;
            margin: auto;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0px 0px 15px gray;
        }

        h1{
            color: #004080;
        }

        p{
            color: #555;
        }

        input{
            width: 80%;
            padding: 12px;
            border: 2px solid #4facfe;
            border-radius: 8px;
            font-size: 16px;
        }

        button{
            margin-top: 15px;
            padding: 12px 25px;
            background: #28a745;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            cursor: pointer;
        }

        button:hover{
            background: #218838;
        }

        .btn{
            display: inline-block;
            margin-top: 15px;
            padding: 12px 25px;
            background: #ff9800;
            color: white;
            text-decoration: none;
            border-radius: 8px;
            font-size: 16px;
        }

        .btn:hover{
            background: #e68900;
        }

    </style>

</head>

<body>

<div class="container">

    <h1>🏫 Smart Campus Navigation System</h1>

    <p>
        Helping freshers find classrooms, labs, library, canteen and other campus facilities easily.
    </p>

    <form action="search.php" method="GET">

        <input
        type="text"
        name="location"
        placeholder="🔍 Enter Location"
        required>

        <br>

        <button type="submit">
            Search
        </button>

    </form>

    <br>

    <a href="route.php" class="btn">
        🧭 Route Navigation
    </a>

    <br><br>

    <a href="search.php?location=Library" class="btn">
        📚 Library
    </a>

    <a href="search.php?location=Canteen" class="btn">
        🍴 Canteen
    </a>

    <a href="search.php?location=EEE Lab" class="btn">
        ⚡ EEE Lab
    </a>

</div>

</body>
</html>