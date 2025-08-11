<?php

namespace Utils;

use PHPMailer\PHPMailer\PHPMailer;

use PHPMailer\PHPMailer\Exception;

use PHPMailer\PHPMailer\SMTP;
use App\EnvConfig;
// use \Exception;


class EmailService {

    private $mailer;
    private $recipientEmail;
    private $recipientName;



    

    public function __construct() {
        EnvConfig::setUp();
        // Fixed recipient configuration

        //$this->recipientEmail = 'contact@giorecrutement.com'; // Replace with your fixed recipient email

        $this->recipientName = 'jam solutions'; // Replace with recipient name

        $this->recipientEmail = $_ENV['RECEPTION_EMAIL'];

        // Initialize PHPMailer

        $this->mailer = new PHPMailer(true);

        

        // Server settings

        $this->mailer->isSMTP();

        $this->mailer->Host = $_ENV['SMTP_HOST']; // Replace with your SMTP host
        
        $this->mailer->CharSet = 'UTF-8';
        $this->mailer->Encoding = 'base64';

        $this->mailer->SMTPAuth = true;

        $this->mailer->Username = $_ENV['RECEPTION_EMAIL']; // Replace with your email

        $this->mailer->Password = $_ENV['SMTP_PASSWORD']; // Replace with your email password

        $this->mailer->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS; // or PHPMailer::ENCRYPTION_SMTPS

        $this->mailer->Port = 587; // Replace with your SMTP port (usually 587 for TLS, 465 for SSL)
        // Default sender settings

        $this->mailer->setFrom('zegganeidir540@gmail.com', 'jam solutions'); // Replace with sender details

    }

    

    /**

     * Send email to the fixed recipient

     * 

     * @param string $subject Email subject

     * @param string $body Email body (can be HTML)

     * @param array $attachments Optional array of file paths to attach

     * @return array Status of the email sending operation

     */
  
    public function sendTo($email, $subject, $firstName, $resetLink) {
        try {
            // Clear any previous recipients and attachments
            $this->mailer->clearAllRecipients();
            $this->mailer->clearAttachments();
    
            // Set recipient
            $this->mailer->addAddress($email, $firstName);
    
            // Render the email content with inline HTML template
            $htmlContent = <<<HTML
                <!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Réinitialisation du mot de passe</title>
</head>
<body style="margin: 0; padding: 0; font-family: Arial, sans-serif; background-color: #f9f9f9; color: #333;">
  <table role="presentation" style="width: 100%; border-collapse: collapse; background-color: #f9f9f9;">
    <tr>
      <td align="center" style="padding: 40px 20px;">
        <table role="presentation" style="width: 100%; max-width: 600px; background-color: #fff; border-radius: 10px; padding: 30px; box-shadow: 0 2px 10px rgba(0,0,0,0.05);">
          <tr>
            <td align="center" style="padding-bottom: 20px;">
              <h2 style="margin: 0; color: #222;">Réinitialiser votre mot de passe</h2>
              <p style="margin: 10px 0 0; font-size: 16px;">Nous avons reçu une demande de réinitialisation de votre mot de passe</p>
            </td>
          </tr>
          <tr>
            <td align="center" style="padding: 30px 0;">
              <a href="{$resetLink}" style="display: inline-block; padding: 12px 24px; background-color: #4A90E2; color: #fff; text-decoration: none; font-size: 16px; border-radius: 6px;">
               Réinitialiser votre mot de passe
              </a>
            </td>
          </tr>
          <tr>
            <td style="font-size: 14px; color: #666; text-align: center;">
              Si vous n’avez pas demandé cela, vous pouvez ignorer cet e-mail en toute sécurité.
              <br><br>
              Ce lien expirera dans 15 minutes.
            </td>
          </tr>
          <tr>
            <td style="padding-top: 30px; font-size: 12px; color: #999; text-align: center;">
              © {{2025}} Numilex. Tous droits réservés.
            </td>
          </tr>
        </table>
      </td>
    </tr>
  </table>
</body>
</html>
HTML;

    
            // Email content
            $this->mailer->isHTML(true);
            $this->mailer->Subject = $subject;
            $this->mailer->Body = $htmlContent; // Set the dynamic content as the email body
            $this->mailer->AltBody = strip_tags($htmlContent); // Set the plain text version of the email
            
            // Send the email
            $this->mailer->send();
            return true;
        } catch (Exception $e) {
            throw $e;
        }
    }
    
