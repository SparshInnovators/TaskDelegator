<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $candidate_name = $_POST['candidate_name'];
    $candidate_email = $_POST['candidate_email'];
    $position = $_POST['position'];
    $status = $_POST['status'];

    // Create email content
    if ($status === "selected") {
        $subject = "Selection for $position";
        $message = "Dear $candidate_name,\n\nWe are pleased to inform you that you have been selected for the position of $position.\n\nPlease reply to this email to confirm your acceptance.\n\nBest regards,\nHR Team";
    } else {
        $subject = "Application Update for $position";
        $message = "Dear $candidate_name,\n\nThank you for applying for the position of $position.\n\nWe regret to inform you that we have decided to move forward with other candidates.\n\nBest regards,\nHR Team";
    }

    $headers = "From: hr@example.com"; // Replace with your sender email

    if (mail($candidate_email, $subject, $message, $headers)) {
        echo "<script>alert('Email sent successfully to $candidate_email'); window.location.href='index.html';</script>";
    } else {
        echo "<script>alert('Failed to send email. Please check your mail configuration.'); window.location.href='index.html';</script>";
    }
}
?>
