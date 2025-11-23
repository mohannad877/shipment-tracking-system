<?php

namespace App\Providers;

use App\Models\SystemSetting;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\ServiceProvider;

class MailConfigServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        // Load mail configuration from database
        try {
            if (SystemSetting::where('key', 'use_custom_smtp')->exists() && SystemSetting::get('use_custom_smtp', false, 'boolean')) {
                Config::set('mail.default', 'smtp');
                Config::set('mail.mailers.smtp.host', SystemSetting::get('mail_host'));
                Config::set('mail.mailers.smtp.port', SystemSetting::get('mail_port', 587));
                Config::set('mail.mailers.smtp.username', SystemSetting::get('mail_username'));
                Config::set('mail.mailers.smtp.password', SystemSetting::get('mail_password'));
                Config::set('mail.mailers.smtp.encryption', SystemSetting::get('mail_encryption', 'tls'));
                Config::set('mail.from.address', SystemSetting::get('mail_from_address'));
                Config::set('mail.from.name', SystemSetting::get('mail_from_name', config('app.name')));
            } else {
                // If custom SMTP is disabled, fallback to 'log' driver to prevent errors from broken .env defaults
                // This effectively "disables" email sending if the user hasn't configured it in .env properly
                Config::set('mail.default', 'log');
            }
        } catch (\Exception $e) {
            // If table doesn't exist yet (during migration), silently fail
        }
    }
}
