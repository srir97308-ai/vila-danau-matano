<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up(): void {
  Schema::table('users',function(Blueprint $t){$t->string('role')->default('pengelola');$t->string('no_telepon',20)->nullable();});
  Schema::create('fasilitas',function(Blueprint $t){$t->id();$t->string('nama_fasilitas',50);$t->timestamps();});
  Schema::create('vila',function(Blueprint $t){$t->id();$t->foreignId('user_id')->constrained('users')->cascadeOnDelete();$t->string('nama_vila',150);$t->string('slug',160)->unique();$t->text('deskripsi');$t->string('alamat',200);$t->unsignedInteger('jarak_danau_m');$t->string('kontak',30);$t->string('gambar_sampul')->nullable();$t->string('status')->default('draft');$t->timestamps();});
  Schema::create('vila_fasilitas',function(Blueprint $t){$t->foreignId('vila_id')->constrained('vila')->cascadeOnDelete();$t->foreignId('fasilitas_id')->constrained('fasilitas')->cascadeOnDelete();$t->primary(['vila_id','fasilitas_id']);});
  Schema::create('unit_vila',function(Blueprint $t){$t->id();$t->foreignId('vila_id')->constrained('vila')->cascadeOnDelete();$t->string('nama_unit',100);$t->unsignedInteger('kapasitas');$t->decimal('harga_per_malam',12,0);$t->text('keterangan')->nullable();$t->timestamps();});
  Schema::create('galeri_vila',function(Blueprint $t){$t->id();$t->foreignId('vila_id')->constrained('vila')->cascadeOnDelete();$t->foreignId('user_id')->constrained('users')->cascadeOnDelete();$t->string('judul',150);$t->string('berkas');$t->text('keterangan')->nullable();$t->timestamps();});
  Schema::create('reservasi',function(Blueprint $t){$t->id();$t->foreignId('unit_vila_id')->constrained('unit_vila')->cascadeOnDelete();$t->string('kode_reservasi',20)->unique();$t->string('nama_tamu',100);$t->string('email',100);$t->string('no_telepon',20);$t->date('tanggal_masuk');$t->date('tanggal_keluar');$t->unsignedInteger('jumlah_tamu');$t->decimal('total_harga',12,0);$t->text('catatan')->nullable();$t->string('status')->default('menunggu');$t->timestamps();});
 }
 public function down(): void {
  Schema::dropIfExists('reservasi');Schema::dropIfExists('galeri_vila');Schema::dropIfExists('unit_vila');Schema::dropIfExists('vila_fasilitas');Schema::dropIfExists('vila');Schema::dropIfExists('fasilitas');
  Schema::table('users',function(Blueprint $t){$t->dropColumn(['role','no_telepon']);});
 }
};
