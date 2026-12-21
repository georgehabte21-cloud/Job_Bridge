
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('company_members', function (Blueprint $table) {
            $table->id();

            $table->foreignId('company_id')
                ->constrained('companies')
                ->cascadeOnDelete();

            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->foreignId('added_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->string('status')->default('active')->index();

            $table->timestamps();

            $table->unique(['company_id', 'user_id']);
        });

        DB::table('companies')
            ->whereNotNull('user_id')
            ->select('id', 'user_id', 'created_at', 'updated_at')
            ->orderBy('id')
            ->each(function ($company) {
                DB::table('company_members')->insertOrIgnore([
                    'company_id' => $company->id,
                    'user_id' => $company->user_id,
                    'status' => 'active',
                    'created_at' => $company->created_at,
                    'updated_at' => $company->updated_at,
                ]);
            });
    }

    public function down(): void
    {
        Schema::dropIfExists('company_members');
    }
};
