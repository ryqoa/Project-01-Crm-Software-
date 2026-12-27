<?php
use Illuminate\Database\Migrations\Migration; use Illuminate\Database\Schema\Blueprint; use Illuminate\Support\Facades\Schema;
return new class extends Migration { public function up():void { Schema::create('rooms',function(Blueprint $t){$t->id();$t->string('name');$t->text('description');$t->unsignedTinyInteger('capacity');$t->decimal('price_per_night',12,2);$t->unsignedSmallInteger('quantity')->default(1);$t->string('image_url',500)->nullable();$t->boolean('is_active')->default(true);$t->timestamps();}); } public function down():void{Schema::dropIfExists('rooms');} };
