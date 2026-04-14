<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('schools', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('code');
            $table->string('slug');
            $table->string('email')->unique();
            $table->string('contact_no', 20); 
            $table->string('alternate_contact_no', 20)->nullable();
            $table->string('address'); 
            $table->string('pincode', 10)->nullable();
            $table->string('board'); // School Board (CBSE, ICSE, etc.)
            $table->string('brand_name')->nullable(); 
            $table->string('mobile_app')->nullable(); 
            $table->string('playstore_name')->nullable();
            $table->string('reciept_no_code')->nullable();
            $table->string('reciept_no')->nullable();
            $table->string('sr_no_auto_start')->nullable();
            $table->string('registration_fee')->nullable();
            $table->text('admit_card_lines')->nullable();
            $table->text('school_logo')->nullable();
            $table->string('website')->nullable();
            $table->string('facebook')->nullable(); 
            $table->string('instagram')->nullable(); 
            $table->string('twitter')->nullable(); 
            $table->decimal('latitude')->nullable(); 
            $table->decimal('longitude')->nullable(); 
            $table->text('principal_sign_img')->nullable();
            $table->text('exam_incharge_sign_img')->nullable();
            $table->text('class_teacher_sign_img')->nullable();
            $table->text('other_sign_img')->nullable();
            $table->text('sms_user')->nullable();
            $table->text('sms_password')->nullable();
            $table->text('sms_sender_id')->nullable();
            $table->text('remarks')->nullable(); // Additional Remarks
            $table->boolean('status')->default(true); // Active/Inactive status
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); // User who created the school
            // $table->foreignId('country_id')->constrained()->onDelete('cascade'); // Country constraint
            $table->foreignId('state_id')->constrained()->onDelete('cascade'); // State constraint
            $table->foreignId('city_id')->constrained()->onDelete('cascade'); // City constraint
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('schools');
    }
};
