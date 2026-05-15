<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;
use App\Mail\PrompterStatusMail;

class TestEmailCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'mail:test {email : The email address to send the test email to} {--type=approved : The type of email to send (approved/rejected)}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send a test email to verify email configuration';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $email = $this->argument('email');
        $type = $this->option('type');

        if (!in_array($type, ['approved', 'rejected'])) {
            $this->error('Type must be either "approved" or "rejected"');
            return 1;
        }

        try {
            $this->info("Sending {$type} email to {$email}...");
            
            // Enable verbose output for debugging
            \Illuminate\Support\Facades\Log::info('Attempting to send email', [
                'to' => $email,
                'type' => $type,
                'config' => [
                    'driver' => config('mail.default'),
                    'host' => config('mail.mailers.smtp.host'),
                    'port' => config('mail.mailers.smtp.port'),
                    'encryption' => config('mail.mailers.smtp.encryption'),
                    'username' => config('mail.mailers.smtp.username'),
                ]
            ]);
            
            // Test SMTP connection
            $transport = new \Swift_SmtpTransport(
                config('mail.mailers.smtp.host'),
                config('mail.mailers.smtp.port'),
                config('mail.mailers.smtp.encryption')
            );
            
            $transport->setUsername(config('mail.mailers.smtp.username'));
            $transport->setPassword(env('MAIL_PASSWORD'));
            
            // Test SMTP connection
            $smtp = new \Swift_SmtpTransport(
                config('mail.mailers.smtp.host'),
                config('mail.mailers.smtp.port'),
                config('mail.mailers.smtp.encryption')
            );
            $smtp->setUsername(config('mail.mailers.smtp.username'));
            $smtp->setPassword(env('MAIL_PASSWORD'));
            
            $mailer = new \Swift_Mailer($smtp);
            $mailer->getTransport()->start();
            
            // If we get here, the SMTP connection is good
            $this->info('SMTP connection successful!');
            
            // Now try sending the actual email
            $result = Mail::to($email)->send(new PrompterStatusMail($email, $type));
            
            if ($result) {
                $this->info('Email sent successfully!');
                $this->info('Check your email inbox (and spam folder) to verify the email was received.');
                return 0;
            } else {
                $this->error('Email was not sent. No error was thrown, but the email was not delivered.');
                return 1;
            }
            
        } catch (\Swift_TransportException $e) {
            $this->error('SMTP Connection Error: ' . $e->getMessage());
            $this->error('This is usually a connection or authentication issue.');
        } catch (\Exception $e) {
            $this->error('Failed to send email: ' . $e->getMessage());
            $this->error('File: ' . $e->getFile() . ':' . $e->getLine());
        }
        
        // Show current mail configuration
        $this->info("\nCurrent mail configuration:");
        $this->info("APP_ENV=" . env('APP_ENV'));
        $this->info("APP_DEBUG=" . env('APP_DEBUG'));
        $this->info("MAIL_MAILER=" . config('mail.default'));
        $this->info("MAIL_HOST=" . config('mail.mailers.smtp.host'));
        $this->info("MAIL_PORT=" . config('mail.mailers.smtp.port'));
        $this->info("MAIL_USERNAME=" . config('mail.mailers.smtp.username'));
        $this->info("MAIL_ENCRYPTION=" . config('mail.mailers.smtp.encryption'));
        $this->info("MAIL_FROM_ADDRESS=" . config('mail.from.address'));
        $this->info("MAIL_FROM_NAME=" . config('mail.from.name'));
        
        // Check if we can resolve the mailer
        try {
            $mailer = app('mailer');
            $this->info("\nMailer resolved successfully: " . get_class($mailer));
        } catch (\Exception $e) {
            $this->error("\nFailed to resolve mailer: " . $e->getMessage());
        }
        
        return 1;
    }
}
