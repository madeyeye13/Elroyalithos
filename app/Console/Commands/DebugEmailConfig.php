<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Config;

class DebugEmailConfig extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'email:debug';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Debug email configuration';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Email Configuration Debug');
        $this->info('========================');
        
        // Check mail configuration
        $this->info('Mail Driver: ' . config('mail.default'));
        $this->info('Mail Host: ' . config('mail.mailers.smtp.host'));
        $this->info('Mail Port: ' . config('mail.mailers.smtp.port'));
        $this->info('Mail Username: ' . config('mail.mailers.smtp.username'));
        $this->info('Mail Encryption: ' . config('mail.mailers.smtp.encryption'));
        $this->info('Mail From Address: ' . config('mail.from.address'));
        $this->info('Mail From Name: ' . config('mail.from.name'));
        $this->info('Admin Email: ' . config('mail.admin_email', 'Not set'));
        
        // Check environment variables
        $this->newLine();
        $this->info('Environment Variables:');
        $this->info('MAIL_MAILER: ' . env('MAIL_MAILER'));
        $this->info('MAIL_HOST: ' . env('MAIL_HOST'));
        $this->info('MAIL_PORT: ' . env('MAIL_PORT'));
        $this->info('MAIL_USERNAME: ' . env('MAIL_USERNAME'));
        $this->info('MAIL_FROM_ADDRESS: ' . env('MAIL_FROM_ADDRESS'));
        
        // Test email sending
        $this->newLine();
        if ($this->confirm('Do you want to send a test email?')) {
            $testEmail = $this->ask('Enter test email address');
            
            try {
                Mail::raw('This is a test email from Laravel', function ($message) use ($testEmail) {
                    $message->to($testEmail)
                           ->subject('Test Email');
                });
                
                $this->info('Test email sent successfully to: ' . $testEmail);
            } catch (\Exception $e) {
                $this->error('Failed to send test email: ' . $e->getMessage());
            }
        }
        
        return 0;
    }
}