
<?php

use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        // user_id already exists in orders table.
    }

    public function down(): void
    {
        // Keep existing user_id data safe.
    }
};
