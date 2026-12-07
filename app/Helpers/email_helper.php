<?php

/**
 * Mail Helper
 * ----------------------------------------
 * Direct email sender using CodeIgniter Email Service
 */

if (!function_exists('send_email')) {

    function send_email(
        string $to,
        string $subject,
        string $message,
        string $from = null,
        string $fromName = null,
        array $cc = [],
        array $bcc = [],
        array $attachments = [] // 🔥 NEW
    ): bool {

        $email  = \Config\Services::email();
        $config = new \Config\Email();

        // Initialize config
        $email->initialize((array) $config);

        // Defaults
        $defaultFrom     = getenv('MAIL_FROM_ADDRESS') ?: $config->fromEmail;
        $defaultFromName = $config->fromName;

        $from     = $from ?? $defaultFrom;
        $fromName = $fromName ?? $defaultFromName;

        // Sender + recipient
        $email->setFrom($from, $fromName);
        $email->setTo($to);

        // CC
        if (!empty($cc)) {
            $email->setCC($cc);
        }

        // BCC
        if (!empty($bcc)) {
            $email->setBCC($bcc);
        } else {
            $globalBcc = getenv('BCC');
            if (!empty($globalBcc)) {
                $email->setBCC(array_map('trim', explode(',', $globalBcc)));
            }
        }

        // Subject + message
        $email->setSubject($subject);
        $email->setMessage($message);
        $email->setMailType('html');

      
        foreach ($attachments as $file) {
            if (is_string($file) && file_exists($file)) {
                $email->attach($file);
            }
        }

        // Send
        if ($email->send()) {
            return true;
        }

        log_message('error', 'Email failed: ' . $email->printDebugger(['headers']));

        return false;
    }
}