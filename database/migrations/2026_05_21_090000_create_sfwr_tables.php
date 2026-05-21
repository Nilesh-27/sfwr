<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('Users_sfwr', function (Blueprint $table) {
            $table->bigIncrements('id_user_sfwr');
            $table->string('username_sfwr');
            $table->string('email_sfwr')->unique();
            $table->string('password_sfwr');
            $table->timestamps();
        });

        Schema::create('FoodIntake_sfwr', function (Blueprint $table) {
            $table->bigIncrements('id_intake_sfwr');
            $table->string('foodintake_sfwr');
            $table->timestamps();
        });

        Schema::create('FoodItems_sfwr', function (Blueprint $table) {
            $table->bigIncrements('id_food_sfwr');
            $table->string('foodname_sfwr');
            $table->string('foodcategory_sfwr', 100)->nullable();
            $table->date('expiry_date_sfwr');
            $table->date('manufacturing_date_sfwr');
            $table->integer('foodquantity_sfwr');
            $table->integer('calories_sfwr');
            $table->unsignedBigInteger('id_intake_sfwr');
            $table->unsignedBigInteger('id_user_sfwr');
            $table->timestamps();

            $table->foreign('id_intake_sfwr')
                ->references('id_intake_sfwr')
                ->on('FoodIntake_sfwr')
                ->cascadeOnDelete();

            $table->foreign('id_user_sfwr')
                ->references('id_user_sfwr')
                ->on('Users_sfwr')
                ->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('FoodItems_sfwr');
        Schema::dropIfExists('FoodIntake_sfwr');
        Schema::dropIfExists('Users_sfwr');
    }
};
