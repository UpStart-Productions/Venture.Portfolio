<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class Ptypes02 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
      Schema::table('PTypes', function($table)
      {
        $table->renameColumn('PTypesName', 'PTypesTitle');
        $table->mediumText('PTypesBody')->after('PTypesTitle');
        $table->enum('PTypesMentor', [ 'Yes', 'No' ])->after('PTypesTitle')->default('Yes');
        $table->enum('PTypesViewScores', [ 'Yes', 'No' ])->after('PTypesTitle')->default('Yes');
        $table->enum('PTypesSharing', [ 'Yes', 'No' ])->after('PTypesTitle')->default('No');
        $table->date('PTypesStartDate')->after('PTypesTitle');
        $table->date('PTypesEndDate')->after('PTypesTitle');
      });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
      Schema::table('PTypes', function($table)
      {
        $table->renameColumn('PTypesTitle', 'PTypesName');
        $table->dropColumn('PTypesMentor');
        $table->dropColumn('PTypesViewScores');
        $table->dropColumn('PTypesSharing');
        $table->dropColumn('PTypesStartDate');
        $table->dropColumn('PTypesEndDate');
      });
    }
}
