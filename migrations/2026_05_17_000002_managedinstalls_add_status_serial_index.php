<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Capsule\Manager as Capsule;

class ManagedinstallsAddStatusSerialIndex extends Migration
{
    private $tableName = 'managedinstalls';
    private $indexName = 'managedinstalls_status_serial_number';

    public function up()
    {
        $capsule = new Capsule();

        if (! $capsule::schema()->hasTable($this->tableName)) {
            return;
        }

        $capsule::schema()->table($this->tableName, function (Blueprint $table) {
            $table->index(['status', 'serial_number'], $this->indexName);
        });
    }

    public function down()
    {
        $capsule = new Capsule();

        if (! $capsule::schema()->hasTable($this->tableName)) {
            return;
        }

        $capsule::schema()->table($this->tableName, function (Blueprint $table) {
            $table->dropIndex($this->indexName);
        });
    }
}
