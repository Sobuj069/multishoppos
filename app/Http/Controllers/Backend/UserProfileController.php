<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\RegistrationMailService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class UserProfileController extends Controller
{
    public function index()
    {
        $data = User::where('id', Auth::user()->id)->first();
        return view('backend.pages.profile.index', compact('data'));
    }

    public function update(Request $request)
    {
        $user = Auth::user();
        if (!$user) {
            return redirect()->back();
        }

        $request->validate([
            'name'  => 'required|string|max:120',
            'email' => 'required|email',
            'phone' => 'required',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:4096',
        ]);

        $user->name = $request->name;
        $user->email = $request->email;
        $user->phone = $request->phone;

        if ($request->hasFile('image')) {
            if ($user->hasUploadedImage()) {
                @unlink(public_path('uploads/users/' . $user->image));
            }
            $image = $request->file('image');
            $destinationPath = public_path('uploads/users');
            if (!is_dir($destinationPath)) {
                @mkdir($destinationPath, 0755, true);
            }
            $name = time() . '-' . mt_rand(1000, 999999) . '-' . Str::slug($user->name ?: 'user') . '.' . $image->getClientOriginalExtension();
            $image->move($destinationPath, $name);
            $user->image = $name;
        } elseif ($request->filled('avatar_preset') && array_key_exists($request->avatar_preset, User::systemAvatarPresets())) {
            if ($user->hasUploadedImage()) {
                @unlink(public_path('uploads/users/' . $user->image));
            }
            $user->image = $request->avatar_preset;
        }

        $user->save();

        session()->flash('success', __('User Information updated successfully!'));
        return redirect()->back();
    }

    /**
     * Update User Photo or System-Generated Avatar Preset (AJAX & Form Compatible)
     */
    public function updateAvatar(Request $request)
    {
        $user = Auth::user();
        if (!$user) {
            return response()->json(['status' => 'error', 'message' => 'Unauthorized'], 401);
        }

        if ($request->hasFile('image')) {
            $request->validate([
                'image' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:4096',
            ]);

            if ($user->hasUploadedImage()) {
                @unlink(public_path('uploads/users/' . $user->image));
            }

            $image = $request->file('image');
            $destinationPath = public_path('uploads/users');
            if (!is_dir($destinationPath)) {
                @mkdir($destinationPath, 0755, true);
            }
            $name = time() . '-' . mt_rand(1000, 999999) . '-' . Str::slug($user->name ?: 'user') . '.' . $image->getClientOriginalExtension();
            $image->move($destinationPath, $name);
            $user->image = $name;
            $user->save();
        } elseif ($request->filled('avatar_preset')) {
            $presetKey = trim($request->avatar_preset);
            $presets = User::systemAvatarPresets();
            if (!array_key_exists($presetKey, $presets)) {
                return response()->json([
                    'status'  => 'error',
                    'message' => __('Invalid avatar style selected.'),
                ], 422);
            }

            if ($user->hasUploadedImage()) {
                @unlink(public_path('uploads/users/' . $user->image));
            }

            $user->image = $presetKey;
            $user->save();
        } else {
            return response()->json([
                'status'  => 'error',
                'message' => __('Please select a system avatar or upload an image file.'),
            ], 422);
        }

        $freshUser = $user->fresh();
        $msg = __('Avatar updated successfully!');

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'status'         => 'success',
                'message'        => $msg,
                'avatar_url'     => $freshUser->getAvatarUrl(),
                'image_val'      => $freshUser->image,
                'has_configured' => $freshUser->hasAvatarConfigured(),
                'user_name'      => $freshUser->name,
            ]);
        }

        session()->flash('success', $msg);
        return redirect()->back();
    }

    /**
     * Send 6-Digit OTP to user's authentic Gmail for password change
     */
    public function sendPasswordOtp(Request $request)
    {
        $user = Auth::user();
        if (!$user) {
            return response()->json(['status' => 'error', 'message' => 'Unauthorized'], 401);
        }

        if (env('APP_MODE') == 'demo' && in_array($user->email, ['demopos@smcloud.com', 'admin@admin.com'])) {
            return response()->json(['status' => 'error', 'message' => __('This Feature is not available for default demo account')], 403);
        }

        $request->validate([
            'password' => 'required',
            'new_password' => 'required|min:6|same:con_password',
        ], [
            'password.required' => 'বর্তমান পাসওয়ার্ড লিখুন।',
            'new_password.required' => 'নতুন পাসওয়ার্ড লিখুন।',
            'new_password.min' => 'নতুন পাসওয়ার্ড কমপক্ষে ৬ অক্ষরের হতে হবে।',
            'new_password.same' => 'নতুন পাসওয়ার্ড এবং কনফার্ম পাসওয়ার্ড মিলছে না।',
        ]);

        if (!Hash::check($request->password, $user->password)) {
            return response()->json([
                'status' => 'error',
                'message' => 'আপনার বর্তমান পাসওয়ার্ডটি সঠিক নয়!',
            ], 422);
        }

        if (Hash::check($request->new_password, $user->password)) {
            return response()->json([
                'status' => 'error',
                'message' => 'নতুন পাসওয়ার্ড অবশ্যই আগের পাসওয়ার্ডের চেয়ে ভিন্ন হতে হবে!',
            ], 422);
        }

        // Generate 6-digit OTP
        $otp = (string) mt_rand(100000, 999999);
        $cacheKey = 'pwd_change_otp_' . $user->id;

        Cache::put($cacheKey, [
            'otp' => $otp,
            'new_password' => $request->new_password,
            'user_id' => $user->id,
        ], 600); // 10 minutes

        $mailRes = RegistrationMailService::sendPasswordChangeOtp($user->email, $user->name, $otp);

        if (empty($mailRes['email_sent'])) {
            return response()->json([
                'status' => 'error',
                'message' => 'জিমেইলে ভেরিফিকেশন কোড পাঠানো সম্ভব হয়নি (' . ($mailRes['error'] ?? 'SMTP Error') . ')। অনুগ্রহ করে সার্ভারের মেইল কনফিগারেশন চেক করুন।',
            ], 422);
        }

        // Mask email: johirulislams341@gmail.com -> j***1@gmail.com
        $emailParts = explode('@', $user->email);
        $prefix = $emailParts[0];
        $maskedPrefix = strlen($prefix) > 2 ? substr($prefix, 0, 2) . '***' . substr($prefix, -1) : $prefix . '***';
        $maskedEmail = $maskedPrefix . '@' . ($emailParts[1] ?? 'gmail.com');

        return response()->json([
            'status' => 'success',
            'message' => "আপনার জিমেইলে ({$maskedEmail}) ৬-ডিজিটের ভেরিফিকেশন কোড পাঠানো হয়েছে।",
            'masked_email' => $maskedEmail,
        ]);
    }

    /**
     * Verify OTP & Change Password
     */
    public function changePassword(Request $request)
    {
        $user = Auth::user();
        if (!$user) {
            return response()->json(['status' => 'error', 'message' => 'Unauthorized'], 401);
        }

        if (env('APP_MODE') == 'demo' && in_array($user->email, ['demopos@smcloud.com', 'admin@admin.com'])) {
            if ($request->ajax()) {
                return response()->json(['status' => 'error', 'message' => __('This Feature is not available for default demo account')], 403);
            }
            session()->flash('error', __('This Feature is not available for default demo account'));
            return back();
        }

        // If OTP is not passed yet, handle request as OTP request
        if (!$request->filled('otp')) {
            $otpResponse = $this->sendPasswordOtp($request);
            if ($request->ajax()) {
                return $otpResponse;
            }
            $data = $otpResponse->getData(true);
            if (($data['status'] ?? '') === 'success') {
                session()->flash('show_otp_modal', true);
                session()->flash('otp_message', $data['message']);
                session()->flash('masked_email', $data['masked_email'] ?? '');
                session()->put('pending_pwd_change', [
                    'password' => $request->password,
                    'new_password' => $request->new_password,
                ]);
            } else {
                session()->flash('error', $data['message'] ?? 'Error');
            }
            return back();
        }

        // Validate OTP
        $request->validate([
            'otp' => 'required|string|size:6',
        ], [
            'otp.required' => '৬-ডিজিটের ভেরিফিকেশন কোড লিখুন।',
            'otp.size' => 'ভেরিফিকেশন কোডটি অবশ্যই ৬ সংখ্যার হতে হবে।',
        ]);

        $cacheKey = 'pwd_change_otp_' . $user->id;
        $cached = Cache::get($cacheKey);

        if (!$cached) {
            $msg = 'ভেরিফিকেশন কোডের মেয়াদ শেষ হয়ে গেছে বা পাওয়া যায়নি। দয়া করে আবার কোড পাঠান।';
            if ($request->ajax()) {
                return response()->json(['status' => 'error', 'message' => $msg], 422);
            }
            session()->flash('error', $msg);
            return back();
        }

        if (trim($cached['otp']) !== trim($request->otp)) {
            $msg = 'ভেরিফিকেশন কোডটি সঠিক নয়! অনুগ্রহ করে জিমেইল চেক করে পুনরায় চেষ্টা করুন।';
            if ($request->ajax()) {
                return response()->json(['status' => 'error', 'message' => $msg], 422);
            }
            session()->flash('error', $msg);
            return back();
        }

        $newPassword = $request->new_password ?: ($cached['new_password'] ?? null);
        if (!$newPassword || strlen($newPassword) < 6) {
            return response()->json(['status' => 'error', 'message' => 'নতুন পাসওয়ার্ড পাওয়া যায়নি বা অবৈধ। দয়া করে আবার চেষ্টা করুন।'], 422);
        }

        // OTP is verified! Clear cache
        Cache::forget($cacheKey);
        session()->forget('pending_pwd_change');

        // Update password
        User::where('id', $user->id)->update([
            'password' => Hash::make($newPassword),
        ]);

        // Send confirmation email
        RegistrationMailService::sendPasswordChangedNotification($user->email, $user->name);

        $successMsg = 'অভিনন্দন! আপনার পাসওয়ার্ড সফলভাবে পরিবর্তিত হয়েছে।';
        if ($request->ajax()) {
            return response()->json([
                'status' => 'success',
                'message' => $successMsg,
            ]);
        }

        session()->flash('success', $successMsg);
        return back();
    }
}
