<?php

namespace App\Console\Commands;

use App\Models\ContactMessage;
use App\Models\DemoRequest;
use Illuminate\Console\Command;

class PruneOldLeads extends Command
{
    protected $signature = 'atia:prune-leads {--days=365 : Silinecek kayıtların gün cinsinden saklama süresi}';

    protected $description = 'KVKK saklama süresi dolan eski demo ve iletişim kayıtlarını temizler.';

    public function handle(): int
    {
        $days = max(1, (int) $this->option('days'));
        $cutoff = now()->subDays($days);

        $deletedDemos = DemoRequest::where('created_at', '<', $cutoff)->delete();
        $deletedContacts = ContactMessage::where('created_at', '<', $cutoff)->delete();

        $this->info("KVKK temizliği tamamlandı: {$deletedDemos} demo ve {$deletedContacts} iletişim kaydı silindi.");

        return self::SUCCESS;
    }
}
