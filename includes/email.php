<?php
require_once 'config.php';

require_once 'PHPMailer/src/PHPMailer.php';
require_once 'PHPMailer/src/SMTP.php';
require_once 'PHPMailer/src/Exception.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

class EmailService {
    private $from_email;
    private $from_name;

    public function __construct() {
        $this->from_email = 'noreply@uandcwheels.com';
        $this->from_name = 'U&C Wheels Ltd - Transportation & Logistics';
    }

    private function send($to, $subject, $html) {
        $mail = new PHPMailer(true);

        try {
            // Server settings
            $mail->isSMTP();
            $mail->Host = 'booking@uandcwheels.com';        // ✅ your SMTP host
            $mail->SMTPAuth = true;
            $mail->Username = 'noreply@uandcwheels.com'; // ✅ your email
            $mail->Password = 'yourpassword';            // ✅ email password
            $mail->SMTPSecure = 'tls';                   // or 'ssl'
            $mail->Port = 587;                           // 587 for TLS, 465 for SSL

            // Sender and recipient
            $mail->setFrom($this->from_email, $this->from_name);
            $mail->addAddress($to);

            // Email content
            $mail->isHTML(true);
            $mail->Subject = $subject;
            $mail->Body = $html;

            return $mail->send();
        } catch (Exception $e) {
            error_log('Email Error: ' . $mail->ErrorInfo);
            return false;
        }
    }

    public function sendBookingConfirmation($booking) {
        return $this->send(
            $booking['user_email'],
            'Booking Confirmation - ' . $booking['booking_reference'],
            $this->getBookingConfirmationTemplate($booking)
        );
    }

    public function sendBookingReminder($booking) {
        return $this->send(
            $booking['user_email'],
            'Trip Reminder - ' . $booking['booking_reference'],
            $this->getBookingReminderTemplate($booking)
        );
    }

    public function sendPaymentConfirmation($booking) {
        return $this->send(
            $booking['user_email'],
            'Payment Confirmed - ' . $booking['booking_reference'],
            $this->getPaymentConfirmationTemplate($booking)
        );
    }

    public function sendCancellationNotice($booking) {
        return $this->send(
            $booking['user_email'],
            'Booking Cancelled - ' . $booking['booking_reference'],
            $this->getCancellationTemplate($booking)
        );
    }

    
    private function getEmailHeaders() {
        return "MIME-Version: 1.0\r\n" .
               "Content-Type: text/html; charset=UTF-8\r\n" .
               "From: {$this->from_name} <{$this->from_email}>\r\n" .
               "Reply-To: {$this->from_email}\r\n" .
               "X-Mailer: PHP/" . phpversion();
    }
    
