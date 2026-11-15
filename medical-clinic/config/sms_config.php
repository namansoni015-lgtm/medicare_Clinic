<?php
// SMS Gateway configuration for Doctor Alerts

// Set to true to mock/simulate sending SMS messages (recommended for local testing).
// When true, SMS alerts are written to a file 'sms_logs.txt' in the project directory
// and also displayed in a visually appealing console box on the patient page.
define('SMS_SIMULATION_MODE', true);

// Twilio API Credentials (Used if SMS_SIMULATION_MODE is false)
define('TWILIO_SID', 'YOUR_TWILIO_ACCOUNT_SID');
define('TWILIO_TOKEN', 'YOUR_TWILIO_AUTH_TOKEN');
define('TWILIO_FROM', '+1234567890'); // Twilio Phone Number

// Application Base URL (Used for generating call links sent to doctors)
// WAMP default target path configuration
define('APP_BASE_URL', 'http://localhost/medical-clinic'); 
?>
