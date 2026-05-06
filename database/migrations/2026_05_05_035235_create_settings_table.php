<?php

declare(strict_types=1);

use App\Models\Setting;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public final function up(): void
    {
        Schema::create(Setting::DATABASE_TABLE, function (Blueprint $table) {
            $table->uuid(Setting::ID)->primary();
            $table->string(Setting::KEY)->unique();
            $table->text(Setting::VALUE)->nullable();
            $table->string(Setting::GROUP)->default('general');
            $table->string(Setting::TYPE)->default('text');
            $table->integer(Setting::SORT_ORDER)->default(0);
            $table->timestamps();

            $table->index(Setting::KEY);
            $table->index(Setting::GROUP);
            $table->index(Setting::SORT_ORDER);
        });
    }

    public final function down(): void
    {
        Schema::dropIfExists(Setting::DATABASE_TABLE);
    }
};
