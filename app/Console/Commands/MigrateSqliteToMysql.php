<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class MigrateSqliteToMysql extends Command
{
    protected $signature = 'migrate:sqlite-to-mysql';
    protected $description = 'Migrer les données de SQLite vers MySQL';

    public function handle()
    {
        $this->info('🚀 Début de la migration SQLite → MySQL...');

        // Configuration de la connexion SQLite
        config(['database.connections.sqlite_old' => [
            'driver' => 'sqlite',
            'database' => database_path('database.sqlite'),
            'prefix' => '',
        ]]);

        try {
            // Récupérer toutes les tables de SQLite (sauf migrations et sqlite_sequence)
            $tables = DB::connection('sqlite_old')
                ->select("SELECT name FROM sqlite_master WHERE type='table' AND name NOT LIKE 'sqlite_%'");

            foreach ($tables as $table) {
                $tableName = $table->name;
                
                // Ignorer la table migrations
                if ($tableName === 'migrations') {
                    continue;
                }

                $this->info("📊 Migration de la table: {$tableName}");

                // Vérifier si la table existe dans MySQL
                if (!Schema::connection('mysql')->hasTable($tableName)) {
                    $this->warn("⚠️  La table {$tableName} n'existe pas dans MySQL. Ignorée.");
                    continue;
                }

                // Récupérer toutes les données de SQLite
                $data = DB::connection('sqlite_old')->table($tableName)->get();

                if ($data->isEmpty()) {
                    $this->info("   ℹ️  Table {$tableName} vide, rien à migrer.");
                    continue;
                }

                // Vider la table MySQL avant insertion
                DB::connection('mysql')->table($tableName)->truncate();

                // Insérer les données par lots de 100
                $chunks = $data->chunk(100);
                $total = $data->count();
                $processed = 0;

                foreach ($chunks as $chunk) {
                    DB::connection('mysql')->table($tableName)->insert(
                        $chunk->toArray()
                    );
                    $processed += $chunk->count();
                    $this->info("   ✅ {$processed}/{$total} lignes migrées");
                }

                $this->info("✨ Table {$tableName} migrée avec succès! ({$total} lignes)");
            }

            $this->info('');
            $this->info('🎉 Migration terminée avec succès!');
            
        } catch (\Exception $e) {
            $this->error('❌ Erreur lors de la migration: ' . $e->getMessage());
            return 1;
        }

        return 0;
    }
}