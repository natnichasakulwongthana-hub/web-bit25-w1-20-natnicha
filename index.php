<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=z, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    
    <h1>งานที่ 1 ณัฐนิชา สกุลวงศ์ธนา BTI.2/5 เลขที่20</h1>

    <form action="">
        <label for="">เลขแม่สูตรคูณ</label>    <br>
        <input type="number" name="num" id="">

        <input type="submit" value="คำนวณ">
    </form>

    <?php
    if(isset($_GET["num"])){
            $num = $_GET["num"];

            echo "สูตรคูณแม่" . $num;
        }
    ?>

</body>
</html>