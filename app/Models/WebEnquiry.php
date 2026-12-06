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
                    $table->string('source_channel', 40)->nullable();
                    $table->string('source_name', 80)->nullable();
                    $table->string('referrer_domain', 150)->nullable();
                    $table->string('utm_source', 100)->nullable();
                    $table->timestamps();
                });
            } else {
                Schema::table('web_enquiries', function (Blueprint $table) {
                    if (!Schema::hasColumn('web_enquiries', 'source_channel')) {
                        $table->string('source_channel', 40)->nullable()->after('status');
                    }
                    if (!Schema::hasColumn('web_enquiries', 'source_name')) {
                        $table->string('source_name', 80)->nullable()->after('source_channel');
                    }
                    if (!Schema::hasColumn('web_enquiries', 'referrer_domain')) {
                        $table->string('referrer_domain', 150)->nullable()->after('source_name');
                    }
                    if (!Schema::hasColumn('web_enquiries', 'utm_source')) {
                        $table->string('utm_source', 100)->nullable()->after('referrer_domain');
                    }
                });
            }
        } catch (\Throwable $e) {
            // Safe fallback
        }
    }
}
