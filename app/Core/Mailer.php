<?php
namespace App\Core;

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

class Mailer
{
    /**
     * Verstuur email via SMTP
     * 
     * @param string $to Ontvanger email adres
     * @param string $subject Email onderwerp
     * @param string $htmlBody HTML versie van de email
     * @param string|null $plainBody Plain text versie (automatisch gegenereerd indien null)
     * @return bool True als email succesvol verstuurd
     */
    public static function send(string $to, string $subject, string $htmlBody, string $plainBody = null): bool
    {
        $mail = new PHPMailer(true);
        
        try {
            // Server instellingen
            $mail->isSMTP();
            $mail->Host = self::getEnv('MAIL_HOST', 'metricsdynamics.com');
            $mail->SMTPAuth = true;
            $mail->Username = self::getEnv('MAIL_USERNAME', 'no-reply@metricsdynamics.com');
            $mail->Password = self::getEnv('MAIL_PASSWORD');
            
            if (empty($mail->Password)) {
                throw new Exception('MAIL_PASSWORD is niet ingesteld');
            }
            
            $encryption = self::getEnv('MAIL_ENCRYPTION', 'ssl');
            $mail->SMTPSecure = ($encryption === 'ssl') ? PHPMailer::ENCRYPTION_SMTPS : PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port = self::getEnv('MAIL_PORT', 465);
            
            // SSL Certificate fix
            $mail->SMTPOptions = [
                'ssl' => [
                    'verify_peer' => false,
                    'verify_peer_name' => false,
                    'allow_self_signed' => true
                ]
            ];
            
            // Afzender
            $fromAddress = self::getEnv('MAIL_FROM_ADDRESS', 'no-reply@metricsdynamics.com');
            $fromName = self::getEnv('MAIL_FROM_NAME', 'Metrics Dynamics');
            $mail->setFrom($fromAddress, $fromName);
            $mail->addReplyTo($fromAddress, $fromName);
            
            // Ontvanger
            $mail->addAddress($to);
            
            // Inhoud
            $mail->isHTML(true);
            $mail->CharSet = 'UTF-8';
            $mail->Subject = $subject;
            $mail->Body = $htmlBody;
            $mail->AltBody = $plainBody ?: strip_tags($htmlBody);
            
            // Verstuur
            $mail->send();
            
            return true;
            
        } catch (Exception $e) {
            // Log alleen in productie voor debugging indien nodig
            if (self::getEnv('APP_DEBUG') === 'true') {
                error_log("Mail error: {$e->getMessage()}");
            }
            
            return false;
        }
    }
    
    /**
     * Haal environment variabele op uit meerdere bronnen
     * 
     * @param string $key Environment variabele naam
     * @param mixed $default Default waarde indien niet gevonden
     * @return mixed
     */
    private static function getEnv(string $key, $default = null)
    {
        // Probeer $_SERVER eerst (werkt beter op Windows)
        if (isset($_SERVER[$key]) && $_SERVER[$key] !== '') {
            return $_SERVER[$key];
        }
        
        // Dan $_ENV
        if (isset($_ENV[$key]) && $_ENV[$key] !== '') {
            return $_ENV[$key];
        }
        
        // Dan getenv()
        $value = getenv($key);
        if ($value !== false && $value !== '') {
            return $value;
        }
        
        return $default;
    }
}