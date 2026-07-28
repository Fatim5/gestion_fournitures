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
        Schema::create("fournitures", function(Blueprint $table){
            $table->id();
            $table->string('libelle_article');
            $table->integer('quantite');
            $table->enum('departement',[
                'Comptabilité',
                'RH',
                'Technique'
            ]);
            $table->enum('urgence',[
                'Normal',
                'Urgent',
            ]);
            $table->timestamps();

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
