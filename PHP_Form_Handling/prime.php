<!DOCTYPE html>
<html>
<head>
    <title>Prime Number Checker</title>
    <style>
        body { font-family: Arial, sans-serif; text-align: center; margin-top: 50px; }
        form { margin: 20px auto; display: inline-block; text-align: left; border: 1px solid #ccc; padding: 20px; border-radius: 5px; }
        input[type="number"] { padding: 5px; width: 200px; }
        input[type="submit"] { padding: 5px 15px; background-color: #007bff; color: white; border: none; cursor: pointer; }
        .result { margin-top: 20px; font-weight: bold; font-size: 1.2em; }
    </style>
</head>
<body>

    <h2>Prime Number Checker</h2>

    <form method="post" action="">
        <label for="num">Enter a Number:</label><br>
        <input type="number" id="num" name="num" required min="0"><br><br>
        <input type="submit" name="submit" value="Check Prime">
    </form>

    <div class="result">
        <?php
        if (isset($_POST['submit'])) {
            $num = intval($_POST['num']);
            $isPrime = true;

            if ($num < 2) {
                $isPrime = false;
            } else {
                for ($i = 2; $i <= sqrt($num); $i++) {
                    if ($num % $i == 0) {
                        $isPrime = false;
                        break;
                    }
                }
            }

            if ($isPrime) {
                echo "<span style='color:green;'>$num is a Prime Number.</span>";
            } else {
                echo "<span style='color:red;'>$num is NOT a Prime Number.</span>";
            }
        }
        ?>
    </div>

</body>
</html>
