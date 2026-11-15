<?php
// Prevent direct access
if (count(get_included_files()) == 1) exit("Direct access not permitted.");

require_once __DIR__ . '/../config/sms_config.php';

class SMSHelper {
    /**
     * Sends an SMS message to a doctor.
     * If SMS_SIMULATION_MODE is true, it logs the message to sms_logs.txt.
     * Otherwise, it attempts to use the Twilio REST API via standard curl calls.
     * 
     * @param string $to The recipient phone number
     * @param string $message The body text of the SMS
     * @return array Array with success status and message/response details
     */
    public static function sendSMS($to, $message) {
        // Clean phone number (keep digits and optionally starting plus)
        $cleanTo = preg_replace('/[^\d+]/', '', $to);
        
        if (defined('SMS_SIMULATION_MODE') && SMS_SIMULATION_MODE) {
            $logFile = __DIR__ . '/../sms_logs.txt';
            $timestamp = date('Y-m-d H:i:s');
            
            // Format log message
            $logContent = "=========================================\n";
            $logContent .= "Timestamp: {$timestamp}\n";
            $logContent .= "To: {$cleanTo}\n";
            $logContent .= "Message: {$message}\n";
            $logContent .= "=========================================\n\n";
            
            // Write to file
            if (file_put_contents($logFile, $logContent, FILE_APPEND) !== false) {
                return [
                    'success' => true,
                    'simulated' => true,
                    'message' => 'SMS simulated and logged successfully.'
                ];
            } else {
                return [
                    'success' => false,
                    'simulated' => true,
                    'message' => 'SMS simulation mode active, but failed to write to sms_logs.txt'
                ];
            }
        }
        
        // Twilio integration
        if (!defined('TWILIO_SID') || !defined('TWILIO_TOKEN') || !defined('TWILIO_FROM')) {
            return [
                'success' => false,
                'message' => 'Twilio configurations are missing.'
            ];
        }
        
        $sid = TWILIO_SID;
        $token = TWILIO_TOKEN;
        $from = TWILIO_FROM;
        
        if ($sid === 'YOUR_TWILIO_ACCOUNT_SID' || $token === 'YOUR_TWILIO_AUTH_TOKEN') {
            return [
                'success' => false,
                'message' => 'Twilio credentials not configured. Please edit config/sms_config.php or enable SMS_SIMULATION_MODE.'
            ];
        }
        
        $url = "https://api.twilio.com/2010-04-01/Accounts/{$sid}/Messages.json";
        
        $data = [
            'From' => $from,
            'To' => $cleanTo,
            'Body' => $message
        ];
        
        $post = http_build_query($data);
        
        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_USERPWD, "{$sid}:{$token}");
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $post);
        curl_setopt($ch, CURLOPT_TIMEOUT, 10);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, true);
        
        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $err = curl_error($ch);
        curl_close($ch);
        
        if ($err) {
            return [
                'success' => false,
                'message' => 'cURL Error: ' . $err
            ];
        }
        
        $json = json_decode($response, true);
        
        if ($httpCode >= 200 && $httpCode < 300) {
            return [
                'success' => true,
                'simulated' => false,
                'sid' => isset($json['sid']) ? $json['sid'] : null,
                'message' => 'SMS sent successfully.'
            ];
        } else {
            $errorMsg = isset($json['message']) ? $json['message'] : 'Unknown Twilio error';
            return [
                'success' => false,
                'message' => "Twilio API returned code {$httpCode}: {$errorMsg}"
            ];
        }
    }
}
?>
