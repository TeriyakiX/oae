<?php

declare(strict_types=1);

use App\Models\Admin;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public final function up(): void
    {
        Schema::create(Admin::DATABASE_TABLE, function (Blueprint $table) {
            $table->uuid(Admin::ID)->primary();
            $table->string(Admin::NAME);
            $table->string(Admin::EMAIL)->unique();
            $table->string(Admin::PASSWORD);
            $table->string(Admin::ROLE)->default('admin');
            $table->rememberToken();
            $table->timestamps();
            $table->softDeletes();

            $table->index(Admin::EMAIL);
            $table->index(Admin::ROLE);
        });
    }

    public final function down(): void
    {
        Schema::dropIfExists(Admin::DATABASE_TABLE);
    }
};
