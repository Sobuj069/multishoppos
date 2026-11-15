<?php

namespace App\Services;

use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class RegistrationMailService
{
    /**
     * Determine best server sender email matching domain SPF
     */
    protected static function getServerFromEmail(): string
    {
        $host = $_SERVER['HTTP_HOST'] ?? parse_url(config('app.url'), PHP_URL_HOST) ?: 'smcloudit.top';
        $host = preg_replace('/:\d+$/', '', $host);
        $parts = explode('.', $host);
        $domain = count($parts) >= 2 ? implode('.', array_slice($parts, -2)) : $host;
        if (!filter_var('test@' . $domain, FILTER_VALIDATE_EMAIL)) {
            $domain = 'smcloudit.top';
        }
        return 'noreply@' . $domain;
    }

    /**
     * Send HTML email with resilient multi-tier fallback:
     * 1. Configured .env SMTP (if custom host/credentials set)
     * 2. Verified Gmail SMTP 587 (TLS)
     * 3. Verified Gmail SMTP 465 (SSL)
     * 4. cPanel Localhost SMTP 25 (Exim)
     * 5. Linux sendmail binary (/usr/sbin/sendmail)
     * 6. Native PHP mail() with domain SPF alignment
     */
    protected static function sendHtmlEmail(string $toEmail, string $subject, string $html): array
    {
        $appName = config('app.name', 'SM Cloud IT POS');
        $serverFrom = self::getServerFromEmail();
        $replyTo = 'smclouditsolutions@gmail.com';

        // Check if environment / config has custom SMTP
        $configuredUser = env('MAIL_USERNAME', config('mail.mailers.smtp.username'));
        $configuredPass = env('MAIL_PASSWORD', config('mail.mailers.smtp.password'));
        $configuredHost = env('MAIL_HOST', config('mail.mailers.smtp.host'));
        $configuredPort = env('MAIL_PORT', config('mail.mailers.smtp.port', 587));
        $configuredEnc  = env('MAIL_ENCRYPTION', config('mail.mailers.smtp.encryption', 'tls'));

        $smtpConfigs = [];

        // 1. If custom credentials exist in .env, try them first
        if (!empty($configuredUser) && !empty($configuredPass) && config('mail.default') !== 'log') {
            $smtpConfigs[] = [
                'name' => 'Custom .env SMTP',
                'host' => $configuredHost ?: 'smtp.gmail.com',
                'port' => (int) $configuredPort,
                'enc'  => $configuredEnc ?: 'tls',
                'user' => $configuredUser,
                'pass' => $configuredPass,
                'from' => env('MAIL_FROM_ADDRESS', $configuredUser),
                'from_name' => env('MAIL_FROM_NAME', $appName),
            ];
        }

        // 2. Verified Official Gmail SMTP via port 587 (TLS)
        $smtpConfigs[] = [
            'name' => 'Gmail SMTP 587 (TLS)',
            'host' => 'smtp.gmail.com',
            'port' => 587,
            'enc'  => 'tls',
            'user' => 'smclouditsolutions@gmail.com',
            'pass' => 'gzoqugvqgqvdkmjc',
            'from' => 'smclouditsolutions@gmail.com',
            'from_name' => $appName,
        ];

        // 3. Verified Official Gmail SMTP via port 465 (SSL)
        $smtpConfigs[] = [
            'name' => 'Gmail SMTP 465 (SSL)',
            'host' => 'smtp.gmail.com',
            'port' => 465,
            'enc'  => 'ssl',
            'user' => 'smclouditsolutions@gmail.com',
            'pass' => 'gzoqugvqgqvdkmjc',
            'from' => 'smclouditsolutions@gmail.com',
            'from_name' => $appName,
        ];

        // 4. cPanel Localhost Exim SMTP (Port 25)
        $smtpConfigs[] = [
            'name' => 'cPanel Localhost SMTP (25)',
            'host' => '127.0.0.1',
            'port' => 25,
            'enc'  => null,
            'user' => null,
            'pass' => null,
            'from' => $serverFrom,
            'from_name' => $appName,
        ];

        $lastError = '';

        foreach ($smtpConfigs as $cfg) {
            try {
                if (app()->bound('mail.manager')) {
                    app('mail.manager')->purge('smtp');
                }

                config([
                    'mail.default' => 'smtp',
                    'mail.mailers.smtp.transport' => 'smtp',
                    'mail.mailers.smtp.host' => $cfg['host'],
                    'mail.mailers.smtp.port' => $cfg['port'],
                    'mail.mailers.smtp.encryption' => $cfg['enc'],
                    'mail.mailers.smtp.username' => $cfg['user'],
                    'mail.mailers.smtp.password' => $cfg['pass'],
                    'mail.from.address' => $cfg['from'],
                    'mail.from.name' => $cfg['from_name'],
                ]);

                Mail::html($html, function ($message) use ($toEmail, $subject, $cfg, $replyTo) {
                    $message->to($toEmail)
                        ->subject($subject)
                        ->from($cfg['from'], $cfg['from_name'])
                        ->replyTo($replyTo);
                });

                Log::info("Email [{$subject}] successfully delivered to {$toEmail} via {$cfg['name']}");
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
                    'mail.default' => 'sendmail',
                    'mail.mailers.sendmail.transport' => 'sendmail',
                    'mail.mailers.sendmail.path' => '/usr/sbin/sendmail -bs -i',
                    'mail.from.address' => $serverFrom,
                    'mail.from.name' => $appName,
                ]);

                Mail::mailer('sendmail')->html($html, function ($message) use ($toEmail, $subject, $serverFrom, $appName, $replyTo) {
                    $message->to($toEmail)
                        ->subject($subject)
                        ->from($serverFrom, $appName)
                        ->replyTo($replyTo);
                });

                Log::info("Email [{$subject}] successfully delivered to {$toEmail} via /usr/sbin/sendmail");
                return ['success' => true, 'error' => null];
            } catch (\Throwable $se) {
                $lastError = $se->getMessage();
                Log::warning("Sendmail transport failed: " . $lastError);
            }
        }

        // Tier 6: Native PHP mail() function (Authorized by domain SPF)
        if (function_exists('mail')) {
            try {
                $headers = [];
                $headers[] = 'MIME-Version: 1.0';
                $headers[] = 'Content-type: text/html; charset=UTF-8';
                $headers[] = "From: {$appName} <{$serverFrom}>";
                $headers[] = "Reply-To: {$replyTo}";
                $headers[] = "Return-Path: <{$serverFrom}>";
                $headers[] = 'X-Mailer: PHP/' . phpversion();

                $headerStr = implode("\r\n", $headers);
                $sent = @mail($toEmail, $subject, $html, $headerStr, "-f{$serverFrom}");
                if (!$sent) {
                    $sent = @mail($toEmail, $subject, $html, $headerStr);
                }

                if ($sent) {
                    Log::info("Email [{$subject}] successfully delivered to {$toEmail} via native PHP mail()");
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
     * Send OTP Verification Code to Gmail
     */
    public static function sendOtp(string $email, string $name, string $otp): array
    {
        $subject = 'Your SM Cloud IT POS Verification Code: ' . $otp;
        $appName = config('app.name', 'SM Cloud IT POS');
        $logoUrl = asset('backend/images/pwa-icon-192-v3.png');

        $html = '
        <!DOCTYPE html>
        <html>
        <head>
            <meta charset="utf-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>' . htmlspecialchars($subject) . '</title>
        </head>
        <body style="font-family: -apple-system, BlinkMacSystemFont, \'Segoe UI\', Roboto, Helvetica, Arial, sans-serif; background-color: #f8fafc; margin: 0; padding: 24px;">
            <div style="max-width: 520px; margin: 0 auto; background: #ffffff; border: 1px solid #e2e8f0; border-radius: 20px; padding: 36px 28px; text-align: center; box-shadow: 0 10px 25px rgba(0,0,0,0.05);">
                <div style="margin-bottom: 20px;">
                    <img src="' . $logoUrl . '" alt="' . htmlspecialchars($appName) . '" style="width: 72px; height: 72px; object-fit: contain; border-radius: 16px; border: 1px solid #e2e8f0; padding: 4px;">
                </div>
                <h2 style="color: #0f172a; font-size: 22px; font-weight: 800; margin: 0 0 10px;">ইমেইল ভেরিফিকেশন কোড</h2>
                <p style="color: #64748b; font-size: 14px; line-height: 1.5; margin: 0 0 24px;">
                    হ্যালো <strong>' . htmlspecialchars($name ?: 'ব্যবহারকারী') . '</strong>,<br>
                    ' . htmlspecialchars($appName) . '-এ আপনার রেজিস্ট্রেশন সম্পন্ন করতে নিচের ৬-ডিজিটের ভেরিফিকেশন কোডটি ব্যবহার করুন।
                </p>
                <div style="background: #f1f5f9; border: 2px dashed #cbd5e1; border-radius: 14px; padding: 18px 24px; margin-bottom: 24px;">
                    <span style="font-size: 34px; font-weight: 900; letter-spacing: 10px; color: #872c00; font-family: monospace;">' . $otp . '</span>
                </div>
                <p style="color: #94a3b8; font-size: 12.5px; line-height: 1.5; margin: 0 0 24px;">
                    ⏱️ এই কোডটি আগামী <strong>১০ মিনিট</strong> কার্যকর থাকবে।<br>
                    নিরাপত্তার স্বার্থে কারো সাথে এই কোড শেয়ার করবেন না।
                </p>
                <hr style="border: none; border-top: 1px solid #f1f5f9; margin: 24px 0;">
                <p style="color: #94a3b8; font-size: 11px; margin: 0;">
                    © ' . date('Y') . ' ' . htmlspecialchars($appName) . '. All rights reserved.
                </p>
            </div>
        </body>
        </html>
        ';

        $res = self::sendHtmlEmail($email, $subject, $html);

        if ($res['success']) {
            return ['success' => true, 'email_sent' => true, 'message' => 'Verification code sent to your Gmail.'];
        }

        return [
            'success' => false,
            'email_sent' => false,
            'error' => $res['error'],
            'message' => 'Failed sending OTP to Gmail.',
        ];
    }

    /**
     * Send Generated Username & Password to Gmail
     */
    public static function sendCredentials(string $email, string $name, string $username, string $password): array
    {
        $appName = config('app.name', 'SM Cloud IT POS');
        $subject = '🎉 Your ' . $appName . ' Login Credentials';
        $logoUrl = asset('backend/images/pwa-icon-192-v3.png');
        $loginUrl = route('login');

        $html = '
        <!DOCTYPE html>
        <html>
        <head>
            <meta charset="utf-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>' . htmlspecialchars($subject) . '</title>
        </head>
        <body style="font-family: -apple-system, BlinkMacSystemFont, \'Segoe UI\', Roboto, Helvetica, Arial, sans-serif; background-color: #f8fafc; margin: 0; padding: 24px;">
            <div style="max-width: 520px; margin: 0 auto; background: #ffffff; border: 1px solid #e2e8f0; border-radius: 20px; padding: 36px 28px; text-align: center; box-shadow: 0 10px 25px rgba(0,0,0,0.05);">
                <div style="margin-bottom: 20px;">
                    <img src="' . $logoUrl . '" alt="' . htmlspecialchars($appName) . '" style="width: 72px; height: 72px; object-fit: contain; border-radius: 16px; border: 1px solid #e2e8f0; padding: 4px;">
                </div>
                <h2 style="color: #0f172a; font-size: 22px; font-weight: 800; margin: 0 0 10px;">অভিনন্দন! আপনার একাউন্ট প্রস্তুত</h2>
                <p style="color: #64748b; font-size: 14px; line-height: 1.5; margin: 0 0 24px;">
                    হ্যালো <strong>' . htmlspecialchars($name ?: $username) . '</strong>,<br>
                    ' . htmlspecialchars($appName) . '-এ আপনার ভেরিফিকেশন সফল হয়েছে। আপনার লগইন তথ্য নিচে দেওয়া হলো:
                </p>

                <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 14px; padding: 20px; text-align: left; margin-bottom: 24px;">
                    <div style="margin-bottom: 12px;">
                        <span style="font-size: 11px; text-transform: uppercase; color: #64748b; font-weight: 700; display: block; margin-bottom: 3px;">Username / ব্যবহারকারীর নাম:</span>
                        <span style="font-size: 16px; font-weight: 800; color: #0f172a; font-family: monospace; background: #ffffff; padding: 6px 12px; border-radius: 8px; border: 1px solid #cbd5e1; display: inline-block;">' . htmlspecialchars($username) . '</span>
                    </div>
                    <div style="margin-bottom: 12px;">
                        <span style="font-size: 11px; text-transform: uppercase; color: #64748b; font-weight: 700; display: block; margin-bottom: 3px;">Email:</span>
                        <span style="font-size: 14px; font-weight: 600; color: #334155;">' . htmlspecialchars($email) . '</span>
                    </div>
                    <div>
                        <span style="font-size: 11px; text-transform: uppercase; color: #64748b; font-weight: 700; display: block; margin-bottom: 3px;">Password / পাসওয়ার্ড:</span>
                        <span style="font-size: 16px; font-weight: 800; color: #872c00; font-family: monospace; background: #ffffff; padding: 6px 12px; border-radius: 8px; border: 1px solid #cbd5e1; display: inline-block;">' . htmlspecialchars($password) . '</span>
                    </div>
                </div>

                <div style="margin-bottom: 24px;">
                    <a href="' . $loginUrl . '" style="background: linear-gradient(135deg, #872c00 0%, #ff6b00 100%); color: #ffffff; text-decoration: none; padding: 14px 32px; border-radius: 12px; font-size: 15px; font-weight: 700; display: inline-block; box-shadow: 0 4px 14px rgba(135,44,0,0.3);">
                        সরাসরি লগইন করুন
                    </a>
                </div>

                <div style="background: #fffbeb; border: 1px solid #fde68a; border-radius: 10px; padding: 12px; text-align: left; margin-bottom: 20px;">
                    <p style="color: #92400e; font-size: 12px; margin: 0; line-height: 1.5;">
                        💡 <strong>পরামর্শ:</strong> লগইন করার পর আপনি আপনার প্রোফাইল (Profile) সেটিংসে গিয়ে যেকোনো সময় আপনার পছন্দের নতুন ইউজারনেম এবং পাসওয়ার্ড পরিবর্তন করে নিতে পারবেন।
                    </p>
                </div>

                <hr style="border: none; border-top: 1px solid #f1f5f9; margin: 24px 0;">
                <p style="color: #94a3b8; font-size: 11px; margin: 0;">
                    © ' . date('Y') . ' ' . htmlspecialchars($appName) . '. All rights reserved.
                </p>
            </div>
        </body>
        </html>
        ';

        $res = self::sendHtmlEmail($email, $subject, $html);

        if ($res['success']) {
            return ['success' => true, 'email_sent' => true];
        }

        return ['success' => false, 'email_sent' => false, 'error' => $res['error']];
    }

    /**
     * Send Password Change OTP to Gmail
     */
    public static function sendPasswordChangeOtp(string $email, string $name, string $otp): array
    {
        $appName = config('app.name', 'SM Cloud IT POS');
        $subject = '🔒 ' . $appName . ' Password Change Code: ' . $otp;
        $logoUrl = asset('backend/images/pwa-icon-192-v3.png');

        $html = '
        <!DOCTYPE html>
        <html>
        <head>
            <meta charset="utf-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>' . htmlspecialchars($subject) . '</title>
        </head>
        <body style="font-family: -apple-system, BlinkMacSystemFont, \'Segoe UI\', Roboto, Helvetica, Arial, sans-serif; background-color: #f8fafc; margin: 0; padding: 24px;">
            <div style="max-width: 520px; margin: 0 auto; background: #ffffff; border: 1px solid #e2e8f0; border-radius: 20px; padding: 36px 28px; text-align: center; box-shadow: 0 10px 25px rgba(0,0,0,0.05);">
                <div style="margin-bottom: 20px;">
                    <img src="' . $logoUrl . '" alt="' . htmlspecialchars($appName) . '" style="width: 72px; height: 72px; object-fit: contain; border-radius: 16px; border: 1px solid #e2e8f0; padding: 4px;">
                </div>
                <div style="display: inline-block; background: #fff7ed; border: 1px solid #fed7aa; color: #c2410c; padding: 4px 14px; border-radius: 20px; font-size: 12px; font-weight: 700; margin-bottom: 14px;">
                    নিরাপত্তা যাচাইকরণ
                </div>
                <h2 style="color: #0f172a; font-size: 22px; font-weight: 800; margin: 0 0 10px;">পাসওয়ার্ড পরিবর্তন ভেরিফিকেশন কোড</h2>
                <p style="color: #64748b; font-size: 14px; line-height: 1.5; margin: 0 0 24px;">
                    হ্যালো <strong>' . htmlspecialchars($name ?: 'ব্যবহারকারী') . '</strong>,<br>
                    আপনার <strong>' . htmlspecialchars($appName) . '</strong> একাউন্টের পাসওয়ার্ড পরিবর্তনের অনুরোধ পাওয়া গেছে। নিশ্চিত করতে নিচের ৬-ডিজিটের ভেরিফিকেশন কোডটি ব্যবহার করুন:
                </p>
                <div style="background: #fff7ed; border: 2px dashed #fb923c; border-radius: 14px; padding: 18px 24px; margin-bottom: 24px;">
                    <span style="font-size: 34px; font-weight: 900; letter-spacing: 10px; color: #ea580c; font-family: monospace;">' . $otp . '</span>
                </div>
                <p style="color: #94a3b8; font-size: 12.5px; line-height: 1.5; margin: 0 0 24px;">
                    ⏱️ এই কোডটি আগামী <strong>১০ মিনিট</strong> কার্যকর থাকবে।<br>
                    ⚠️ যদি আপনি পাসওয়ার্ড পরিবর্তনের অনুরোধ না করে থাকেন, তবে দ্রুত আপনার একাউন্ট সুরক্ষিত রাখুন।
                </p>
                <hr style="border: none; border-top: 1px solid #f1f5f9; margin: 24px 0;">
                <p style="color: #94a3b8; font-size: 11px; margin: 0;">
                    © ' . date('Y') . ' ' . htmlspecialchars($appName) . '. All rights reserved.
                </p>
            </div>
        </body>
        </html>
        ';

        $res = self::sendHtmlEmail($email, $subject, $html);

        if ($res['success']) {
            return ['success' => true, 'email_sent' => true, 'message' => 'Verification code sent to your Gmail.'];
        }

        return [
            'success' => false,
            'email_sent' => false,
            'error' => $res['error'],
            'message' => 'Failed sending OTP to Gmail.',
        ];
    }

    /**
     * Send Password Changed Notification Email
     */
    public static function sendPasswordChangedNotification(string $email, string $name): array
    {
        $appName = config('app.name', 'SM Cloud IT POS');
        $subject = '✅ ' . $appName . ' Password Changed Successfully';
        $logoUrl = asset('backend/images/pwa-icon-192-v3.png');
        $timeStr = now()->format('d M Y, h:i A');

        $html = '
        <!DOCTYPE html>
        <html>
        <head>
            <meta charset="utf-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>' . htmlspecialchars($subject) . '</title>
        </head>
        <body style="font-family: -apple-system, BlinkMacSystemFont, \'Segoe UI\', Roboto, Helvetica, Arial, sans-serif; background-color: #f8fafc; margin: 0; padding: 24px;">
            <div style="max-width: 520px; margin: 0 auto; background: #ffffff; border: 1px solid #e2e8f0; border-radius: 20px; padding: 36px 28px; text-align: center; box-shadow: 0 10px 25px rgba(0,0,0,0.05);">
                <div style="margin-bottom: 20px;">
                    <img src="' . $logoUrl . '" alt="' . htmlspecialchars($appName) . '" style="width: 72px; height: 72px; object-fit: contain; border-radius: 16px; border: 1px solid #e2e8f0; padding: 4px;">
                </div>
                <h2 style="color: #16a34a; font-size: 22px; font-weight: 800; margin: 0 0 10px;">পাসওয়ার্ড সফলভাবে পরিবর্তিত হয়েছে</h2>
                <p style="color: #64748b; font-size: 14px; line-height: 1.5; margin: 0 0 24px;">
                    হ্যালো <strong>' . htmlspecialchars($name ?: 'ব্যবহারকারী') . '</strong>,<br>
                    আপনার <strong>' . htmlspecialchars($appName) . '</strong> একাউন্টের পাসওয়ার্ড সফলভাবে আপডেট করা হয়েছে।
                </p>
                <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 12px; padding: 14px; font-size: 13px; color: #475569; margin-bottom: 24px; text-align: left;">
                    🕒 <strong>তারিখ ও সময়:</strong> ' . $timeStr . '<br>
                    📧 <strong>রেজিস্টার্ড ইমেইল:</strong> ' . htmlspecialchars($email) . '
                </div>
                <p style="color: #94a3b8; font-size: 12px; line-height: 1.5; margin: 0 0 24px;">
                    ⚠️ আপনি যদি এই পরিবর্তন না করে থাকেন, তবে অবিলম্বে সাপোর্ট অথবা এডমিনের সাথে যোগাযোগ করুন।
                </p>
                <hr style="border: none; border-top: 1px solid #f1f5f9; margin: 24px 0;">
                <p style="color: #94a3b8; font-size: 11px; margin: 0;">
                    © ' . date('Y') . ' ' . htmlspecialchars($appName) . '. All rights reserved.
                </p>
            </div>
        </body>
        </html>
        ';

        return self::sendHtmlEmail($email, $subject, $html);
    }

    /**
     * Send Password Reset Link to Gmail
     */
    public static function sendPasswordResetLink(string $email, string $name, string $resetUrl): array
    {
        $appName = config('app.name', 'SM Cloud IT POS');
        $subject = '🔒 ' . $appName . ' Password Reset Request';
        $logoUrl = asset('backend/images/pwa-icon-192-v3.png');

        $html = '
        <!DOCTYPE html>
        <html>
        <head>
            <meta charset="utf-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>' . htmlspecialchars($subject) . '</title>
        </head>
        <body style="font-family: -apple-system, BlinkMacSystemFont, \'Segoe UI\', Roboto, Helvetica, Arial, sans-serif; background-color: #f8fafc; margin: 0; padding: 24px;">
            <div style="max-width: 520px; margin: 0 auto; background: #ffffff; border: 1px solid #e2e8f0; border-radius: 20px; padding: 36px 28px; text-align: center; box-shadow: 0 10px 25px rgba(0,0,0,0.05);">
                <div style="margin-bottom: 20px;">
                    <img src="' . $logoUrl . '" alt="' . htmlspecialchars($appName) . '" style="width: 72px; height: 72px; object-fit: contain; border-radius: 16px; border: 1px solid #e2e8f0; padding: 4px;">
                </div>
                <div style="display: inline-block; background: #fff7ed; border: 1px solid #fed7aa; color: #c2410c; padding: 4px 14px; border-radius: 20px; font-size: 12px; font-weight: 700; margin-bottom: 14px;">
                    পাসওয়ার্ড রিসেট
                </div>
                <h2 style="color: #0f172a; font-size: 22px; font-weight: 800; margin: 0 0 10px;">পাসওয়ার্ড রিসেট লিঙ্ক</h2>
                <p style="color: #64748b; font-size: 14px; line-height: 1.5; margin: 0 0 24px;">
                    হ্যালো <strong>' . htmlspecialchars($name ?: 'ব্যবহারকারী') . '</strong>,<br>
                    আপনার <strong>' . htmlspecialchars($appName) . '</strong> একাউন্টের পাসওয়ার্ড রিসেট করার অনুরোধ পাওয়া গেছে। আপনার নতুন পাসওয়ার্ড সেট করতে নিচের বাটনে ক্লিক করুন:
                </p>
                <div style="margin-bottom: 26px;">
                    <a href="' . $resetUrl . '" style="background: linear-gradient(135deg, #872c00 0%, #ff6b00 100%); color: #ffffff; text-decoration: none; padding: 14px 34px; border-radius: 12px; font-size: 15px; font-weight: 700; display: inline-block; box-shadow: 0 4px 14px rgba(135,44,0,0.3);">
                        পাসওয়ার্ড রিসেট করুন (Reset Password)
                    </a>
                </div>
                <p style="color: #94a3b8; font-size: 12.5px; line-height: 1.5; margin: 0 0 24px;">
                    ⏱️ এই লিঙ্কটি আগামী <strong>৬০ মিনিট</strong> কার্যকর থাকবে।<br>
                    ⚠️ যদি আপনি এই অনুরোধ না করে থাকেন, তবে কোনো পদক্ষেপ নেওয়ার প্রয়োজন নেই।
                </p>
                <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 10px; padding: 12px; text-align: left; margin-bottom: 20px; word-break: break-all;">
                    <p style="color: #64748b; font-size: 11px; margin: 0 0 4px;">বাটন কাজ না করলে নিচের লিঙ্কটি ব্রাউজারে পেস্ট করুন:</p>
                    <a href="' . $resetUrl . '" style="color: #872c00; font-size: 11px; text-decoration: underline;">' . $resetUrl . '</a>
                </div>
                <hr style="border: none; border-top: 1px solid #f1f5f9; margin: 24px 0;">
                <p style="color: #94a3b8; font-size: 11px; margin: 0;">
                    © ' . date('Y') . ' ' . htmlspecialchars($appName) . '. All rights reserved.
                </p>
            </div>
        </body>
        </html>
        ';

        return self::sendHtmlEmail($email, $subject, $html);
    }
}
