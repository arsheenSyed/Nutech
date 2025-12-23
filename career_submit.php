<?php

error_reporting(1);
ini_set('display_errors', 1);
date_default_timezone_set('Asia/Calcutta');

include "src/helper.php";
include "src/mail.php";

function curlRequest($curl_url) {
    // Initiate curl
    $ch = curl_init();
    // Disable SSL verification
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    // Will return the response, if false it print the response
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    // Set the url
    curl_setopt($ch, CURLOPT_URL, $curl_url);
    // Execute
    $result = curl_exec($ch);
    // Closing
    curl_close($ch);
    return $result;
} // end function curl_request()

if(!$_POST) {
	header("location: careers.php");
}

$host = isset($_SERVER['HTTP_HOST']) ? $_SERVER['HTTP_HOST'] : "localhost";

$ip_address = get_client_ip();
$user_agent = get_user_agent();
$now = date('Y-m-d H:i:s');
$created_at = $updated_at = $now;

/* start validate recaptcha */
$response = isset($_POST['g-recaptcha-response']) ? $_POST['g-recaptcha-response'] : "";
if($response == null || $response == "") {
    //header("location: ".base_url()."careers.php?msg=Please validate captcha and try again.");
}
$secret = RECAPTCHA_SECRET_KEY ?? '';
$curl_url = "https://www.google.com/recaptcha/api/siteverify?secret=" . $secret . "&response=" . $response;
//pr($curl_url);
$res = curlRequest($curl_url);
$res_arr = json_decode($res);
//var_dump($res_arr); exit;
if(!isset($res_arr->success) || $res_arr->success == false) {
    //header("location: ".base_url()."accept.php?msg=Please validate captcha and try again."); exit;
}
/* end validate recaptcha */

//print_r($_POST); exit;

$job_title = get_post_data('job_title', 128);
$location = get_post_data('location', 128);
$name = get_post_data('name', 128);
$email = get_post_data('email', 128);
$mobile = get_post_data('mobile', 128);

// send email to user
$subject = "Thanks for applying for job.";
$body = 'Dear '.$name.',<br><br>'.'Thanks for applying for job. We will get back to you as soon as possible.';

send_email([
    'to' => $email,
    'cc' => "",
    'subject' => $subject,
    'body' => $body,
    'event' => 'Job_Apply',
]);

// send email to admin
$admin_message = "Dear Admin" . "<br>";
$admin_message.= "New Job Application is Received. Below is the information entered by candidate." . "<br><br>";

$admin_message.= '<table style="width: 600px;" border="1" cellspacing="0" cellpadding="5">';

$admin_message.= '<tr><td>Job Title</td><td>'.$job_title.'</td></tr>';
$admin_message.= '<tr><td>Location</td><td>'.$location.'</td></tr>';

$admin_message.= '<tr><td>Name</td><td>'.$name.'</td></tr>';
$admin_message.= '<tr><td>Email</td><td>'.$email.'</td></tr>';
$admin_message.= '<tr><td>Mobile</td><td>'.$mobile.'</td></tr>';

$admin_message.= '<tr><td>Date & Time</td><td>'.$now.'</td></tr>';
$admin_message.= '<tr><td>IP Address</td><td>'.long2ip($ip_address).'</td></tr>';

$admin_message.= '</table>';


$admin_email = ADMIN_EMAIL;

send_email([
    'to' => $admin_email,
    'cc' => "",
    'subject' => "New Job Application",
    'body' => $admin_message,
    'event' => 'Job_Apply',
]);

// send to contact page
$msg = "Thanks for applying for job. We will get back to you as soon as possible.";

header("location: careers.php?success=true&msg=".urlencode($msg));

?>