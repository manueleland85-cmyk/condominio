<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        DB::table('users')->where('role', 'electrician_admin')->update(['role' => 'admin_modifica']);
        DB::table('users')->where('role', 'admin')->update(['role' => 'condominio']);
        DB::table('users')->where('role', 'simple')->update(['role' => 'condominio']);
    }

    public function down(): void
    {
        DB::table('users')->where('role', 'admin_modifica')->update(['role' => 'electrician_admin']);
        DB::table('users')->where('role', 'condominio')->update(['role' => 'admin']);
    }
};
