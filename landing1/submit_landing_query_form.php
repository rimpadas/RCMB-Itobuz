<?php
header("Content-Type: application/json");
include('../Admin/config.php');

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require '../phpMailer/src/Exception.php';
require '../phpMailer/src/PHPMailer.php';
require '../phpMailer/src/SMTP.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // Collect inputs
    $name = $_POST['student_name'] ?? null;
    $mobile = $_POST['student_phone'] ?? null;
    $state = $_POST['student_state'] ?? null;
    $course = $_POST['student_course'] ?? null;

    $sql = "INSERT INTO landing_enquiry_form (name, mobile_no, course, state, submitted_at) VALUES ('$name','$mobile','$course','$state', NOW())";

    $insert = mysqli_query($conn, $sql);

    if ($insert) {

        $submittedDate = date("d-m-Y");
        $subject = "Landing Page Enquiry Submitted - $name";

        $message = "
            <!DOCTYPE html>
            <html>
            <head>
            <meta charset='UTF-8'>
            <meta name='viewport' content='width=device-width, initial-scale=1.0'>
            <style>
                body { font-family: Arial, sans-serif; background-color: #f9f9f9; margin: 0; padding: 0; }
                .container { max-width: 700px; margin: 30px auto; background: #ffffff; border-radius: 8px;
                            border: 1px solid #e5e5e5; box-shadow: 0 3px 8px rgba(0,0,0,0.05); overflow: hidden; }
                .header { background: #004080; color: #ffffff; text-align: center; padding: 18px; }
                .header h1 { margin: 0; font-size: 20px; }
                .content { padding: 25px; color: #333333; }
                .content p { font-size: 16px; margin: 10px 0; }
                table { width: 100%; border-collapse: collapse; margin-top: 15px; }
                table, th, td { border: 1px solid #ddd; }
                th, td { padding: 8px; text-align: left; font-size: 14px; }
                th { background: #f4f7fb; color: #004080; }
                .footer { background: #f1f1f1; text-align: center; padding: 15px; font-size: 13px; color: #666666; }
            </style>
            </head>
            <body>
            <div class='container'>
                <div class='header'>
                <h1>Landing Page Enquiry Submitted</h1>
                </div>
                <div class='content'>
                <p>Dear Admissions Team,</p>
                <p>A new student has submitted an online Enquiry from Landing Page. Here are the details:</p>

                <table>
                    <tr><th>Field</th><th>Value</th></tr>
                    <tr><td>Student Name</td><td>$name</td></tr>
                    <tr><td>Course</td><td>$course</td></tr>
                    <tr><td>Mobile</td><td>$mobile</td></tr>
                    <tr><td>State</td><td>$state</td></tr>
                    <tr><td>Submitted Date</td><td>$submittedDate</td></tr>
                </table>

                <p>Please log in to the admin panel to review the full Enquiry.</p>
                </div>
                <div class='footer'>
                &copy; 2025 RCMB. Confidential Notification.
                </div>
            </div>
            </body>
            </html>
            ";

        $mail = new PHPMailer(true);

        try {
            $mail->isSMTP();
            $mail->Host = 'smtp.gmail.com';
            $mail->SMTPAuth = true;
            $mail->Username = 'noreply.rcmb@gmail.com';
            $mail->Password = 'pduhcmjwuxunyalu';
            $mail->SMTPSecure = 'tls';
            $mail->Port = 587;

            $mail->setFrom('noreply.rcmb@gmail.com', 'RCMB Enquiry');
            $mail->addAddress('mandal@isbe.in');
            $mail->addAddress('mihir.das@rcmb.in');
            $mail->addAddress('director@rcmb.in');
            $mail->addAddress('ayanbag10@gmail.com');

            $mail->isHTML(true);
            $mail->Subject = $subject;
            $mail->Body = $message;

            $mail->send();
            echo json_encode(["status" => "success", "message" => "Enquiry submitted successfully!"]);
        } catch (Exception $e) {
            echo json_encode(["status" => "error", "message" => "Mailer Error: {$mail->ErrorInfo}"]);
        }
        exit();

    } else {
        echo json_encode(["status" => "error", "message" => "Database error: " . mysqli_error($conn)]);
        exit();
    }

} else {
    echo json_encode(["status" => "error", "message" => "Invalid request method."]);
    exit();
}

$conn->close();
?>