<!DOCTYPE html>
<html>
<head>
    <title>Palindrome Checker</title>
    <style>
        body { font-family: Arial, sans-serif; text-align: center; margin-top: 50px; }
        form { margin: 20px auto; display: inline-block; text-align: left; border: 1px solid #ccc; padding: 20px; border-radius: 5px; }
        input[type="text"] { padding: 5px; width: 200px; }
        input[type="submit"] { padding: 5px 15px; background-color: #28a745; color: white; border: none; cursor: pointer; }
        .result { margin-top: 20px; font-weight: bold; font-size: 1.2em; }
    </style>
</head>
<body>

    <h2>Palindrome Checker</h2>

    <form method="post" action="">
        <label for="inputStr">Enter a String or Number:</label><br>
        <input type="text" id="inputStr" name="inputStr" required><br><br>
        <input type="submit" name="submit" value="Check">
    </form>

    <div class="result">
        <?php
        if (isset($_POST['submit'])) {
            $input = $_POST['inputStr'];
            // Remove spaces and special chars, convert to lowercase for better checking (optional, but good for phrases)
            $cleanInput = strtolower(preg_replace("/[^A-Za-z0-9]/", '', $input));
            $reverseInput = strrev($cleanInput);

            if ($cleanInput == $reverseInput) {
                echo "<span style='color:green;'>'$input' is a Palindrome!</span>";
            } else {
                echo "<span style='color:red;'>'$input' is NOT a Palindrome.</span>";
            }
        }
        ?>
    </div>

</body>
</html>
