<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('status')->default('active')->after('email_verified_at');
            $table->boolean('remember_token_used')->default(false)->after('remember_token');
            $table->text('bio')->nullable()->after('remember_token_used');
            $table->string('avatar')->nullable()->after('bio');
            $table->softDeletes()->after('avatar');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['status', 'remember_token_used', 'bio', 'avatar']);
            $table->dropSoftDeletes();
        });
    }
};
