<!DOCTYPE html>
<html>
<head>
    <title>Factorial Calculator</title>
    <style>
        body { font-family: Arial, sans-serif; text-align: center; margin-top: 50px; }
        form { margin: 20px auto; display: inline-block; text-align: left; border: 1px solid #ccc; padding: 20px; border-radius: 5px; }
        input[type="number"] { padding: 5px; width: 200px; }
        input[type="submit"] { padding: 5px 15px; background-color: #ffc107; color: black; border: none; cursor: pointer; }
        .result { margin-top: 20px; font-weight: bold; font-size: 1.2em; }
    </style>
</head>
<body>

    <h2>Factorial Calculator</h2>

    <form method="post" action="">
        <label for="num">Enter a Number:</label><br>
        <input type="number" id="num" name="num" required min="0"><br><br>
        <input type="submit" name="submit" value="Calculate">
    </form>

    <div class="result">
        <?php
        if (isset($_POST['submit'])) {
            $num = intval($_POST['num']);
            
            function calculateFactorial($n) {
                if ($n <= 1) return 1;
                return $n * calculateFactorial($n - 1);
            }

            // Check for reasonable limits to limit processing time/memory
            if ($num < 0) {
                echo "<span style='color:red;'>Factorial is not defined for negative numbers.</span>";
            } elseif ($num > 20) {
                 // 20! is huge, let's keep it safe for demo
                echo "<span style='color:orange;'>Number is too large for this basic demo (limit: 20).</span>";
            } else {
                $fact = calculateFactorial($num);
                echo "<span style='color:blue;'>Factorial of $num is: $fact</span>";
            }
        }
        ?>
    </div>

</body>
</html>
