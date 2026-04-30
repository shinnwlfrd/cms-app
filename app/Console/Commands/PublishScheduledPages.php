<?php

namespace App\Console\Commands;

use App\Models\Page;
use Illuminate\Console\Command;

class PublishScheduledPages extends Command
{
    protected $signature = 'pages:publish-scheduled';

    protected $description = 'Publish halaman yang dijadwalkan dan sudah melewati waktu published_at';

    public function handle(): int
    {
        $pages = Page::where('status', 'draft')
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now())
            ->get();

        if ($pages->isEmpty()) {
            $this->info('Tidak ada halaman yang perlu dipublikasikan.');
            return self::SUCCESS;
        }

        foreach ($pages as $page) {
            /** @var Page $page */
            $page->update(['status' => 'published']);
            $this->info("✓ Dipublikasikan: {$page->title} (ID: {$page->id})");
        }

        $this->info("Total: {$pages->count()} halaman dipublikasikan.");

        return self::SUCCESS;
    }
}
