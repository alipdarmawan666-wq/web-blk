<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Drop types if they exist (for a clean slate in case of re-runs)
        DB::statement('DROP TYPE IF EXISTS registration_status CASCADE;');
        DB::statement('DROP TYPE IF EXISTS kategori_pengumuman CASCADE;');

        // Create custom ENUM types
        DB::statement("CREATE TYPE registration_status AS ENUM ('menunggu', 'disetujui', 'ditolak', 'diterima', 'gagal', 'tidak diketahui');");
        DB::statement("CREATE TYPE kategori_pengumuman AS ENUM ('Pelatihan Baru', 'Pengumuman Uji Kompetensi', 'Hasil Uji Kompetensi', 'Open Recruitment');");

        // Tabel organizers
        Schema::create('organizers', function (Blueprint $table) {
            $table->increments('organizer_id'); // SERIAL PRIMARY KEY
            $table->string('nomor_izin_pendirian', 100)->nullable();
            $table->string('nama_yayasan', 255)->nullable(false); // NOT NULL
            $table->string('nama_ketua', 255)->nullable();
            $table->string('phone_number', 20)->nullable();
            $table->text('dokumen_pendukung')->nullable();
            $table->timestamps(); // created_at and updated_at
        });

        // Tabel instructors
        Schema::create('instructors', function (Blueprint $table) {
            $table->increments('instructor_id'); // SERIAL PRIMARY KEY
            $table->string('full_name', 255)->nullable(false); // NOT NULL
            $table->string('expertise', 255)->nullable();
            $table->text('bio')->nullable();
            $table->string('photo_url', 255)->nullable();
            $table->timestamps(); // created_at and updated_at
        });

        // Tabel programs
        Schema::create('programs', function (Blueprint $table) {
            $table->increments('program_id'); // SERIAL PRIMARY KEY
            $table->string('title', 255)->nullable(false); // NOT NULL
            $table->text('description')->nullable();
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
            // Custom enum type with default and check constraint
            $table->string('status', 50)->default('Buka');
            $table->text('requirements')->nullable();
            $table->string('image_url', 255)->nullable();
            $table->integer('organizer_id')->unsigned()->nullable(); // REFERENCES organizers(organizer_id)
            $table->integer('max_participants')->default(0);
            $table->timestamps(); // created_at and updated_at

            $table->foreign('organizer_id')
                  ->references('organizer_id')->on('organizers')
                  ->onDelete('SET NULL');
            // Add CHECK constraint using raw SQL for 'status'
            DB::statement("ALTER TABLE programs ADD CONSTRAINT programs_status_check CHECK (status IN ('Buka', 'Tutup'));");
        });

        // Tabel program_instructors (pivot table)
        Schema::create('program_instructors', function (Blueprint $table) {
            $table->integer('program_id')->unsigned();
            $table->integer('instructor_id')->unsigned();
            $table->timestamps(); // created_at and updated_at

            $table->primary(['program_id', 'instructor_id']);
            $table->foreign('program_id')
                  ->references('program_id')->on('programs')
                  ->onDelete('CASCADE');
            $table->foreign('instructor_id')
                  ->references('instructor_id')->on('instructors')
                  ->onDelete('CASCADE');
        });

        // Tabel participants
        Schema::create('participants', function (Blueprint $table) {
            $table->increments('participant_id'); // SERIAL PRIMARY KEY
            $table->string('nik', 20)->unique()->nullable(false); // UNIQUE NOT NULL
            $table->string('full_name', 255)->nullable(false); // NOT NULL
            $table->date('date_of_birth')->nullable();
            $table->text('address')->nullable();
            $table->string('phone_number', 20)->nullable();
            $table->string('email', 255)->nullable();
            $table->string('last_education', 100)->nullable();
            $table->text('ktp_url')->nullable();
            $table->text('ijazah_url')->nullable();
            $table->text('pas_foto_url')->nullable();
            $table->timestamps(); // created_at and updated_at
        });

        // Tabel registrations
        Schema::create('registrations', function (Blueprint $table) {
            $table->increments('registration_id'); // SERIAL PRIMARY KEY
            $table->integer('participant_id')->unsigned();
            $table->integer('program_id')->unsigned();
            $table->timestamp('registration_date')->default(DB::raw('CURRENT_TIMESTAMP'));
            // Custom enum type with default
            $table->enum('status', ['menunggu', 'disetujui', 'ditolak', 'diterima', 'gagal', 'tidak diketahui'])->default('menunggu'); // Using string for enum type
            $table->string('registration_number', 50)->unique()->nullable();
            $table->timestamps(); // created_at and updated_at

            $table->foreign('participant_id')
                  ->references('participant_id')->on('participants')
                  ->onDelete('CASCADE');
            $table->foreign('program_id')
                  ->references('program_id')->on('programs')
                  ->onDelete('CASCADE');
        });

        // Tabel faq
        Schema::create('faq', function (Blueprint $table) {
            $table->increments('faq_id'); // SERIAL PRIMARY KEY
            $table->text('question')->nullable(false); // NOT NULL
            $table->text('answer')->nullable(false); // NOT NULL
            $table->timestamps(); // created_at and updated_at
        });

        // Tabel pengumuman (announcements)
        Schema::create('announcements', function (Blueprint $table) {
            $table->increments('pengumuman_id'); // SERIAL PRIMARY KEY
            $table->string('judul', 255)->nullable(false); // NOT NULL
            $table->text('isi')->nullable(false); // NOT NULL
            // Custom enum type with default
            $table->enum('kategori', ['Pelatihan Baru', 'Pengumuman Uji Kompetensi', 'Hasil Uji Kompetensi', 'Open Recruitment'])->nullable(false); // NOT NULL
            $table->text('gambar_url')->nullable();
            $table->text('file_lampiran_url')->nullable();
            $table->boolean('is_published')->default(false)->nullable(false); // NOT NULL
            $table->timestamps(); // created_at and updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('announcements');
        Schema::dropIfExists('faq');
        Schema::dropIfExists('registrations');
        Schema::dropIfExists('participants');
        Schema::dropIfExists('program_instructors');
        Schema::dropIfExists('programs');
        Schema::dropIfExists('instructors');
        Schema::dropIfExists('organizers');

        // Drop custom ENUM types
        DB::statement('DROP TYPE IF EXISTS registration_status;');
        DB::statement('DROP TYPE IF EXISTS kategori_pengumuman;');
    }
};
