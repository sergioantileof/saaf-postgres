<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class VaultSecretsServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // DB desde /storage/secrets/db.php (si existe)
        $dbFile = storage_path('secrets/db.php');
        if (is_file($dbFile)) {
            $db = include $dbFile;
            if (is_array($db)) {
                config([
                    'database.connections.mysql.host'     => $db['host']     ?? config('database.connections.mysql.host'),
                    'database.connections.mysql.database' => $db['database'] ?? config('database.connections.mysql.database'),
                    'database.connections.mysql.username' => $db['username'] ?? config('database.connections.mysql.username'),
                    'database.connections.mysql.password' => $db['password'] ?? config('database.connections.mysql.password'),
                ]);
            }
        }

        // Passport keys desde /storage/secrets/*.key (si existen)
        $priv = storage_path('secrets/passport_private.key');
        $pub  = storage_path('secrets/passport_public.key');
        if (is_file($priv) && is_file($pub)) {
            $privKey = @file_get_contents($priv);
            $pubKey  = @file_get_contents($pub);
            if ($privKey && $pubKey) {
                config([
                    'passport.private_key' => $privKey,
                    'passport.public_key'  => $pubKey,
                ]);
            }
        }
    }
}
