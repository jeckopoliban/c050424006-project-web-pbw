<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        // Widen legacy password column to fit bcrypt (60 chars) and more
        DB::statement('ALTER TABLE `user` MODIFY `PASSSWORD` VARCHAR(255) NULL');

        // Ensure primary key is AUTO_INCREMENT for inserts
        DB::statement('ALTER TABLE `user` MODIFY `ID` INT(11) NOT NULL AUTO_INCREMENT');
    }

    public function down(): void
    {
        // Revert changes to original dump schema
        DB::statement('ALTER TABLE `user` MODIFY `PASSSWORD` VARCHAR(50) NULL');
        DB::statement('ALTER TABLE `user` MODIFY `ID` INT(11) NOT NULL');
    }
};
