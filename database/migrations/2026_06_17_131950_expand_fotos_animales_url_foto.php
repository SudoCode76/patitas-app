<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement('ALTER TABLE fotos_animales ALTER COLUMN url_foto TYPE TEXT');
    }

    public function down(): void
    {
        DB::statement('ALTER TABLE fotos_animales ALTER COLUMN url_foto TYPE VARCHAR(255)');
    }
};
