<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\License;
use Illuminate\Support\Facades\Mail;
use App\Mail\NotificationMail;

class MailLicenseReminders extends Command
{
    protected $signature = 'mail:license-reminders';
    protected $description = 'Send expiring/expired license reminder emails';

    public function handle(): int
    {
        $today = now()->startOfDay();

        // Expiring in 30 days
        $soon = License::whereDate('end_date', $today->copy()->addDays(30))->get();
        foreach ($soon as $lic) {
            Mail::to($lic->user)->queue(
                new NotificationMail(
                    'License expiring soon',
                    'Your license is expiring in 30 days',
                    [
                        'Product: '.$lic->product->name,
                        'End date: '.$lic->end_date->format('Y-m-d'),
                    ],
                    'Extend license',
                    route('dashboard')
                )
            );
        }

        // Expired today
        $expired = License::whereDate('end_date', $today)->get();
        foreach ($expired as $lic) {
            Mail::to($lic->user)->queue(
                new NotificationMail(
                    'License expired',
                    'Your license has expired',
                    [
                        'Product: '.$lic->product->name,
                        'End date: '.$lic->end_date->format('Y-m-d'),
                    ],
                    'Renew license',
                    route('dashboard')
                )
            );
        }

        $this->info('Reminder mails sent: '.$soon->count().' expiring, '.$expired->count().' expired.');
        return self::SUCCESS;
    }
}