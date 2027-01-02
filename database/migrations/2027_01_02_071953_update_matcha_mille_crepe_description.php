<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        DB::table('products')
            ->where('name', 'Matcha Mille Crepe')
            ->where('description', 'Dua puluh lapisan krep tipis dengan krim matcha ringan yang tidak mudah enek.')
            ->update([
                'description' => 'Dua puluh lapisan krep tipis yang dirangkai dengan krim matcha Uji ringan, menghasilkan tekstur lembut dan rasa manis yang seimbang di setiap gigitan.',
            ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::table('products')
            ->where('name', 'Matcha Mille Crepe')
            ->where('description', 'Dua puluh lapisan krep tipis yang dirangkai dengan krim matcha Uji ringan, menghasilkan tekstur lembut dan rasa manis yang seimbang di setiap gigitan.')
            ->update([
                'description' => 'Dua puluh lapisan krep tipis dengan krim matcha ringan yang tidak mudah enek.',
            ]);
    }
};
