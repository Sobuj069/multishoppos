<?php

namespace App\Services;

use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class RegistrationMailService
{
    private const LOGO_PLACEHOLDER = '__EMAIL_LOGO_SRC__';

    /**
     * Resolve the best local PNG/JPG logo file path for inline CID embedding inside emails.
     */
    protected static function resolveLogoFilePath(): ?string
    {
        $candidates = [];

        try {
            if (function_exists('get_setting')) {
                $sysLogo = trim((string) get_setting('system_logo'));
                if ($sysLogo !== '') {
                    $candidates[] = public_path('uploads/logo/' . ltrim($sysLogo, '/'));
                }
            }
        } catch (\Throwable $e) {
        }

        $candidates[] = public_path('backend/images/pwa-icon-192-v3.png');
        $candidates[] = public_path('uploads/logo/default_logo.png');
        $candidates[] = public_path('backend/images/logo.png');

        foreach ($candidates as $path) {
            if (is_string($path) && is_file($path) && is_readable($path) && filesize($path) > 0 && filesize($path) < 1048576) {
                $ext = strtolower(pathinfo($path, PATHINFO_EXTENSION));
                if (in_array($ext, ['png', 'jpg', 'jpeg', 'gif'], true)) {
                    return $path;
                }
            }
        }

        return null;
    }

    /**
     * Build a reliable public HTTPS URL fallback for raw PHP mail() only.
     */
    protected static function resolveLogoFallbackUrl(): string
    {
        $base = rtrim((string) config('app.url', 'https://demopos.smcloudit.top'), '/');
        if (str_starts_with($base, 'http://localhost') || str_starts_with($base, 'http://127.0.0.1')) {
            $base = 'https://demopos.smcloudit.top';
        }
        return $base . '/backend/images/pwa-icon-192-v3.png';
    }

    /**
     * Determine best server sender email matching domain SPF
     */
    protected static function getServerFromEmail(): string
    {
        $host = $_SERVER['HTTP_HOST'] ?? parse_url((string) config('app.url'), PHP_URL_HOST) ?: 'smcloudit.top';
        $host = preg_replace('/:\d+$/', '', (string) $host);
        $parts = explode('.', $host);
        $domain = count($parts) >= 2 ? implode('.', array_slice($parts, -2)) : $host;
        if (!filter_var('test@' . $domain, FILTER_VALIDATE_EMAIL)) {
            $domain = 'smcloudit.top';
        }
        return 'noreply@' . $domain;
    }

    /**
     * Build a clean plain-text alternative from HTML so emails are multipart/alternative (reduces spam score drastically).
     */
    protected static function htmlToPlainText(string $html): string
    {
        $text = preg_replace('/<style\b[^>]*>.*?<\/style>/is', '', $html);
        $text = preg_replace('/<title\b[^>]*>.*?<\/title>/is', '', (string) $text);
        $text = preg_replace('/<br\s*\/?>/i', "\n", (string) $text);
        $text = preg_replace('/<\/(p|div|h1|h2|h3|tr|hr)>/i', "\n", (string) $text);
        $text = strip_tags((string) $text);
        $text = html_entity_decode($text, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $text = preg_replace("/[ \t]+/", ' ', $text);
        $text = preg_replace("/\n\s+\n/", "\n\n", (string) $text);
        return trim((string) $text);
    }

    /**
     * Build logo header HTML block using the CID placeholder.
     */
    protected static function buildLogoHtml(string $appName): string
    {
        $logoPath = self::resolveLogoFilePath();
        if (!$logoPath) {
            return '<div style="display:inline-block;padding:10px 18px;border-radius:12px;background:#0f172a;color:#ffffff;font-size:16px;font-weight:800;letter-spacing:0.3px;">'
                . htmlspecialchars($appName)
                . '</div>';
        }

        return '<img src="' . self::LOGO_PLACEHOLDER . '" alt="' . htmlspecialchars($appName) . '" width="76" height="76" style="display:inline-block;width:76px;height:76px;object-fit:contain;border-radius:16px;border:1px solid #e2e8f0;padding:4px;background:#ffffff;">';
    }

    /**
     * Send multipart HTML + Plain-Text email with inline CID-embedded logo and resilient fallback.
     * Note: Uses config() instead of env() so credentials keep working after `php artisan config:cache`.
     */
    protected static function sendHtmlEmail(string $toEmail, string $subject, string $html, ?string $plainText = null): array
    {
        $appName    = (string) config('app.name', 'SM Cloud POS');
        $serverFrom = self::getServerFromEmail();
        $logoPath   = self::resolveLogoFilePath();
        $plainBody  = $plainText !== null && trim($plainText) !== '' ? trim($plainText) : self::htmlToPlainText($html);

        // Read SMTP settings safely via config() (works with config:cache!)
        $configuredDefault = (string) config('mail.default', 'smtp');
        $configuredHost    = (string) config('mail.mailers.smtp.host', '');
        $configuredPort    = (int) config('mail.mailers.smtp.port', 587);
        $configuredEnc     = config('mail.mailers.smtp.encryption', 'tls');
        $configuredUser    = (string) config('mail.mailers.smtp.username', '');
        $configuredPass    = (string) config('mail.mailers.smtp.password', '');
        $configuredFrom    = (string) config('mail.from.address', '');
        $configuredName    = (string) config('mail.from.name', $appName);

        $smtpConfigs = [];

        // 1. Custom .env SMTP (Best for Inbox delivery when using your own domain SMTP with SPF/DKIM/DMARC!)
        if ($configuredUser !== '' && $configuredPass !== '' && $configuredDefault !== 'log') {
            $fromAddr = (filter_var($configuredFrom, FILTER_VALIDATE_EMAIL) && !str_contains($configuredFrom, 'example.com'))
                ? $configuredFrom
                : $configuredUser;
            $smtpConfigs[] = [
                'name'      => 'Configured SMTP',
                'host'      => $configuredHost !== '' ? $configuredHost : 'smtp.gmail.com',
                'port'      => $configuredPort > 0 ? $configuredPort : 587,
                'enc'       => $configuredEnc ?: 'tls',
                'user'      => $configuredUser,
                'pass'      => $configuredPass,
                'from'      => $fromAddr,
                'from_name' => $configuredName !== '' && $configuredName !== 'Example' ? $configuredName : $appName,
                'reply_to'  => $fromAddr,
            ];
        }

        // 2. Fallback Gmail SMTP via port 587 (TLS)
        $smtpConfigs[] = [
            'name'      => 'Gmail SMTP 587 (TLS)',
            'host'      => 'smtp.gmail.com',
            'port'      => 587,
            'enc'       => 'tls',
            'user'      => 'smclouditsolutions@gmail.com',
            'pass'      => 'gzoqugvqgqvdkmjc',
            'from'      => 'smclouditsolutions@gmail.com',
            'from_name' => $appName,
            'reply_to'  => 'smclouditsolutions@gmail.com',
        ];

        // 3. Fallback Gmail SMTP via port 465 (SSL)
        $smtpConfigs[] = [
            'name'      => 'Gmail SMTP 465 (SSL)',
            'host'      => 'smtp.gmail.com',
            'port'      => 465,
            'enc'       => 'ssl',
            'user'      => 'smclouditsolutions@gmail.com',
            'pass'      => 'gzoqugvqgqvdkmjc',
            'from'      => 'smclouditsolutions@gmail.com',
            'from_name' => $appName,
            'reply_to'  => 'smclouditsolutions@gmail.com',
        ];

        // 4. cPanel Localhost Exim SMTP (Port 25) — Reply-To aligned to same domain!
        $smtpConfigs[] = [
            'name'      => 'cPanel Localhost SMTP (25)',
            'host'      => '127.0.0.1',
            'port'      => 25,
            'enc'       => null,
            'user'      => null,
            'pass'      => null,
            'from'      => $serverFrom,
            'from_name' => $appName,
            'reply_to'  => $serverFrom,
        ];

        $lastError = '';

        foreach ($smtpConfigs as $cfg) {
            try {
                if (app()->bound('mail.manager')) {
                    app('mail.manager')->purge('smtp');
                }

                config([
                    'mail.default'                 => 'smtp',
                    'mail.mailers.smtp.transport'  => 'smtp',
                    'mail.mailers.smtp.host'       => $cfg['host'],
                    'mail.mailers.smtp.port'       => $cfg['port'],
                    'mail.mailers.smtp.encryption' => $cfg['enc'],
                    'mail.mailers.smtp.username'   => $cfg['user'],
                    'mail.mailers.smtp.password'   => $cfg['pass'],
                    'mail.from.address'            => $cfg['from'],
                    'mail.from.name'               => $cfg['from_name'],
                ]);

                Mail::send([], [], function ($message) use ($toEmail, $subject, $html, $plainBody, $cfg, $logoPath) {
                    $message->to($toEmail)
                        ->subject($subject)
                        ->from($cfg['from'], $cfg['from_name'])
                        ->replyTo($cfg['reply_to'], $cfg['from_name']);

                    // Inline CID embed: guarantees logo displays in Gmail, Outlook & Apple Mail!
                    $finalHtml = $html;
                    if (str_contains($finalHtml, self::LOGO_PLACEHOLDER)) {
                        $imgSrc = $logoPath ? $message->embed($logoPath) : self::resolveLogoFallbackUrl();
                        $finalHtml = str_replace(self::LOGO_PLACEHOLDER, $imgSrc, $finalHtml);
                    }

                    $symfonyEmail = $message->getSymfonyMessage();
                    $symfonyEmail->html($finalHtml);
                    $symfonyEmail->text($plainBody);

                    $headers = $symfonyEmail->getHeaders();
                    if (!$headers->has('Auto-Submitted')) {
                        $headers->addTextHeader('Auto-Submitted', 'auto-generated');
                    }
                    if (!$headers->has('X-Auto-Response-Suppress')) {
                        $headers->addTextHeader('X-Auto-Response-Suppress', 'All');
                    }
                });

                Log::info("Email [{$subject}] delivered to {$toEmail} via {$cfg['name']}");
                return ['success' => true, 'error' => null];
            } catch (\Throwable $e) {
                $lastError = $e->getMessage();
                Log::warning("SMTP attempt failed on {$cfg['name']}: " . $lastError);
            }
        }

        // Tier 5: Linux sendmail binary (/usr/sbin/sendmail)
        if (file_exists('/usr/sbin/sendmail') || !str_contains(PHP_OS, 'WIN')) {
            try {
                if (app()->bound('mail.manager')) {
                    app('mail.manager')->purge('sendmail');
                }
                config([
                    'mail.default'                  => 'sendmail',
                    'mail.mailers.sendmail.transport' => 'sendmail',
                    'mail.mailers.sendmail.path'    => '/usr/sbin/sendmail -bs -i',
                    'mail.from.address'             => $serverFrom,
                    'mail.from.name'                => $appName,
                ]);

                Mail::mailer('sendmail')->send([], [], function ($message) use ($toEmail, $subject, $html, $plainBody, $serverFrom, $appName, $logoPath) {
                    $message->to($toEmail)
                        ->subject($subject)
                        ->from($serverFrom, $appName)
                        ->replyTo($serverFrom, $appName);

                    $finalHtml = $html;
                    if (str_contains($finalHtml, self::LOGO_PLACEHOLDER)) {
                        $imgSrc = $logoPath ? $message->embed($logoPath) : self::resolveLogoFallbackUrl();
                        $finalHtml = str_replace(self::LOGO_PLACEHOLDER, $imgSrc, $finalHtml);
                    }

                    $symfonyEmail = $message->getSymfonyMessage();
                    $symfonyEmail->html($finalHtml);
                    $symfonyEmail->text($plainBody);
                });

                Log::info("Email [{$subject}] delivered to {$toEmail} via /usr/sbin/sendmail");
                return ['success' => true, 'error' => null];
            } catch (\Throwable $se) {
                $lastError = $se->getMessage();
                Log::warning("Sendmail transport failed: " . $lastError);
            }
        }

        // Tier 6: Native PHP mail() with proper multipart fallback
        if (function_exists('mail')) {
            try {
                $fallbackHtml = str_replace(self::LOGO_PLACEHOLDER, self::resolveLogoFallbackUrl(), $html);
                $boundary = '=_Part_' . md5((string) microtime(true));

                $headers = [
                    'MIME-Version: 1.0',
                    "From: {$appName} <{$serverFrom}>",
                    "Reply-To: {$serverFrom}",
                    "Return-Path: <{$serverFrom}>",
                    'Auto-Submitted: auto-generated',
                    'X-Auto-Response-Suppress: All',
                    "Content-Type: multipart/alternative; boundary=\"{$boundary}\"",
                ];

                $body = "--{$boundary}\r\n"
                    . "Content-Type: text/plain; charset=UTF-8\r\n"
                    . "Content-Transfer-Encoding: 8bit\r\n\r\n"
                    . $plainBody . "\r\n\r\n"
                    . "--{$boundary}\r\n"
                    . "Content-Type: text/html; charset=UTF-8\r\n"
                    . "Content-Transfer-Encoding: 8bit\r\n\r\n"
                    . $fallbackHtml . "\r\n\r\n"
                    . "--{$boundary}--\r\n";

                $headerStr = implode("\r\n", $headers);
                $sent = @mail($toEmail, $subject, $body, $headerStr, "-f{$serverFrom}");
                if (!$sent) {
                    $sent = @mail($toEmail, $subject, $body, $headerStr);
                }

                if ($sent) {
                    Log::info("Email [{$subject}] delivered to {$toEmail} via native PHP mail()");
                    return ['success' => true, 'error' => null];
                }
                $lastError = 'Native PHP mail() function failed to queue email.';
            } catch (\Throwable $me) {
                $lastError = $me->getMessage();
                Log::warning("Native PHP mail() failed: " . $lastError);
            }
        }

        return ['success' => false, 'error' => $lastError];
    }

    /**
     * Send OTP Verification Code
     */
    public static function sendOtp(string $email, string $name, string $otp): array
    {
        $appName  = (string) config('app.name', 'SM Cloud POS');
        $subject  = $appName . ' Verification Code: ' . $otp;
        $logoHtml = self::buildLogoHtml($appName);
        $safeName = htmlspecialchars($name ?: 'ব্যবহারকারী');

        $html = '
        <!DOCTYPE html>
        <html lang="bn">
        <head>
            <meta charset="utf-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>' . htmlspecialchars($subject) . '</title>
        </head>
        <body style="font-family: -apple-system, BlinkMacSystemFont, \'Segoe UI\', Roboto, Helvetica, Arial, sans-serif; background-color: #f8fafc; margin: 0; padding: 24px;">
            <div style="max-width: 520px; margin: 0 auto; background: #ffffff; border: 1px solid #e2e8f0; border-radius: 16px; padding: 36px 28px; text-align: center;">
                <div style="margin-bottom: 20px;">
                    ' . $logoHtml . '
                </div>
                <h2 style="color: #0f172a; font-size: 22px; font-weight: 800; margin: 0 0 10px;">ইমেইল ভেরিফিকেশন কোড</h2>
                <p style="color: #475569; font-size: 14px; line-height: 1.6; margin: 0 0 24px;">
                    হ্যালো <strong>' . $safeName . '</strong>,<br>
                    ' . htmlspecialchars($appName) . '-এ আপনার রেজিস্ট্রেশন সম্পন্ন করতে নিচের ৬-ডিজিটের ভেরিফিকেশন কোডটি ব্যবহার করুন।
                </p>
                <div style="background: #f1f5f9; border: 1px solid #cbd5e1; border-radius: 12px; padding: 18px 24px; margin-bottom: 24px;">
                    <span style="font-size: 32px; font-weight: 800; letter-spacing: 8px; color: #0f172a; font-family: monospace;">' . htmlspecialchars($otp) . '</span>
                </div>
                <p style="color: #64748b; font-size: 12.5px; line-height: 1.6; margin: 0 0 20px;">
                    এই কোডটি আগামী <strong>১০ মিনিট</strong> কার্যকর থাকবে।<br>
                    নিরাপত্তার স্বার্থে কারো সাথে এই কোড শেয়ার করবেন না।
                </p>
                <hr style="border: none; border-top: 1px solid #e2e8f0; margin: 20px 0;">
                <p style="color: #94a3b8; font-size: 11px; margin: 0;">
                    © ' . date('Y') . ' ' . htmlspecialchars($appName) . '. All rights reserved.
                </p>
            </div>
        </body>
        </html>
        ';

        $plain = "Hello " . ($name ?: 'User') . ",\n\n"
            . "Your {$appName} email verification code is: {$otp}\n\n"
            . "This code will expire in 10 minutes. Please do not share this code with anyone.\n\n"
            . "— {$appName}";

        $res = self::sendHtmlEmail($email, $subject, $html, $plain);

        if ($res['success']) {
            return ['success' => true, 'email_sent' => true, 'message' => 'Verification code sent to your email.'];
        }

        return [
            'success'    => false,
            'email_sent' => false,
            'error'      => $res['error'],
            'message'    => 'Failed sending OTP email.',
        ];
    }

    /**
     * Send Generated Username & Password
     */
    public static function sendCredentials(string $email, string $name, string $username, string $password): array
    {
        $appName  = (string) config('app.name', 'SM Cloud POS');
        $subject  = 'Your ' . $appName . ' Account Login Details';
        $logoHtml = self::buildLogoHtml($appName);
        $loginUrl = route('login');

        $html = '
        <!DOCTYPE html>
        <html lang="bn">
        <head>
            <meta charset="utf-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>' . htmlspecialchars($subject) . '</title>
        </head>
        <body style="font-family: -apple-system, BlinkMacSystemFont, \'Segoe UI\', Roboto, Helvetica, Arial, sans-serif; background-color: #f8fafc; margin: 0; padding: 24px;">
            <div style="max-width: 520px; margin: 0 auto; background: #ffffff; border: 1px solid #e2e8f0; border-radius: 16px; padding: 36px 28px; text-align: center;">
                <div style="margin-bottom: 20px;">
                    ' . $logoHtml . '
                </div>
                <h2 style="color: #0f172a; font-size: 22px; font-weight: 800; margin: 0 0 10px;">অভিনন্দন! আপনার একাউন্ট প্রস্তুত</h2>
                <p style="color: #475569; font-size: 14px; line-height: 1.6; margin: 0 0 24px;">
                    হ্যালো <strong>' . htmlspecialchars($name ?: $username) . '</strong>,<br>
                    ' . htmlspecialchars($appName) . '-এ আপনার ভেরিফিকেশন সফল হয়েছে। আপনার লগইন তথ্য নিচে দেওয়া হলো:
                </p>

                <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 12px; padding: 20px; text-align: left; margin-bottom: 24px;">
                    <div style="margin-bottom: 12px;">
                        <span style="font-size: 11px; text-transform: uppercase; color: #64748b; font-weight: 700; display: block; margin-bottom: 3px;">Username:</span>
                        <span style="font-size: 15px; font-weight: 800; color: #0f172a; font-family: monospace; background: #ffffff; padding: 5px 10px; border-radius: 6px; border: 1px solid #cbd5e1; display: inline-block;">' . htmlspecialchars($username) . '</span>
                    </div>
                    <div style="margin-bottom: 12px;">
                        <span style="font-size: 11px; text-transform: uppercase; color: #64748b; font-weight: 700; display: block; margin-bottom: 3px;">Email:</span>
                        <span style="font-size: 14px; font-weight: 600; color: #334155;">' . htmlspecialchars($email) . '</span>
                    </div>
                    <div>
                        <span style="font-size: 11px; text-transform: uppercase; color: #64748b; font-weight: 700; display: block; margin-bottom: 3px;">Password:</span>
                        <span style="font-size: 15px; font-weight: 800; color: #0f172a; font-family: monospace; background: #ffffff; padding: 5px 10px; border-radius: 6px; border: 1px solid #cbd5e1; display: inline-block;">' . htmlspecialchars($password) . '</span>
                    </div>
                </div>

                <div style="margin-bottom: 24px;">
                    <a href="' . htmlspecialchars($loginUrl) . '" style="background: #0f172a; color: #ffffff; text-decoration: none; padding: 12px 28px; border-radius: 10px; font-size: 14px; font-weight: 700; display: inline-block;">
                        লগইন করুন
                    </a>
                </div>

                <p style="color: #64748b; font-size: 12px; margin: 0 0 20px; line-height: 1.5;">
                    নিরাপত্তার স্বার্থে প্রথমবার লগইন করার পর প্রোফাইল সেটিংস থেকে পাসওয়ার্ড পরিবর্তন করে নিন।
                </p>

                <hr style="border: none; border-top: 1px solid #e2e8f0; margin: 20px 0;">
                <p style="color: #94a3b8; font-size: 11px; margin: 0;">
                    © ' . date('Y') . ' ' . htmlspecialchars($appName) . '. All rights reserved.
                </p>
            </div>
        </body>
        </html>
        ';

        $plain = "Hello " . ($name ?: $username) . ",\n\n"
            . "Your {$appName} account is ready.\n"
            . "Username: {$username}\n"
            . "Email: {$email}\n"
            . "Password: {$password}\n"
            . "Login URL: {$loginUrl}\n\n"
            . "Please change your password after logging in.\n\n"
            . "— {$appName}";

        $res = self::sendHtmlEmail($email, $subject, $html, $plain);

        if ($res['success']) {
            return ['success' => true, 'email_sent' => true];
        }

        return ['success' => false, 'email_sent' => false, 'error' => $res['error']];
    }

    /**
     * Send Password Change OTP
     */
    public static function sendPasswordChangeOtp(string $email, string $name, string $otp): array
    {
        $appName  = (string) config('app.name', 'SM Cloud POS');
        $subject  = $appName . ' Password Change Code: ' . $otp;
        $logoHtml = self::buildLogoHtml($appName);

        $html = '
        <!DOCTYPE html>
        <html lang="bn">
        <head>
            <meta charset="utf-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>' . htmlspecialchars($subject) . '</title>
        </head>
        <body style="font-family: -apple-system, BlinkMacSystemFont, \'Segoe UI\', Roboto, Helvetica, Arial, sans-serif; background-color: #f8fafc; margin: 0; padding: 24px;">
            <div style="max-width: 520px; margin: 0 auto; background: #ffffff; border: 1px solid #e2e8f0; border-radius: 16px; padding: 36px 28px; text-align: center;">
                <div style="margin-bottom: 20px;">
                    ' . $logoHtml . '
                </div>
                <h2 style="color: #0f172a; font-size: 22px; font-weight: 800; margin: 0 0 10px;">পাসওয়ার্ড পরিবর্তন ভেরিফিকেশন কোড</h2>
                <p style="color: #475569; font-size: 14px; line-height: 1.6; margin: 0 0 24px;">
                    হ্যালো <strong>' . htmlspecialchars($name ?: 'ব্যবহারকারী') . '</strong>,<br>
                    আপনার <strong>' . htmlspecialchars($appName) . '</strong> একাউন্টের পাসওয়ার্ড পরিবর্তনের অনুরোধ পাওয়া গেছে। নিশ্চিত করতে নিচের ৬-ডিজিটের কোডটি ব্যবহার করুন:
                </p>
                <div style="background: #f1f5f9; border: 1px solid #cbd5e1; border-radius: 12px; padding: 18px 24px; margin-bottom: 24px;">
                    <span style="font-size: 32px; font-weight: 800; letter-spacing: 8px; color: #0f172a; font-family: monospace;">' . htmlspecialchars($otp) . '</span>
                </div>
                <p style="color: #64748b; font-size: 12.5px; line-height: 1.6; margin: 0 0 20px;">
                    এই কোডটি আগামী <strong>১০ মিনিট</strong> কার্যকর থাকবে। আপনি যদি এই অনুরোধ না করে থাকেন, তবে এই ইমেইলটি উপেক্ষা করুন।
                </p>
                <hr style="border: none; border-top: 1px solid #e2e8f0; margin: 20px 0;">
                <p style="color: #94a3b8; font-size: 11px; margin: 0;">
                    © ' . date('Y') . ' ' . htmlspecialchars($appName) . '. All rights reserved.
                </p>
            </div>
        </body>
        </html>
        ';

        $plain = "Hello " . ($name ?: 'User') . ",\n\n"
            . "Your {$appName} password change verification code is: {$otp}\n\n"
            . "This code expires in 10 minutes. If you did not request this, please ignore this email.\n\n"
            . "— {$appName}";

        $res = self::sendHtmlEmail($email, $subject, $html, $plain);

        if ($res['success']) {
            return ['success' => true, 'email_sent' => true, 'message' => 'Verification code sent to your email.'];
        }

        return [
            'success'    => false,
            'email_sent' => false,
            'error'      => $res['error'],
            'message'    => 'Failed sending OTP email.',
        ];
    }

    /**
     * Send Password Changed Notification Email
     */
    public static function sendPasswordChangedNotification(string $email, string $name): array
    {
        $appName  = (string) config('app.name', 'SM Cloud POS');
        $subject  = $appName . ' Password Changed Successfully';
        $logoHtml = self::buildLogoHtml($appName);
        $timeStr  = now()->format('d M Y, h:i A');

        $html = '
        <!DOCTYPE html>
        <html lang="bn">
        <head>
            <meta charset="utf-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>' . htmlspecialchars($subject) . '</title>
        </head>
        <body style="font-family: -apple-system, BlinkMacSystemFont, \'Segoe UI\', Roboto, Helvetica, Arial, sans-serif; background-color: #f8fafc; margin: 0; padding: 24px;">
            <div style="max-width: 520px; margin: 0 auto; background: #ffffff; border: 1px solid #e2e8f0; border-radius: 16px; padding: 36px 28px; text-align: center;">
                <div style="margin-bottom: 20px;">
                    ' . $logoHtml . '
                </div>
                <h2 style="color: #16a34a; font-size: 22px; font-weight: 800; margin: 0 0 10px;">পাসওয়ার্ড সফলভাবে পরিবর্তিত হয়েছে</h2>
                <p style="color: #475569; font-size: 14px; line-height: 1.6; margin: 0 0 24px;">
                    হ্যালো <strong>' . htmlspecialchars($name ?: 'ব্যবহারকারী') . '</strong>,<br>
                    আপনার <strong>' . htmlspecialchars($appName) . '</strong> একাউন্টের পাসওয়ার্ড সফলভাবে আপডেট করা হয়েছে।
                </p>
                <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 12px; padding: 14px; font-size: 13px; color: #475569; margin-bottom: 24px; text-align: left;">
                    <strong>তারিখ ও সময়:</strong> ' . $timeStr . '<br>
                    <strong>রেজিস্টার্ড ইমেইল:</strong> ' . htmlspecialchars($email) . '
                </div>
                <p style="color: #64748b; font-size: 12px; line-height: 1.5; margin: 0 0 20px;">
                    আপনি যদি এই পরিবর্তন না করে থাকেন, তবে অবিলম্বে সাপোর্ট অথবা এডমিনের সাথে যোগাযোগ করুন।
                </p>
                <hr style="border: none; border-top: 1px solid #e2e8f0; margin: 20px 0;">
                <p style="color: #94a3b8; font-size: 11px; margin: 0;">
                    © ' . date('Y') . ' ' . htmlspecialchars($appName) . '. All rights reserved.
                </p>
            </div>
        </body>
        </html>
        ';

        $plain = "Hello " . ($name ?: 'User') . ",\n\n"
            . "Your {$appName} account password was changed on {$timeStr}.\n"
            . "Registered Email: {$email}\n\n"
            . "If you did not make this change, please contact support immediately.\n\n"
            . "— {$appName}";

        return self::sendHtmlEmail($email, $subject, $html, $plain);
    }

    /**
     * Send Password Reset Link
     */
    public static function sendPasswordResetLink(string $email, string $name, string $resetUrl): array
    {
        $appName  = (string) config('app.name', 'SM Cloud POS');
        $subject  = $appName . ' Password Reset Request';
        $logoHtml = self::buildLogoHtml($appName);

        $html = '
        <!DOCTYPE html>
        <html lang="bn">
        <head>
            <meta charset="utf-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>' . htmlspecialchars($subject) . '</title>
        </head>
        <body style="font-family: -apple-system, BlinkMacSystemFont, \'Segoe UI\', Roboto, Helvetica, Arial, sans-serif; background-color: #f8fafc; margin: 0; padding: 24px;">
            <div style="max-width: 520px; margin: 0 auto; background: #ffffff; border: 1px solid #e2e8f0; border-radius: 16px; padding: 36px 28px; text-align: center;">
                <div style="margin-bottom: 20px;">
                    ' . $logoHtml . '
                </div>
                <h2 style="color: #0f172a; font-size: 22px; font-weight: 800; margin: 0 0 10px;">পাসওয়ার্ড রিসেট লিঙ্ক</h2>
                <p style="color: #475569; font-size: 14px; line-height: 1.6; margin: 0 0 24px;">
                    হ্যালো <strong>' . htmlspecialchars($name ?: 'ব্যবহারকারী') . '</strong>,<br>
                    আপনার <strong>' . htmlspecialchars($appName) . '</strong> একাউন্টের পাসওয়ার্ড রিসেট করার অনুরোধ পাওয়া গেছে। নতুন পাসওয়ার্ড সেট করতে নিচের বাটনে ক্লিক করুন:
                </p>
                <div style="margin-bottom: 26px;">
                    <a href="' . htmlspecialchars($resetUrl) . '" style="background: #0f172a; color: #ffffff; text-decoration: none; padding: 12px 28px; border-radius: 10px; font-size: 14px; font-weight: 700; display: inline-block;">
                        পাসওয়ার্ড রিসেট করুন
                    </a>
                </div>
                <p style="color: #64748b; font-size: 12.5px; line-height: 1.6; margin: 0 0 20px;">
                    এই লিঙ্কটি আগামী <strong>৬০ মিনিট</strong> কার্যকর থাকবে। আপনি যদি এই অনুরোধ না করে থাকেন, তবে কোনো পদক্ষেপ নেওয়ার প্রয়োজন নেই।
                </p>
                <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 10px; padding: 12px; text-align: left; margin-bottom: 20px; word-break: break-all;">
                    <p style="color: #64748b; font-size: 11px; margin: 0 0 4px;">বাটন কাজ না করলে নিচের লিঙ্কটি ব্রাউজারে পেস্ট করুন:</p>
                    <a href="' . htmlspecialchars($resetUrl) . '" style="color: #0f172a; font-size: 11px; text-decoration: underline;">' . htmlspecialchars($resetUrl) . '</a>
                </div>
                <hr style="border: none; border-top: 1px solid #e2e8f0; margin: 20px 0;">
                <p style="color: #94a3b8; font-size: 11px; margin: 0;">
                    © ' . date('Y') . ' ' . htmlspecialchars($appName) . '. All rights reserved.
                </p>
            </div>
        </body>
        </html>
        ';

        $plain = "Hello " . ($name ?: 'User') . ",\n\n"
            . "Use this link to reset your {$appName} password (valid for 60 minutes):\n"
            . "{$resetUrl}\n\n"
            . "If you did not request this, you can safely ignore this email.\n\n"
            . "— {$appName}";

        return self::sendHtmlEmail($email, $subject, $html, $plain);
    }
}
