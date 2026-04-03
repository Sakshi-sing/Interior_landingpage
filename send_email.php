<?php
include 'db_config.php'; 

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['submit'])) {

    // Form se data lena
    $name  = mysqli_real_escape_string($conn, $_POST['full_name']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $city  = mysqli_real_escape_string($conn, $_POST['city']);

    // SQL Query prepare karna
    $sql = "INSERT INTO inquiries (full_name, phone, email, city) VALUES (?, ?, ?, ?)";
    $stmt = mysqli_prepare($conn, $sql);
    
    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "ssss", $name, $phone, $email, $city);
        
        if (mysqli_stmt_execute($stmt)) {

            // ===== Email Send Code =====
            $to = "s@gmail.com";   // yaha client ki Gmail ID dalni hai
            $subject = "New Inquiry Received";

            $message = "New Lead Details:\n\n";
            $message .= "Name: " . $name . "\n";
            $message .= "Phone: " . $phone . "\n";
            $message .= "Email: " . $email . "\n";
            $message .= "City: " . $city . "\n";

            $headers = "From: yourgmail@gmail.com";

            mail($to, $subject, $message, $headers);
            // ===========================

            mysqli_stmt_close($stmt);
            mysqli_close($conn);

            // Redirect back
            header("Location: index.php?status=success#contact-form");
            exit();

        } else {
            echo "Error: " . mysqli_error($conn);
        }
    }
}
mysqli_close($conn);
?>