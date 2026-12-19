<?php

// Check whether the form was submitted using POST
if ($_SERVER["REQUEST_METHOD"] !== "POST") {

    header("Location: index.html");
    exit();

}


// Function to safely display information
function clean($value) {

    return htmlspecialchars(trim($value), ENT_QUOTES, "UTF-8");

}


// Receive information from the HTML form

$fullName = clean($_POST["full_name"] ?? "");
$email = clean($_POST["email"] ?? "");
$phone = clean($_POST["phone"] ?? "");
$dob = clean($_POST["dob"] ?? "");
$gender = clean($_POST["gender"] ?? "");

$college = clean($_POST["college"] ?? "");
$course = clean($_POST["course"] ?? "");
$branch = clean($_POST["branch"] ?? "");
$semester = clean($_POST["semester"] ?? "");
$usn = clean($_POST["usn"] ?? "");

$address = clean($_POST["address"] ?? "");
$city = clean($_POST["city"] ?? "");
$state = clean($_POST["state"] ?? "");
$pincode = clean($_POST["pincode"] ?? "");

$declaration = isset($_POST["declaration"]);


// Server-side validation

if (
    $fullName === "" ||
    $email === "" ||
    $phone === "" ||
    $dob === "" ||
    $gender === "" ||
    $college === "" ||
    $course === "" ||
    $branch === "" ||
    $semester === "" ||
    $address === "" ||
    $city === "" ||
    $state === "" ||
    $pincode === "" ||
    !$declaration
) {

    die("Error: Please fill in all required fields and accept the declaration.");

}


if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

    die("Error: Invalid email address.");

}


if (!preg_match("/^[0-9]{10}$/", $phone)) {

    die("Error: Phone number must contain exactly 10 digits.");

}


if (!preg_match("/^[0-9]{6}$/", $pincode)) {

    die("Error: PIN code must contain exactly 6 digits.");

}


// Generate a registration reference number

$registrationID = "STU" . date("YmdHis");

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Registration Successful</title>

    <style>

        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #e0eafc;
            padding: 30px 15px;
            color: #333;
        }

        .result-container {
            max-width: 750px;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.12);
        }

        .success {
            text-align: center;
            color: #16803c;
            margin-bottom: 25px;
        }

        .success h1 {
            margin-bottom: 10px;
        }

        h2 {
            color: #1f4068;
            border-bottom: 2px solid #ddd;
            padding-bottom: 10px;
            margin-top: 25px;
        }

        .detail {
            padding: 12px 5px;
            border-bottom: 1px solid #eee;
            overflow-wrap: anywhere;
        }

        .detail strong {
            display: inline-block;
            width: 180px;
            color: #1f4068;
        }

        .buttons {
            display: flex;
            gap: 12px;
            margin-top: 25px;
        }

        button, a {
            flex: 1;
            text-align: center;
            padding: 13px;
            border: none;
            border-radius: 6px;
            background: #1f6feb;
            color: white;
            text-decoration: none;
            cursor: pointer;
            font-size: 14px;
        }

        a {
            background: #64748b;
        }

        @media print {

            .buttons {
                display: none;
            }

            body {
                background: white;
            }

            .result-container {
                box-shadow: none;
            }

        }

        @media (max-width: 500px) {

            .detail strong {
                display: block;
                width: auto;
                margin-bottom: 5px;
            }

            .buttons {
                flex-direction: column;
            }

        }

    </style>

</head>

<body>

    <div class="result-container">

        <div class="success">

            <h1>Registration Successful!</h1>

            <p>Your student registration details have been received.</p>

        </div>

        <h2>Registration Details</h2>

        <div class="detail">
            <strong>Registration ID:</strong>
            <?php echo $registrationID; ?>
        </div>

        <h2>Personal Information</h2>

        <div class="detail">
            <strong>Full Name:</strong>
            <?php echo $fullName; ?>
        </div>

        <div class="detail">
            <strong>Email:</strong>
            <?php echo $email; ?>
        </div>

        <div class="detail">
            <strong>Phone:</strong>
            <?php echo $phone; ?>
        </div>

        <div class="detail">
            <strong>Date of Birth:</strong>
            <?php echo $dob; ?>
        </div>

        <div class="detail">
            <strong>Gender:</strong>
            <?php echo $gender; ?>
        </div>

        <h2>Academic Information</h2>

        <div class="detail">
            <strong>College:</strong>
            <?php echo $college; ?>
        </div>

        <div class="detail">
            <strong>Course:</strong>
            <?php echo $course; ?>
        </div>

        <div class="detail">
            <strong>Branch:</strong>
            <?php echo $branch; ?>
        </div>

        <div class="detail">
            <strong>Semester:</strong>
            <?php echo $semester; ?>
        </div>

        <div class="detail">
            <strong>USN:</strong>
            <?php echo $usn !== "" ? $usn : "Not Provided"; ?>
        </div>

        <h2>Contact Information</h2>

        <div class="detail">
            <strong>Address:</strong>
            <?php echo $address; ?>
        </div>

        <div class="detail">
            <strong>City:</strong>
            <?php echo $city; ?>
        </div>

        <div class="detail">
            <strong>State:</strong>
            <?php echo $state; ?>
        </div>

        <div class="detail">
            <strong>PIN Code:</strong>
            <?php echo $pincode; ?>
        </div>

        <div class="buttons">

            <button onclick="window.print()">Print Registration</button>

            <a href="index.html">Back to Form</a>

        </div>

    </div>

</body>
</html>