<?php
/**
 * GAMS - Mailer (PHPMailer wrapper)
 * Handles all 17+ email triggers using PHPMailer SMTP.
 * Falls back to mail() if PHPMailer is not installed.
 */

class Mailer {
    private array $config;

    public function __construct() {
        $appConfig = require GAMS_ROOT . '/config/app.php';
        $this->config = $appConfig['smtp'];
    }

    /**
     * Send an email using PHPMailer if available, else native mail().
     */
    public function send(string $to, string $subject, string $body): bool {
        // Try PHPMailer (loaded via Composer in index.php)
        if (class_exists('PHPMailer\\PHPMailer\\PHPMailer')) {
            return $this->sendWithPHPMailer($to, $subject, $body);
        }

        // Fallback: log to file (dev mode)
        return $this->logEmail($to, $subject, $body);
    }

    private function sendWithPHPMailer(string $to, string $subject, string $body): bool {
        try {
            $mail = new \PHPMailer\PHPMailer\PHPMailer(true);
            $mail->isSMTP();
            $mail->Host       = $this->config['host'];
            $mail->SMTPAuth   = true;
            $mail->Username   = $this->config['username'];
            $mail->Password   = $this->config['password'];
            $mail->SMTPSecure = $this->config['encryption'];
            $mail->Port       = $this->config['port'];
            $mail->setFrom($this->config['from_email'], $this->config['from_name']);
            $mail->addReplyTo($this->config['from_email'], $this->config['from_name']);
            $mail->addAddress($to);
            $mail->isHTML(true);
            $mail->CharSet = 'UTF-8';
            
            // Set Return-Path (envelope sender) for SPF validation
            $mail->Sender = $this->config['from_email'];
            
            // Generate professional Message-ID using the app domain
            $appUrl = $this->getAppUrl();
            $host = parse_url($appUrl, PHP_URL_HOST);
            if ($host && $host !== 'localhost' && filter_var($host, FILTER_VALIDATE_DOMAIN, FILTER_FLAG_HOSTNAME)) {
                $mail->Hostname = $host;
            } else {
                $mail->Hostname = 'gmail.com';
            }
            
            // Set standard automated transactional headers
            $mail->addCustomHeader('Auto-Submitted', 'auto-generated');
            $mail->addCustomHeader('X-Auto-Response-Suppress', 'All');
            
            $mail->Subject = $subject;
            $mail->Body    = $this->wrapInTemplate($subject, $body);
            
            // Format a clean plain text body alternative for spam filter compliance
            $plainText = preg_replace('/<br\s*\/?>/i', "\n", $body);
            $plainText = preg_replace('/<\/p>/i', "\n\n", $plainText);
            $plainText = preg_replace('/<\/h[1-6]>/i', "\n\n", $plainText);
            $plainText = strip_tags($plainText);
            $plainText = html_entity_decode($plainText, ENT_QUOTES | ENT_HTML5, 'UTF-8');
            $mail->AltBody = trim($plainText);
            
            $mail->send();
            return true;
        } catch (\Exception $e) {
            error_log("GAMS Mailer Error: " . $e->getMessage());
            return $this->logEmail($to, $subject, $body);
        }
    }

