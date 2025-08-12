public function up(): void
{
    Schema::create('siswa', function (Blueprint $table) {
        $table->id();
        $table->string('nama');
        $table->string('nis')->unique();
        $table->string('kelas');
        $table->string('jurusan');
        $table->timestamps();
    });
}

public function down(): void
{
    Schema::dropIfExists('siswa');
}
