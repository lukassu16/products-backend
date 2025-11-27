<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use App\Services\ImportService;
use Throwable;

class ImportProductsCommand extends Command
{
    protected $signature = 'products:import';
    protected $description = 'Import CSV files from storage/imports';

    public function handle(ImportService $importService): int
    {
        DB::beginTransaction();

        try {
            $result = $importService->importData();

            foreach ($result as $line) {
                $this->info($line);
            }

            DB::commit();
            return Command::SUCCESS;
        } catch (Throwable $e) {
            DB::rollBack();

            $this->error($e->getMessage());
            return Command::FAILURE;
        }
    }
}