    /** Log email to file when SMTP isn't configured (dev mode) */
    private function logEmail(string $to, string $subject, string $body): bool {
        $logDir = GAMS_ROOT . '/logs';
        if (!is_dir($logDir)) mkdir($logDir, 0755, true);
        
        $plainText = preg_replace('/<br\s*\/?>/i', "\n", $body);
        $plainText = preg_replace('/<\/p>/i', "\n\n", $plainText);
        $plainText = preg_replace('/<\/h[1-6]>/i', "\n\n", $plainText);
        $plainText = strip_tags($plainText);
        $plainText = html_entity_decode($plainText, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        
        $entry = sprintf(
            "[%s]\nTO: %s\nSUBJECT: %s\nBODY:\n%s\n%s\n",
            date('Y-m-d H:i:s'), $to, $subject, trim($plainText),
            str_repeat('-', 60)
        );
        file_put_contents($logDir . '/emails.log', $entry, FILE_APPEND);
        return true;
    }

    /** Wrap email body in a nice HTML template */
    private function wrapInTemplate(string $subject, string $body): string {
        return '<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>' . htmlspecialchars($subject) . '</title>
</head>
<body style="margin:0;padding:0;background-color:#f4f7f6;font-family:Arial,sans-serif;-webkit-font-smoothing:antialiased;">
    <div style="max-width:600px;margin:32px auto;background-color:#ffffff;border-radius:12px;overflow:hidden;box-shadow:0 2px 12px rgba(0,0,0,0.08);">
        <div style="background:linear-gradient(135deg,#16a34a,#15803d);padding:28px 32px;text-align:center;">
            <h1 style="color:#ffffff;margin:0;font-size:22px;font-weight:700;letter-spacing:0.5px;">GAMS</h1>
            <p style="color:rgba(255,255,255,0.85);margin:4px 0 0;font-size:13px;">Gondar Agricultural Marketplace System</p>
        </div>
        <div style="padding:32px;color:#374151;font-size:16px;line-height:1.6;">
            ' . $body . '
        </div>
        <div style="padding:24px 32px;background-color:#f9fafb;text-align:center;border-top:1px solid #e5e7eb;">
            <p style="margin:0;color:#6b7280;font-size:12px;line-height:1.5;">&copy; ' . date('Y') . ' GAMS. Central Gondar Zone Agriculture Office, Gondar, Ethiopia.</p>
            <p style="margin:8px 0 0;color:#9ca3af;font-size:11px;line-height:1.4;">You received this because you have an account on GAMS. If you wish to stop receiving these, please update your notifications in your profile settings.</p>
        </div>
    </div>
</body>
</html>';
    }

    // ========================================
    // Specific email trigger methods
    // ========================================

    public function sendOTP(string $to, string $code): bool {
        $body = '<h2 style="color:#111827;">Email Verification</h2>
        <p style="color:#4b5563;">Thank you for using GAMS. To complete your secure sign-in or registration, please use the following one-time password (OTP):</p>
        <div style="text-align:center;margin:32px 0;">
            <span style="display:inline-block;background:#f0fdf4;border:2px solid #16a34a;border-radius:12px;padding:20px 40px;font-size:36px;font-weight:700;letter-spacing:10px;color:#16a34a;box-shadow:inset 0 1px 2px rgba(0,0,0,0.05);">' . $code . '</span>
        </div>
        <p style="color:#4b5563;font-size:14px;margin-bottom:20px;">This code is valid for <strong>10 minutes</strong>. For your security, do not share this code with anyone.</p>
        <p style="color:#9ca3af;font-size:12px;border-top:1px solid #f3f4f6;padding-top:16px;">If you did not request this verification code, it is possible that someone else entered your email address by mistake. You can safely ignore this email.</p>';
        return $this->send($to, 'GAMS - Email Verification Code', $body);
    }

    public function sendTempPassword(string $to, string $name, string $tempPwd): bool {
        $body = '<h2 style="color:#111827;">Temporary Password</h2>
        <p>Hello <strong>' . htmlspecialchars($name) . '</strong>,</p>
        <p>Your temporary password is:</p>
        <div style="text-align:center;margin:20px 0;">
            <code style="background:#fef3c7;padding:12px 24px;border-radius:6px;font-size:20px;font-weight:700;color:#92400e;">' . htmlspecialchars($tempPwd) . '</code>
        </div>
        <p style="color:#dc2626;font-weight:600;">You must change this password immediately after logging in.</p>';
        return $this->send($to, 'GAMS - Temporary Password', $body);
    }

    public function sendStaffAccountCreated(string $to, string $name, string $tempPwd): bool {
        $body = '<h2 style="color:#111827;">Account Created</h2>
        <p>Hello <strong>' . htmlspecialchars($name) . '</strong>,</p>
        <p>Your GAMS staff account has been created. Use the credentials below to log in:</p>
        <div style="background:#f0fdf4;padding:16px;border-radius:8px;margin:16px 0;">
            <p style="margin:4px 0;"><strong>Email:</strong> ' . htmlspecialchars($to) . '</p>
            <p style="margin:4px 0;"><strong>Temporary Password:</strong> <code>' . htmlspecialchars($tempPwd) . '</code></p>
        </div>
        <p style="color:#dc2626;">You must change your password on first login, then upload your Agriculture Office ID.</p>';
        return $this->send($to, 'GAMS - Staff Account Created', $body);
    }

    public function sendFarmerApproved(string $to, string $name): bool {
        $body = '<h2 style="color:#16a34a;">Account Approved!</h2>
        <p>Hello <strong>' . htmlspecialchars($name) . '</strong>,</p>
        <p>Your farmer account has been verified and approved. You can now list products and start selling on GAMS.</p>
        <div style="text-align:center;margin:24px 0;">
            <a href="' . $this->getAppUrl() . '/login" style="background:#16a34a;color:#fff;padding:12px 32px;border-radius:8px;text-decoration:none;font-weight:600;">Go to Dashboard</a>
        </div>';
        return $this->send($to, 'GAMS - Account Approved', $body);
    }

    public function sendFarmerRejected(string $to, string $name, string $reason = ''): bool {
        $body = '<h2 style="color:#dc2626;">Account Not Approved</h2>
        <p>Hello <strong>' . htmlspecialchars($name) . '</strong>,</p>
        <p>Unfortunately, your farmer account verification was not approved.</p>'
        . ($reason ? '<p><strong>Reason:</strong> ' . htmlspecialchars($reason) . '</p>' : '')
        . '<p>Please update your documents and try again, or contact the Agriculture Office.</p>';
        return $this->send($to, 'GAMS - Verification Update', $body);
    }

    public function sendNewOrder(string $to, string $farmerName, string $orderNum, float $amount): bool {
        $body = '<h2 style="color:#111827;">New Order Received!</h2>
        <p>Hello <strong>' . htmlspecialchars($farmerName) . '</strong>,</p>
        <p>You have a new order <strong>#' . $orderNum . '</strong> worth <strong>' . number_format($amount, 2) . ' ETB</strong>.</p>
        <p>Please log in to confirm or manage this order.</p>';
        return $this->send($to, 'GAMS - New Order #' . $orderNum, $body);
    }

    public function sendOrderConfirmed(string $to, string $buyerName, string $orderNum): bool {
        $body = '<h2 style="color:#16a34a;">Order Confirmed</h2>
        <p>Hello <strong>' . htmlspecialchars($buyerName) . '</strong>,</p>
        <p>Your order <strong>#' . $orderNum . '</strong> has been confirmed by the farmer and is being processed.</p>';
        return $this->send($to, 'GAMS - Order Confirmed #' . $orderNum, $body);
    }

    public function sendOrderDelivered(string $to, string $buyerName, string $orderNum): bool {
        $body = '<h2 style="color:#2563eb;">Order Delivered</h2>
        <p>Hello <strong>' . htmlspecialchars($buyerName) . '</strong>,</p>
        <p>Your order <strong>#' . $orderNum . '</strong> has been marked as delivered. Please confirm receipt in your dashboard.</p>';
        return $this->send($to, 'GAMS - Order Delivered #' . $orderNum, $body);
    }

    public function sendDepositConfirmed(string $to, string $name, float $amount): bool {
        $body = '<h2 style="color:#16a34a;">Deposit Successful</h2>
        <p>Hello <strong>' . htmlspecialchars($name) . '</strong>,</p>
        <p>Your wallet has been credited with <strong>' . number_format($amount, 2) . ' ETB</strong>.</p>';
        return $this->send($to, 'GAMS - Deposit Confirmed', $body);
    }

    public function sendRefundUpdate(string $to, string $name, string $orderNum, string $status, string $reason = ""): bool {
        $color = $status === 'approved' ? '#16a34a' : '#dc2626';
        $body = '<h2 style="color:'.$color.';">Refund ' . ucfirst($status) . '</h2>
        <p>Hello <strong>' . htmlspecialchars($name) . '</strong>,</p>
        <p>Your refund request for Order <strong>#' . $orderNum . '</strong> has been <strong>' . $status . '</strong>.</p>';
        if ($reason) {
            $body .= '<p><strong>Notes:</strong> ' . htmlspecialchars($reason) . '</p>';
        }
        return $this->send($to, 'GAMS - Refund ' . ucfirst($status) . ' (Order #' . $orderNum . ')', $body);
    }

    public function sendWithdrawalProcessed(string $to, string $name, float $amount, float $fee): bool {
        $body = '<h2 style="color:#111827;">Withdrawal Processed</h2>
        <p>Hello <strong>' . htmlspecialchars($name) . '</strong>,</p>
        <p>Your withdrawal of <strong>' . number_format($amount, 2) . ' ETB</strong> (fee: ' . number_format($fee, 2) . ' ETB) has been processed.</p>';
        return $this->send($to, 'GAMS - Withdrawal Processed', $body);
    }

    public function sendPasswordChanged(string $to, string $name): bool {
        $body = '<h2>Password Changed</h2>
        <p>Hello <strong>' . htmlspecialchars($name) . '</strong>,</p>
        <p>Your password was successfully changed. If you did not make this change, contact support immediately.</p>';
        return $this->send($to, 'GAMS - Password Changed', $body);
    }

    private function getAppUrl(): string {
        $cfg = require GAMS_ROOT . '/config/app.php';
        return $cfg['app_url'];
    }
}
