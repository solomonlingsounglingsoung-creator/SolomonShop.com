
<?php

use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        // Payment columns already exist in orders table.
    }

    public function down(): void
    {
        // Keep existing payment data safe.
    }
};