    private function getBookingConfirmationTemplate($booking) {
        return "
        <!DOCTYPE html>
        <html>
        <head>
            <meta charset='UTF-8'>
            <title>Booking Confirmation</title>
            <style>
                body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
                .container { max-width: 600px; margin: 0 auto; padding: 20px; }
                .header { background: #2563eb; color: white; padding: 20px; text-align: center; }
                .content { padding: 20px; background: #f9f9f9; }
                .booking-details { background: white; padding: 20px; margin: 20px 0; border-radius: 8px; }
                .footer { text-align: center; padding: 20px; color: #666; }
                .btn { background: #2563eb; color: white; padding: 12px 24px; text-decoration: none; border-radius: 6px; display: inline-block; }
            </style>
        </head>
        <body>
            <div class='container'>
                <div class='header'>
                    <h1>U&C Wheels International Transport</h1>
                    <h2>Booking Confirmation</h2>
                </div>
                
                <div class='content'>
                    <p>Dear {$booking['user_name']},</p>
                    
                    <p>Thank you for booking with U&C Wheels! Your booking has been confirmed.</p>
                    
                    <div class='booking-details'>
                        <h3>Booking Details</h3>
                        <p><strong>Booking Reference:</strong> {$booking['booking_reference']}</p>
                        <p><strong>Route:</strong> {$booking['departure_location']} → {$booking['arrival_location']}</p>
                        <p><strong>Departure:</strong> " . formatDate($booking['departure_time']) . "</p>
                        <p><strong>Estimated Arrival:</strong> " . formatDate($booking['estimated_arrival']) . "</p>
                        <p><strong>Seat Number:</strong> {$booking['seat_number']}</p>
                        <p><strong>Vehicle:</strong> {$booking['brand']} {$booking['model']} ({$booking['plate_number']})</p>
                        <p><strong>Driver:</strong> {$booking['driver_name']}</p>
                        <p><strong>Amount:</strong> " . formatCurrency($booking['amount_paid']) . "</p>
                        <p><strong>Payment Status:</strong> " . ucfirst($booking['payment_status']) . "</p>
                    </div>
                    
                    <h3>Important Information:</h3>
                    <ul>
                        <li>Please arrive at the departure terminal at least 30 minutes before departure</li>
                        <li>Bring a valid ID for verification</li>
                        <li>Keep your booking reference handy for check-in</li>
                        " . ($booking['payment_status'] === 'pending' ? "<li>Complete payment before departure if you selected 'Pay at Terminal'</li>" : "") . "
                    </ul>
                    
                    <p>You can track your booking anytime using your booking reference.</p>
                    
                    <p style='text-align: center;'>
                        <a href='" . BASE_URL . "/track.php' class='btn'>Track Your Booking</a>
                    </p>
                </div>
                
                <div class='footer'>
                    <p>Thank you for choosing U&C Wheels International Transport</p>
                    <p>For support, contact us at info@ucwheels.com or +234 800 123 4567</p>
                </div>
            </div>
        </body>
        </html>";
    }
    
    private function getBookingReminderTemplate($booking) {
        $departure_time = strtotime($booking['departure_time']);
        $hours_until = round(($departure_time - time()) / 3600);
        
        return "
        <!DOCTYPE html>
        <html>
        <head>
            <meta charset='UTF-8'>
            <title>Trip Reminder</title>
            <style>
                body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
                .container { max-width: 600px; margin: 0 auto; padding: 20px; }
                .header { background: #f59e0b; color: white; padding: 20px; text-align: center; }
                .content { padding: 20px; background: #f9f9f9; }
                .reminder-box { background: #fef3c7; border: 2px solid #f59e0b; padding: 20px; margin: 20px 0; border-radius: 8px; text-align: center; }
                .booking-details { background: white; padding: 20px; margin: 20px 0; border-radius: 8px; }
            </style>
        </head>
        <body>
            <div class='container'>
                <div class='header'>
                    <h1>Trip Reminder</h1>
                </div>
                
                <div class='content'>
                    <p>Dear {$booking['user_name']},</p>
                    
                    <div class='reminder-box'>
                        <h2>Your trip is in {$hours_until} hours!</h2>
                        <p>Don't forget about your upcoming journey with U&C Wheels.</p>
                    </div>
                    
                    <div class='booking-details'>
                        <h3>Trip Details</h3>
                        <p><strong>Booking Reference:</strong> {$booking['booking_reference']}</p>
                        <p><strong>Route:</strong> {$booking['departure_location']} → {$booking['arrival_location']}</p>
                        <p><strong>Departure:</strong> " . formatDate($booking['departure_time']) . "</p>
                        <p><strong>Seat Number:</strong> {$booking['seat_number']}</p>
                        <p><strong>Vehicle:</strong> {$booking['brand']} {$booking['model']} ({$booking['plate_number']})</p>
                    </div>
                    
                    <h3>Reminders:</h3>
                    <ul>
                        <li>Arrive 30 minutes before departure</li>
                        <li>Bring valid identification</li>
                        <li>Have your booking reference ready</li>
                        " . ($booking['payment_status'] === 'pending' ? "<li><strong>Complete your payment at the terminal</strong></li>" : "") . "
                    </ul>
                </div>
            </div>
        </body>
        </html>";
    }
    
    private function getPaymentConfirmationTemplate($booking) {
        return "
        <!DOCTYPE html>
        <html>
        <head>
            <meta charset='UTF-8'>
            <title>Payment Confirmed</title>
            <style>
                body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
                .container { max-width: 600px; margin: 0 auto; padding: 20px; }
                .header { background: #10b981; color: white; padding: 20px; text-align: center; }
                .content { padding: 20px; background: #f9f9f9; }
                .success-box { background: #d1fae5; border: 2px solid #10b981; padding: 20px; margin: 20px 0; border-radius: 8px; text-align: center; }
            </style>
        </head>
        <body>
            <div class='container'>
                <div class='header'>
                    <h1>Payment Confirmed</h1>
                </div>
                
                <div class='content'>
                    <p>Dear {$booking['user_name']},</p>
                    
                    <div class='success-box'>
                        <h2>✓ Payment Successful</h2>
                        <p>Your payment of " . formatCurrency($booking['amount_paid']) . " has been confirmed.</p>
                    </div>
                    
                    <p>Your booking <strong>{$booking['booking_reference']}</strong> is now fully paid and confirmed.</p>
                    
                    <p>We look forward to serving you on " . formatDate($booking['departure_time']) . ".</p>
                </div>
            </div>
        </body>
        </html>";
    }
    
    private function getCancellationTemplate($booking) {
        return "
        <!DOCTYPE html>
        <html>
        <head>
            <meta charset='UTF-8'>
            <title>Booking Cancelled</title>
            <style>
                body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
                .container { max-width: 600px; margin: 0 auto; padding: 20px; }
                .header { background: #ef4444; color: white; padding: 20px; text-align: center; }
                .content { padding: 20px; background: #f9f9f9; }
                .cancel-box { background: #fee2e2; border: 2px solid #ef4444; padding: 20px; margin: 20px 0; border-radius: 8px; text-align: center; }
            </style>
        </head>
        <body>
            <div class='container'>
                <div class='header'>
                    <h1>Booking Cancelled</h1>
                </div>
                
                <div class='content'>
                    <p>Dear {$booking['user_name']},</p>
                    
                    <div class='cancel-box'>
                        <h2>Booking Cancelled</h2>
                        <p>Your booking <strong>{$booking['booking_reference']}</strong> has been cancelled.</p>
                    </div>
                    
                    <p>If you paid for this booking, a refund will be processed within 3-5 business days.</p>
                    
                    <p>We're sorry for any inconvenience caused. Please feel free to book another trip with us.</p>
                </div>
            </div>
        </body>
        </html>";
    }
}

// Helper functions for email sending
function sendBookingConfirmation($booking) {
    $emailService = new EmailService();
    return $emailService->sendBookingConfirmation($booking);
}

function sendBookingReminder($booking) {
    $emailService = new EmailService();
    return $emailService->sendBookingReminder($booking);
}

function sendPaymentConfirmation($booking) {
    $emailService = new EmailService();
    return $emailService->sendPaymentConfirmation($booking);
}

function sendCancellationNotice($booking) {
    $emailService = new EmailService();
    return $emailService->sendCancellationNotice($booking);
}
?>