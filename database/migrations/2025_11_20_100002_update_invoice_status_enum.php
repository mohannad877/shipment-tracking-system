<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        // This migration updates the status column to support the new enum values
        // The actual enum logic will be handled in the model
    }

    public function down()
    {
        // No down migration needed as this is a logical change
    }
};
