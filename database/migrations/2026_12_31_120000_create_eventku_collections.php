<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;
use MongoDB\Laravel\Schema\Blueprint;

return new class extends Migration
{
    protected $connection = 'mongodb';

    public function up(): void
    {
        Schema::create('categories', function (Blueprint $collection) {
            $collection->unique('name');
            $collection->unique('slug');
        });

        Schema::create('events', function (Blueprint $collection) {
            $collection->unique('slug');
            $collection->index('category_id');
            $collection->index('created_by');
            $collection->index('start_at');
            $collection->index('status');
        });

        Schema::create('tickets', function (Blueprint $collection) {
            $collection->index('event_id');
        });

        Schema::create('participants', function (Blueprint $collection) {
            $collection->unique('ticket_code', options: ['sparse' => true]);
            $collection->index('user_id');
            $collection->index('ticket_id');
            $collection->index('event_id');
            $collection->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('participants');
        Schema::dropIfExists('tickets');
        Schema::dropIfExists('events');
        Schema::dropIfExists('categories');
    }
};

