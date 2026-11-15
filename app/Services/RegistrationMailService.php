<?php

namespace App\Services;

use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class RegistrationMailService
{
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

        try {
            Mail::html($html, function ($message) use ($email, $subject, $appName) {
                $message->to($email)
                    ->subject($subject);
                
                $fromAddress = config('mail.from.address') ?: 'no-reply@smcloudit.com';
                $fromName = config('mail.from.name') ?: $appName;
                $message->from($fromAddress, $fromName);
            });

            Log::info("OTP email sent successfully to {$email}. Code: {$otp}");
            return ['success' => true, 'email_sent' => true, 'message' => 'Verification code sent to your Gmail.'];
        } catch (\Throwable $e) {
            Log::error("Failed sending OTP to {$email}: " . $e->getMessage() . " | OTP was: {$otp}");
            return [
                'success' => true,
                'email_sent' => false,
                'dev_otp' => $otp,
                'message' => 'Verification code generated. (SMTP Notice: Check log or use dev OTP)',
            ];
        }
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

        try {
            Mail::html($html, function ($message) use ($email, $subject, $appName) {
                $message->to($email)
                    ->subject($subject);
                
                $fromAddress = config('mail.from.address') ?: 'no-reply@smcloudit.com';
                $fromName = config('mail.from.name') ?: $appName;
                $message->from($fromAddress, $fromName);
            });

            Log::info("Credentials email sent successfully to {$email} for username: {$username}");
            return ['success' => true, 'email_sent' => true];
        } catch (\Throwable $e) {
            Log::error("Failed sending credentials to {$email}: " . $e->getMessage());
            return ['success' => true, 'email_sent' => false, 'error' => $e->getMessage()];
        }
    }
}
