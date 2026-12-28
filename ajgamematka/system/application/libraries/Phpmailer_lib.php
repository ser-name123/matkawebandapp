<?php
defined('BASEPATH') OR exit('No direct script access allowed');

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

class Phpmailer_lib
{
    public $lastError = '';

    public function __construct()
    {
    }

    public function load()
    {
        require_once APPPATH . 'third_party/phpmailer/src/Exception.php';
        require_once APPPATH . 'third_party/phpmailer/src/PHPMailer.php';
        require_once APPPATH . 'third_party/phpmailer/src/SMTP.php';

        return new PHPMailer(true);
    }

    public function sendMail($to, $subject, $message)
    {
        $this->lastError = '';
        $html = '<!DOCTYPE html>
<html>
<head><meta charset="UTF-8"><title>' . htmlspecialchars($subject) . '</title></head>
<body style="margin:0;padding:20px;background-color:#F0F5FA;font-family:Arial,Helvetica,sans-serif;">
  <table width="100%" cellpadding="0" cellspacing="0" border="0">
    <tr>
      <td align="center">
        <table width="520" cellpadding="0" cellspacing="0" border="0" style="background:#ffffff;border-radius:12px;overflow:hidden;border:1px solid #E2E8F0;">
          <tr>
            <td style="background:#081829;padding:22px 24px;text-align:center;border-bottom:3px solid #D4AF37;">
              <h2 style="margin:0;color:#F5C542;font-size:20px;letter-spacing:0.6px;">KRISHNA ONLINE MATKA</h2>
              <p style="margin:4px 0 0;color:#CBD5E1;font-size:12px;">Admin Security Verification</p>
            </td>
          </tr>
          <tr>
            <td style="padding:28px 26px;color:#1E293B;font-size:15px;line-height:1.6;">
              ' . $message . '
            </td>
          </tr>
          <tr>
            <td style="background:#F8FAFC;padding:14px 24px;text-align:center;color:#64748B;font-size:12px;border-top:1px solid #E2E8F0;">
              &copy; ' . date('Y') . ' Krishna Online Matka. Do not share this OTP with anyone.
            </td>
          </tr>
        </table>
      </td>
    </tr>
  </table>
</body>
</html>';

        // 1. Primary: HTTPS Google Apps Script relay (port 443 — works on Render/cloud hosts where SMTP is blocked)
        $webhookUrl = getenv('EMAIL_WEBHOOK_URL') ?: 'https://script.google.com/macros/s/AKfycbzj9mhWh0NsscMC5m2GwZBikqv2kjZaWJf1AQ7cXjpaq9rKkWRUzwH_Xb7chpXluxI/exec';
        if (!empty($webhookUrl)) {
            $ch = curl_init($webhookUrl);
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
            curl_setopt($ch, CURLOPT_TIMEOUT, 20);
            curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: application/json'));
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode(array(
                'secret'  => 'km_otp_9x4k2m7p',
                'to'      => $to,
                'subject' => $subject,
                'html'    => $html
            )));
            $resp = curl_exec($ch);
            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            $curlErr = curl_error($ch);
            curl_close($ch);

            if (!$curlErr && $httpCode >= 200 && $httpCode < 300) {
                $decoded = json_decode($resp, true);
                if (is_array($decoded) && !empty($decoded['ok'])) {
                    return true;
                }
            }
            $this->lastError = 'HTTPS Mailer (' . $httpCode . '): ' . ($curlErr ?: substr((string)$resp, 0, 120));
            log_message('error', 'PHPMailer HTTPS relay error: ' . $this->lastError);
        }

        // 2. Fallback: Direct Gmail SMTP (for local XAMPP)
        $smtpUser = getenv('SMTP_USER') ?: 'matkakrishna94@gmail.com';
        $smtpPass = getenv('SMTP_PASS') ?: 'edlxhiapmqebaibr';
        $smtpHost = getenv('SMTP_HOST') ?: 'smtp.gmail.com';
        $attempts = array(
            array('port' => 465, 'secure' => 'ssl'),
            array('port' => 587, 'secure' => 'tls')
        );
        $altBody = strip_tags(str_replace(array('<br>', '<br/>', '<br />', '</p>'), "\n", $message));

        foreach ($attempts as $cfg) {
            try {
                $mail = $this->load();
                $mail->isSMTP();
                $mail->Host       = $smtpHost;
                $mail->SMTPAuth   = true;
                $mail->Username   = $smtpUser;
                $mail->Password   = $smtpPass;
                $mail->SMTPSecure = $cfg['secure'];
                $mail->Port       = $cfg['port'];
                $mail->Timeout    = 10;
                $mail->SMTPOptions = array(
                    'ssl' => array(
                        'verify_peer'       => false,
                        'verify_peer_name'  => false,
                        'allow_self_signed' => true
                    )
                );

                $mail->setFrom($smtpUser, 'Krishna Online Matka Admin');
                $mail->addReplyTo($smtpUser, 'Krishna Online Matka Admin');
                $mail->addAddress($to);

                $mail->Subject = $subject;
                $mail->isHTML(true);
                $mail->CharSet = 'UTF-8';
                $mail->Body    = $html;
                $mail->AltBody = $altBody;

                $mail->send();
                return true;
            } catch (Exception $e) {
                $this->lastError = 'Port ' . $cfg['port'] . ': ' . $e->getMessage();
                log_message('error', 'PHPMailer Error (' . $cfg['port'] . '): ' . $e->getMessage());
            }
        }

        return false;
    }
}
