<?php

declare(strict_types=1);

use App\Models\Article;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public final function up(): void
    {
        Schema::create(Article::DATABASE_TABLE, function (Blueprint $table) {
            $table->uuid(Article::ID)->primary();

            $table->string(Article::TITLE);
            $table->string(Article::SLUG)->unique();
            $table->longText(Article::CONTENT);
            $table->text(Article::EXCERPT)->nullable();
            $table->string(Article::AUTHOR)->nullable();
            $table->string(Article::CATEGORY)->nullable();
            $table->string(Article::TYPE)->nullable();
            $table->string(Article::IMAGE)->nullable();

            $table->boolean(Article::IS_PUBLISHED)->default(false);
            $table->timestamp(Article::PUBLISHED_AT)->nullable();
            $table->integer(Article::VIEWS)->default(0);
            $table->integer(Article::SORT_ORDER)->default(0);

            $table->timestamps();
            $table->softDeletes();

            $table->index(Article::SLUG);
            $table->index(Article::CATEGORY);
            $table->index(Article::TYPE);
            $table->index(Article::IS_PUBLISHED);
            $table->index(Article::PUBLISHED_AT);
            $table->index(Article::SORT_ORDER);
        });
    }

    public final function down(): void
    {
        Schema::dropIfExists(Article::DATABASE_TABLE);
    }
};
