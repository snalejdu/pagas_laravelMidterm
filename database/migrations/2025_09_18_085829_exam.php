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
          Schema::create('authors' , function (Blueprint $col){
            $col->id();
            $col->string('name');
            $col->text('bio');

        });

        Schema::create('books' , function (Blueprint $col){
            $col->id();
            $col->string('title');
            $col->foreignId('author_id')->constrained('authors')->onDelete('cascade');
            $col->year('published_year');

        });



        Schema::create('categories' , function (Blueprint $col){
            $col->id();
            $col->string('category_name');
            $col->text('description');

        });
    }


    public function down(): void
    {
         Schema::dropIfExists('books');
        Schema::dropIfExists('authors');
        Schema::dropIfExists('categories');
    }
};
