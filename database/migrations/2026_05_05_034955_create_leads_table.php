<?php

declare(strict_types=1);

use App\Models\Lead;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public final function up(): void
    {
        Schema::create(Lead::DATABASE_TABLE, function (Blueprint $table) {
            $table->uuid(Lead::ID)->primary();

            $table->string(Lead::NAME);
            $table->string(Lead::PHONE);
            $table->string(Lead::EMAIL)->nullable();
            $table->text(Lead::MESSAGE)->nullable();
            $table->string(Lead::AGENCY_NAME)->nullable();
            $table->string(Lead::STATUS)->default('new');
            $table->ipAddress(Lead::IP)->nullable();
            $table->text(Lead::USER_AGENT)->nullable();

            $table->boolean(Lead::EMAIL_SENT)->default(false);
            $table->boolean(Lead::AMO_SENT)->default(false);
            $table->timestamp(Lead::PROCESSED_AT)->nullable();

            $table->timestamps();
            $table->softDeletes();

            $table->index(Lead::STATUS);
            $table->index(Lead::CREATED_AT);
            $table->index(Lead::EMAIL_SENT);
        });
    }

    public final function down(): void
    {
        Schema::dropIfExists(Lead::DATABASE_TABLE);
    }
};
