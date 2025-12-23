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
	header("location: vendor-registration.php");
}

$host = isset($_SERVER['HTTP_HOST']) ? $_SERVER['HTTP_HOST'] : "localhost";

$ip_address = get_client_ip();
$user_agent = get_user_agent();
$now = date('Y-m-d H:i:s');
$created_at = $updated_at = $now;

/* start validate recaptcha */
$response = isset($_POST['g-recaptcha-response']) ? $_POST['g-recaptcha-response'] : "";
if($response == null || $response == "") {
    //header("location: ".base_url()."vendor-registration.php?msg=Please validate captcha and try again.");
}
$secret = RECAPTCHA_SECRET_KEY ?? '';
$curl_url = "https://www.google.com/recaptcha/api/siteverify?secret=" . $secret . "&response=" . $response;
//pr($curl_url);
$res = curlRequest($curl_url);
$res_arr = json_decode($res);
//var_dump($res_arr); exit;
if(!isset($res_arr->success) || $res_arr->success == false) {
    header("location: ".base_url()."accept.php?msg=Please validate captcha and try again."); exit;
}
/* end validate recaptcha */

//print_r($_POST); exit;

$name_of_company = get_post_data('name_of_company', 128);
$current_business_experience = get_post_data('current_business_experience', 128);
$type_of_organization = get_post_data('type_of_organization', 128);
$type_of_supply_product = get_post_data('type_of_supply_product', 2048);
$association_status = get_post_data('association_status', 64);
$name_of_contact_person = get_post_data('name_of_contact_person', 64);
$city_district = get_post_data('city_district', 128);
$postal_code = get_post_data('postal_code', 6);
$country_name = get_post_data('country_name', 255);
$state_name = get_post_data('state_name', 128);
$landmark = get_post_data('landmark', 128);
$dial_code_1 = get_post_data('dial_code_1', 5);
$mobile_1 = get_post_data('mobile_1', 12);
$dial_code_2 = get_post_data('dial_code_2', 5);
$mobile_2 = get_post_data('mobile_2', 12);
$vendor_email = get_post_data('vendor_email', 64);

// send email to user
$subject = "Thanks for registering with us.";
$body = 'Dear '.$name_of_contact_person.',<br><br>'.'Thanks for registering with us. We are reviewing your details and we will get back to you as soon as possible.';

send_email([
    'to' => $vendor_email,
    'cc' => "",
    'subject' => $subject,
    'body' => $body,
    'event' => 'Vendor_Registration',
]);

// send email to admin
$admin_message = "Dear Admin" . "<br>";
$admin_message.= "New Vendor Registration/Application is Received. Below is the information entered by vendor." . "<br><br>";

$admin_message.= '<table style="width: 600px;" border="1" cellspacing="0" cellpadding="5">';

$admin_message.= '<tr><td>Name Of The Company</td><td>'.$name_of_company.'</td></tr>';
$admin_message.= '<tr><td>Type of Organization</td><td>'.$type_of_organization.'</td></tr>';
$admin_message.= '<tr><td>Current Business Experience</td><td>'.$current_business_experience.'</td></tr>';
$admin_message.= '<tr><td>Type of Supply/Product</td><td>'.$type_of_supply_product.'</td></tr>';
$admin_message.= '<tr><td>Association Status</td><td>'.$association_status.'</td></tr>';

$admin_message.= '<tr><td>Country</td><td>'.$country_name.'</td></tr>';
$admin_message.= '<tr><td>State Name</td><td>'.$state_name.'</td></tr>';
$admin_message.= '<tr><td>City/District</td><td>'.$city_district.'</td></tr>';
$admin_message.= '<tr><td>Postal Code</td><td>'.$postal_code.'</td></tr>';
$admin_message.= '<tr><td>Landmark</td><td>'.$landmark.'</td></tr>';

$admin_message.= '<tr><td>Name of Contact Person</td><td>'.$name_of_contact_person.'</td></tr>';
$admin_message.= '<tr><td>Mobile 1</td><td>'.$dial_code_1.' '.$mobile_1.'</td></tr>';
$admin_message.= '<tr><td>Mobile 2</td><td>'.$dial_code_2.' '.$mobile_2.'</td></tr>';
$admin_message.= '<tr><td>Vendor Email</td><td>'.$vendor_email.'</td></tr>';

$admin_message.= '<tr><td>Date & Time</td><td>'.$now.'</td></tr>';
$admin_message.= '<tr><td>IP Address</td><td>'.long2ip($ip_address).'</td></tr>';

$admin_message.= '</table>';


$admin_email = ADMIN_EMAIL;

send_email([
    'to' => $admin_email,
    'cc' => "",
    'subject' => "New Vendor Registration",
    'body' => $admin_message,
    'event' => 'Vendor_Registration',
]);

// send to contact page
$msg = "Thanks for registering with us. We are reviewing your details and we will get back to you as soon as possible.";

header("location: vendor-registration.php?success=true&msg=".urlencode($msg));

?>