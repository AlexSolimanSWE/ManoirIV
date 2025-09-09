<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\File;
use Illuminate\Support\Facades\Storage;

class MigratePdfFiles extends Command
{
    protected $signature = 'migrate:pdfs';
    protected $description = 'Migrate existing PDF files into the database as binary data';

    public function handle()
    {
        $this->info('Starting migration of PDFs to binary format...');

        $files = File::whereNull('file_data')->whereNotNull('path')->get();
        $count = 0;

        foreach ($files as $file) {
            $filePath = storage_path('app/private/pdf_doc_utiles/' . $file->path);

            if (file_exists($filePath)) {
                $binaryData = file_get_contents($filePath);
                $file->update(['file_data' => $binaryData]);

                $count++;
                $this->info("Migrated: {$file->title}");
            } else {
                $this->warn("File missing: {$file->path}");
            }
        }

        $this->info("Migration complete! {$count} files moved to database.");
    }
}
