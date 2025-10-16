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
        Schema::create('user_div_controls', function (Blueprint $table) {
            $table->id();

            // User Table နဲ့ One-to-One ချိတ်ရန် (Unique ဖြစ်ရမည်)
            $table->foreignId('user_id')->unique()->constrained()->onDelete('cascade'); 
            
            // Website ပေါ်က Div တစ်ခုစီအတွက် Boolean Field များ
            $table->boolean('can_view_infra_dashboard')->default(true);
            $table->boolean('can_view_infra_request_form')->default(true);
            $table->boolean('can_view_infra_request_list')->default(true);
            $table->boolean('can_view_software_dashboard')->default(true);
            $table->boolean('can_view_software_request_form')->default(true);
            $table->boolean('can_view_software_list')->default(true);
            $table->boolean('can_view_datacenter_dashboard')->default(false);
            $table->boolean('can_view_data_center_form')->default(false);
            $table->boolean('can_view_data_center_list')->default(false);

            // ... လိုအပ်သလို Div Field များ ထပ်ထည့်နိုင်သည် ...
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user_div_controls');
    }
};
