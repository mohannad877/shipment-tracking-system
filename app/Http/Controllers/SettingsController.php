<?php

namespace App\Http\Controllers;

use App\Models\SystemSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Config;

class SettingsController extends Controller
{
    /**
     * Show the settings form
     */
    public function edit()
    {
        $settings = [
            'use_custom_smtp' => SystemSetting::get('use_custom_smtp', false, 'boolean'),
            'mail_host' => SystemSetting::get('mail_host', ''),
            'mail_port' => SystemSetting::get('mail_port', '587'),
            'mail_username' => SystemSetting::get('mail_username', ''),
            'mail_password' => SystemSetting::get('mail_password', ''),
            'mail_encryption' => SystemSetting::get('mail_encryption', 'tls'),
            'mail_from_address' => SystemSetting::get('mail_from_address', ''),
            'mail_from_name' => SystemSetting::get('mail_from_name', config('app.name')),
        ];

        return view('settings.edit', compact('settings'));
    }

    /**
     * Update the settings
     */
    public function update(Request $request)
    {
        $validated = $request->validate([
            'use_custom_smtp' => 'nullable|boolean',
            'mail_host' => 'required_if:use_custom_smtp,1|nullable|string|max:255',
            'mail_port' => 'required_if:use_custom_smtp,1|nullable|integer|min:1|max:65535',
            'mail_username' => 'nullable|email|max:255',
            'mail_password' => 'nullable|string|max:255',
            'mail_encryption' => 'required_if:use_custom_smtp,1|nullable|in:tls,ssl',
            'mail_from_address' => 'required_if:use_custom_smtp,1|nullable|email|max:255',
            'mail_from_name' => 'required_if:use_custom_smtp,1|nullable|string|max:255',
        ]);

        // Handle checkbox being unchecked (not present in request)
        $useCustomSmtp = $request->has('use_custom_smtp');
        SystemSetting::set('use_custom_smtp', $useCustomSmtp, 'boolean');

        if ($useCustomSmtp) {
            foreach ($validated as $key => $value) {
                if ($key === 'use_custom_smtp')
                    continue;
                $type = $key === 'mail_port' ? 'integer' : 'string';
                if ($value !== null) {
                    SystemSetting::set($key, $value, $type);
                }
            }
        }

        // Update runtime config
        $this->updateMailConfig();

        return redirect()->route('settings.edit')
            ->with('success', 'تم حفظ الإعدادات بنجاح');
    }

    /**
     * Test email configuration
     */
    public function testEmail(Request $request)
    {
        $request->validate([
            'test_email' => 'required|email',
        ]);

        try {
            \Mail::raw('هذه رسالة تجريبية من نظام تتبع الحمولة.', function ($message) use ($request) {
                $message->to($request->test_email)
                    ->subject('اختبار إعدادات البريد الإلكتروني');
            });

            return back()->with('success', 'تم إرسال البريد التجريبي بنجاح');
        } catch (\Exception $e) {
            return back()->with('error', 'فشل إرسال البريد: ' . $e->getMessage());
        }
    }

    /**
     * Update mail configuration at runtime
     */
    protected function updateMailConfig()
    {
        if (SystemSetting::get('use_custom_smtp', false, 'boolean')) {
            Config::set('mail.default', 'smtp');
            Config::set('mail.mailers.smtp.host', SystemSetting::get('mail_host'));
            Config::set('mail.mailers.smtp.port', SystemSetting::get('mail_port', 587));
            Config::set('mail.mailers.smtp.username', SystemSetting::get('mail_username'));
            Config::set('mail.mailers.smtp.password', SystemSetting::get('mail_password'));
            Config::set('mail.mailers.smtp.encryption', SystemSetting::get('mail_encryption', 'tls'));
            Config::set('mail.from.address', SystemSetting::get('mail_from_address'));
            Config::set('mail.from.name', SystemSetting::get('mail_from_name'));
        }
        // If disabled, we don't set anything, letting Laravel use .env defaults
    }
}
