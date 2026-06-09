
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>สูตรคูณ</title>

    <style>
        body{
            font-family: Tahoma, sans-serif;
            background-color: #eaf4ff;
            margin: 0;
            min-height: 100vh;

            display: flex;
            justify-content: center;
            align-items: center;
        }

        .container{
            width: 500px;
            background-color: white;
            padding: 25px;
            border-radius: 15px;
            border: 3px solid #0d6efd;
            box-shadow: 0 4px 15px rgba(0,0,0,0.15);
            text-align: center;
        }

        h1{
            color: #0d6efd;
            font-size: 24px;
        }

        a{
            text-decoration: none;
            background-color: #0d6efd;
            color: white;
            padding: 8px 15px;
            border-radius: 5px;
        }

        a:hover{
            background-color: #0b5ed7;
        }

        label{
            font-weight: bold;
            color: #333;
        }

        input[type="number"]{
            width: 200px;
            padding: 10px;
            margin: 10px 0;
            border: 2px solid #0d6efd;
            border-radius: 5px;
        }

        input[type="submit"]{
            background-color: #0d6efd;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
        }

        input[type="submit"]:hover{
            background-color: #0b5ed7;
        }

        .result{
            margin-top: 20px;
            padding: 15px;
            background-color: #f8fbff;
            border: 2px solid #0d6efd;
            border-radius: 10px;
            text-align: left;
            line-height: 1.8;
        }

        .result h3{
            color: #0d6efd;
            text-align: center;
        }
    </style>
</head>

<body>

<div class="container">

    <h1>งานที่ 1 ณัฐนิชา สกุลวงศ์ธนา BTI.2/5 เลขที่ 20</h1>

    <a href="while.php">While Loop</a>

    <br><br>

    <form action="" method="get">
        <label>เลขแม่สูตรคูณ</label><br>
        <input type="number" name="num" required>
        <input type="submit" value="คำนวณ">
    </form>

    <?php
    if(isset($_GET["num"])){
        $num = $_GET["num"];

        echo '<div class="result">';
        echo "<h3>สูตรคูณแม่ $num</h3>";

        for($i = 1; $i <= 12; $i++){
            echo "$num x $i = " . ($num * $i) . "<br>";
        }

        echo '</div>';
    }
    ?>

</div>

</body>
</html>
