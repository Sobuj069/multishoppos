<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class WebEnquiry extends Model
{
    use HasFactory;

    protected $table = 'web_enquiries';

    protected $guarded = [];

    public static function ensureTableExists(): void
    {
        try {
            if (!Schema::hasTable('web_enquiries')) {
                Schema::create('web_enquiries', function (Blueprint $table) {
                    $table->id();
                    $table->unsignedBigInteger('tenant_id')->nullable()->index();
                    $table->string('interest')->nullable();
                    $table->string('estimated_capacity')->nullable();
                    $table->string('name');
                    $table->string('email');
                    $table->string('company')->nullable();
                    $table->string('phone')->nullable();
                    $table->text('message');
                    $table->string('status')->default('new');
                    $table->timestamps();
                });
            }
        } catch (\Throwable $e) {
            // Safe fallback
        }
    }
}
