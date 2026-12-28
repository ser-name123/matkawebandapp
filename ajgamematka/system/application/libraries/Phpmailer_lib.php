<?php
defined('BASEPATH') OR exit('No direct script access allowed');

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

class Phpmailer_lib
{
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
        try {
            $mail = $this->load();

            $smtpUser = getenv('SMTP_USER') ?: 'matkakrishna94@gmail.com';
            $smtpPass = getenv('SMTP_PASS') ?: 'edlxhiapmqebaibr';

            $mail->isSMTP();
            $mail->Host       = getenv('SMTP_HOST') ?: 'smtp.gmail.com';
            $mail->SMTPAuth   = true;
            $mail->Username   = $smtpUser;
            $mail->Password   = $smtpPass;
            $mail->SMTPSecure = 'tls';
            $mail->Port       = (int)(getenv('SMTP_PORT') ?: 587);
            $mail->Timeout    = 15;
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

            $mail->Body    = $html;
            $mail->AltBody = strip_tags(str_replace(array('<br>', '<br/>', '<br />', '</p>'), "\n", $message));

            $mail->send();
            return true;
        } catch (Exception $e) {
            log_message('error', 'PHPMailer Error: ' . $e->getMessage());
            return false;
        }
    }
}
