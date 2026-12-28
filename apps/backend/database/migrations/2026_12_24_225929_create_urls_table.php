<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement('
            CREATE TABLE urls (
                id bigserial NOT NULL,
                original_url text NOT NULL,
                short_code varchar(7) PRIMARY KEY,
                created_at timestamp(0),
                updated_at timestamp(0)
            ) PARTITION BY HASH (short_code)
        ');

        for ($i = 0; $i < 16; $i++) {
            DB::statement("
                CREATE TABLE urls_{$i} PARTITION OF urls
                FOR VALUES WITH (MODULUS 16, REMAINDER {$i})
            ");
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('urls');
    }
};
