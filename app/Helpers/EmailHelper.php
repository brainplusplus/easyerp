<?php

namespace App\Helpers;

use ByJG\JinjaPhp\Undefined\DebugUndefined;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use Modules\Email\Models\EmailOutgoingServer;
use Modules\Email\Models\EmailMessage;
use Symfony\Component\Mailer\Transport;
use Symfony\Component\Mailer\Mailer;
use Symfony\Component\Mime\Email;
use ByJG\JinjaPhp\Template;

class EmailHelper
{
    public static function sendEmail(
        $messageable = null, $typeable = null,
        $template = null, $subject = "", $content = "",
        $from = null, $to = "", $data = [], $cc = null,
        $bcc = null, $replyTo = null, $attachments = [],
        $moduleName = 'Recruitment', $modelName = "RecApplication",
        $tableName = "rec_applications",
    )
    {
        // Retrieve outgoing server configuration (either custom or fallback to .env)
        $dsn = "";
        $server = null;
        $isServerFromDb = false;
        try {
            if ($typeable) {
                $server = $typeable;
                $server->smtp_pass = CryptoHelper::decrypt($server->smtp_pass);
                if ($server) $isServerFromDb = true;
            }
            if (!$server) {
                $server = new \stdClass();
                $server->smtp_host = env('MAIL_HOST', 'smtp.mailketing.id');
                $server->smtp_port = env('MAIL_PORT', 587);
                $server->smtp_user = env('MAIL_USERNAME');
                $server->smtp_pass = env('MAIL_PASSWORD');
                $server->smtp_encryption = env('MAIL_ENCRYPTION', 'tls');
            }
            // Make sure serverConfig is an object, and access its properties correctly
            $host = $server->smtp_host ?? env('MAIL_HOST');
            $port = $server->smtp_port ?? env('MAIL_PORT', 587);
            $username = $server->smtp_user ?? env('MAIL_USERNAME');
            $password = $server->smtp_pass ?? env('MAIL_PASSWORD');
            $encryption = $server->smtp_encryption ?? env('MAIL_ENCRYPTION', 'tls');
            $fromAddress = $from ?? env('MAIL_FROM_ADDRESS');

            // Create Symfony Mailer Transport using SMTP settings
            if ($encryption == 'tls') {
                $dsn = sprintf('smtp://%s:%s@%s:%d?encryption=tls', $username, $password, $host, $port);
            } else {
                $dsn = sprintf('smtp://%s:%s@%s:%d', $username, $password, $host, $port);
            }
            $transport = Transport::fromDsn($dsn);
            $mailer = new Mailer($transport);

            // Prepare the email content
            $subject = StringHelper::renderStringTemplate($subject, $data);
            $content = StringHelper::renderStringTemplate($content, $data);

            // Create the email message
            $email = (new Email())
                ->from($fromAddress)
                ->to($to)
                ->subject($subject)
                ->html($content);

            // Add CC if available
            if (!empty($cc)) {
//                dd($cc);
//                $email->cc($cc);
                $email->addCc($cc);
            }

            // Add BCC if available
            if (!empty($bcc)) {
                $email->bcc($bcc);
            }

            // Add Reply-To if available
            if (!empty($replyTo)) {
                $email->replyTo($replyTo);
            }

            // Add attachments if available
            if (!empty($attachments)) {
                foreach ($attachments as $attachment) {
                    $email->attachFromPath($attachment['file_path'], $attachment['file_name'], $attachment['mime_type']);
                }
            }
            $messageId = $email->generateMessageId();
            $messageHeaders = $email->getPreparedHeaders()->toArray();

            $dataEmail = [
                'template_id' => $template ? $template->id : null,
//            'template_row' => $template ? json_encode($template->toArrayJson()) : null,
                'subject' => $subject,
                'email_from' => $fromAddress,
                'email_to' => $to,
                'email_cc' => $cc,
                'email_reply_to' => $replyTo,
                'content' => $content,
                'is_auto_delete' => true,
                'is_notification' => false,
                'message_type' => 'email',
                'typeable_id' => $typeable ? $typeable->id : null,
                'typeable_type' => $typeable ? get_class($typeable) : null,
                'messageable_id' => $messageable ? $messageable->id : null,
                'messageable_type' => $messageable ? get_class($messageable) : null,
                'message_id' => $messageId,
                'headers' => json_encode($messageHeaders),
                'outgoing_server_id' => $typeable ? $typeable->id : null,
                'outgoing_server_row' => $isServerFromDb ? json_encode($server->toArrayJson()) : null,
                'message_attachments' => empty($attachments) ? null : json_encode($attachments),
                'failure_reasons' => null,
                'module_name' => $moduleName,
                'model_name' => $modelName,
                'table_name' => $tableName,
                'model' => null,
                'status' => 'sent',
            ];
            // Send the email using the Symfony Mailer instance

//            var_dump($dataEmail);
            $mailer->send($email);

            // Log the sent email
            EmailMessage::create($dataEmail);
            Log::info('Email sent successfully');

            return true;  // Return true if email is sent successfully
        } catch (\Throwable $e) {
            Log::error('Email sending failed '.$dsn.': ' . $e->getMessage());
            $dataEmail['failure_reasons'] = $e->getMessage();
            $dataEmail['status'] = 'failed';
            EmailMessage::create($dataEmail);
            return false;  // Return false if there was an error
        }
    }
    
    public static function generateGmailDotTrickVariations(string $email, int $limit = 0): array
    {
        [$username, $domain] = explode('@', $email);

        if (strtolower($domain) !== 'gmail.com') {
            //throw new InvalidArgumentException("Hanya mendukung email dengan domain gmail.com");
        }

        $results = [];
        $username = str_replace('.', '', $username); // Hapus titik asli dulu
        $length = strlen($username);

        $max = 1 << ($length - 1); // Total kombinasi = 2^(n-1)
        for ($i = 0; $i < $max; $i++) {
            $result = $username[0];
            for ($j = 1; $j < $length; $j++) {
                if ($i & (1 << ($j - 1))) {
                    $result .= '.';
                }
                $result .= $username[$j];
            }
            $results[] = $result . '@gmail.com';

            if ($limit > 0 && count($results) >= $limit) {
                break;
            }
        }

        return $results;
    }

}
