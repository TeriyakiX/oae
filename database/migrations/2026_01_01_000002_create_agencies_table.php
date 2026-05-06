<?php

declare(strict_types=1);

use App\Models\Agency;
use App\Enums\Agency\AgencyBadgeEnum;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public final function up(): void
    {
        Schema::create(Agency::DATABASE_TABLE, function (Blueprint $table) {
            $table->uuid(Agency::ID)->primary();

            $table->string(Agency::NAME);
            $table->string(Agency::SLUG)->unique();
            $table->text(Agency::DESCRIPTION)->nullable();
            $table->string(Agency::TAGLINE)->nullable();
            $table->string(Agency::BADGE_TYPE)->nullable();
            $table->integer(Agency::YEAR_FOUNDED)->nullable();
            $table->string(Agency::UNITS_SOLD)->nullable();
            $table->decimal(Agency::GOOGLE_RATING, 3, 1)->nullable();
            $table->string(Agency::GOOGLE_REVIEWS_COUNT)->nullable();
            $table->json(Agency::SPECS)->nullable();

            $table->string(Agency::WEBSITE)->nullable();
            $table->string(Agency::EMAIL)->nullable();
            $table->string(Agency::PHONE)->nullable();
            $table->text(Agency::ADDRESS)->nullable();

            $table->integer(Agency::SORT_ORDER)->default(0);
            $table->boolean(Agency::IS_ACTIVE)->default(true);

            $table->timestamps();
            $table->softDeletes();

            $table->index(Agency::SLUG);
            $table->index(Agency::IS_ACTIVE);
            $table->index(Agency::SORT_ORDER);
        });
    }

    public final function down(): void
    {
        Schema::dropIfExists(Agency::DATABASE_TABLE);
    }
};