    public function sendEmail($subject, $body, $attachments = []) {

        try {

            // Reset all recipients and attachments

            $this->mailer->clearAllRecipients();

            $this->mailer->clearAttachments();

            

            // Set recipient

            $this->mailer->addAddress($this->recipientEmail, $this->recipientName);

            

            // Email content

            $this->mailer->isHTML(true);

            $this->mailer->Subject = $subject;

            $this->mailer->Body = $body;

            $this->mailer->AltBody = strip_tags($body); // Plain text version of email

            

            // Add attachments if any

            foreach ($attachments as $attachment) {

                if (file_exists($attachment)) {

                    $this->mailer->addAttachment($attachment);

                }

            }

            

            // Send email

            $this->mailer->send();



            return true;

        } catch (Exception $e) {

            throw $e;

        }

    }
    public function sendFirstPasswordSet($email, $firstName, $resetLink) {
      try {
          // Clear any previous recipients and attachments
          $this->mailer->clearAllRecipients();
          $this->mailer->clearAttachments();
  
          // Set recipient
          $this->mailer->addAddress($email, $firstName);
  
          // Render the email content with inline HTML template
          $htmlContent = <<<HTML
              <!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<title>Réinitialisation du mot de passe</title>
</head>
<body style="margin: 0; padding: 0; font-family: Arial, sans-serif; background-color: #f9f9f9; color: #333;">
<table role="presentation" style="width: 100%; border-collapse: collapse; background-color: #f9f9f9;">
  <tr>
    <td align="center" style="padding: 40px 20px;">
      <table role="presentation" style="width: 100%; max-width: 600px; background-color: #fff; border-radius: 10px; padding: 30px; box-shadow: 0 2px 10px rgba(0,0,0,0.05);">
        <tr>
          <td align="center" style="padding-bottom: 20px;">
            <h2 style="margin: 0; color: #222;">Définissez votre mot de passe</h2>
            <p style="margin: 10px 0 0; font-size: 16px;">Un compte a été créé pour votre adresse e-mail</p>
          </td>
        </tr>
        <tr>
          <td align="center" style="padding: 30px 0;">
            <a href="{$resetLink}" style="display: inline-block; padding: 12px 24px; background-color: #4A90E2; color: #fff; text-decoration: none; font-size: 16px; border-radius: 6px;">
              Définir le mot de passe
            </a>
          </td>
        </tr>
        <tr>
          <td style="font-size: 14px; color: #666; text-align: center;">
  
            <br><br>
            Ce lien expirera dans 15 minutes.
          </td>
        </tr>
        <tr>
          <td style="padding-top: 30px; font-size: 12px; color: #999; text-align: center;">
            © {{2025}} Numilex. Tous droits réservés.
          </td>
        </tr>
      </table>
    </td>
  </tr>
</table>
</body>
</html>
HTML;

  
          // Email content
          $this->mailer->isHTML(true);
          $this->mailer->Subject = 'Compte créé - Définissez votre mot de passe';
          $this->mailer->Body = $htmlContent; // Set the dynamic content as the email body
          $this->mailer->AltBody = strip_tags($htmlContent); // Set the plain text version of the email
          
          // Send the email
          $this->mailer->send();
          return true;
      } catch (Exception $e) {
          throw $e;
      }
  }

  public function sendWithAttachment($to, $subject, $body, $filePath, $fileName) {
    $mail = $this->getMailer();
    $mail->addAddress($to);
    $mail->Subject = $subject;
    $mail->Body = $body;
    $mail->addAttachment($filePath, $fileName);
    $mail->send();
  }
private function getMailer(): PHPMailer {
        $mail = new PHPMailer(true);

        // Server settings
        $mail->isSMTP();
        $mail->Host       = $_ENV['SMTP_HOST'];
        $mail->SMTPAuth   = true;
        $mail->Username   = $_ENV['SMTP_USERNAME'];
        $mail->Password   = $_ENV['SMTP_PASSWORD'];
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS; // Or ENCRYPTION_SMTPS
        $mail->Port       = $_ENV['SMTP_PORT'];

        // Sender info
        $mail->setFrom($_ENV['MAIL_FROM_ADDRESS'], $_ENV['MAIL_FROM_NAME']);
        $mail->isHTML(false); // Plain text for now

        return $mail;
    }

}