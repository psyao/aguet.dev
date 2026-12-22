<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * What Velox left behind, kept after the move to Kami so a revert could read it (#38). A fresh database never had
     * any of it: Velox's own migrations and `contact_messages`' are gone.
     */
    public function up(): void
    {
        // Tables holding a foreign key go before the ones they point to.
        foreach ([
            'velox_entry_term',
            'velox_entry_relations',
            'velox_entries',
            'velox_terms',
            'velox_media_items',
            'velox_folders',
            'velox_menu_items',
            'velox_redirects',
            'velox_settings',
            'contact_messages',
        ] as $table) {
            Schema::dropIfExists($table);
        }

        // Velox's Role and second factor: Kami keeps them in `kami_role_user` and `kami_user_mfa`.
        foreach (['role', 'app_authentication_secret', 'app_authentication_recovery_codes'] as $column) {
            if (Schema::hasColumn('users', $column)) {
                Schema::table('users', fn (Blueprint $table) => $table->dropColumn($column));
            }
        }
    }

    public function down(): void
    {
        // One-way: a backup restores them.
    }
};
