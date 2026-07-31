<?php

namespace App\Console\Commands;

use App\Models\Product;
use App\Models\Partner;
use Illuminate\Console\Command;

class BackfillSlugs extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:backfill-slugs';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Génère un slug pour les produits et partenaires qui n\'en ont pas encore';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        foreach ([Product::class, Partner::class] as $modelClass) {
            $models = $modelClass::withTrashed()->whereNull('slug')->get();

            $this->info("{$modelClass} : {$models->count()} enregistrement(s) à traiter.");

            foreach ($models as $model) {
                $model->slug = $model->generateUniqueSlug();
                $model->saveQuietly();
                $this->line("  - #{$model->getKey()} → {$model->slug}");
            }
        }

        $this->info('Backfill terminé.');
    }
}
