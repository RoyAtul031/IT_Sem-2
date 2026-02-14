<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = htmlspecialchars($_POST["name"]);
    $guardian = htmlspecialchars($_POST["guardian"]);
    $email = htmlspecialchars($_POST["email"]);
    $phone = htmlspecialchars($_POST["phone"]);
    $address = nl2br(htmlspecialchars($_POST["address"]));
    $gender = htmlspecialchars($_POST["gender"]);
    $course = htmlspecialchars($_POST["course"]);
    
    // Handle Medium of Instruction (Checkbox)
    if (isset($_POST["medium"])) {
        $medium = implode(", ", $_POST["medium"]);
    } else {
        $medium = "Not Selected";
    }
} else {
    header("Location: registration.html");
    exit();
}
?>


<html>
<head>
   
    <title>Registration Confirmation</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            text-align: center;
            padding: 50px;
        }
        .container {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            width: 50%;
            margin: auto;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Registration Successful!</h2>
        <p><strong>Name:</strong> <?php echo $name; ?></p>
        <p><strong>Guardian Name:</strong> <?php echo $guardian; ?></p>
        <p><strong>Email:</strong> <?php echo $email; ?></p>
        <p><strong>Phone:</strong> <?php echo $phone; ?></p>
        <p><strong>Address:</strong> <?php echo $address; ?></p>
        <p><strong>Gender:</strong> <?php echo $gender; ?></p>
        <p><strong>Medium of Instruction:</strong> <?php echo $medium; ?></p>
        <p><strong>Course:</strong> <?php echo $course; ?></p>
        <a href="register.html">Register Another Student</a>
    </div>
</body>
</html>