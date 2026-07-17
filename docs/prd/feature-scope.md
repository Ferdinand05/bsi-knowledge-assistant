Ruang Lingkup Fitur
4.1 Authentication
Registrasi

Pengguna dapat membuat akun menggunakan:

nama lengkap;
email;
jenis pengguna;
password;
konfirmasi password;
persetujuan kebijakan privasi.

Pilihan jenis pengguna:

mahasiswa;
alumni;
lainnya.

Ketentuan:

email harus unik;
password harus memenuhi standar minimum keamanan;
role pengguna ditentukan otomatis sebagai user;
status akun ditentukan otomatis sebagai active;
pengguna tidak dapat menentukan role sendiri;
verifikasi email tidak wajib untuk menggunakan chatbot.
Login

Pengguna login menggunakan:

email;
password.

Sistem harus:

memeriksa status akun;
menolak login jika status inactive;
mencatat waktu login terakhir;
membuat session autentikasi;
mengarahkan pengguna ke halaman chatbot.
Logout

Pengguna dapat mengakhiri session aktif.

Lupa Password

Pengguna dapat meminta tautan reset password melalui email.

Manajemen Akun

Pengguna dapat:

melihat profil;
mengubah nama;
mengubah jenis pengguna;
mengubah password;
logout.

Pengguna tidak dapat mengubah:

role;
status akun.
4.2 Role dan Authorization

Role utama:

administrator;
user.

Administrator dapat mengakses Filament Admin Panel.

User biasa tidak dapat mengakses Filament Admin Panel.

Role disimpan pada tabel terpisah.

Status akun:

active;
inactive.

Akun inactive:

tidak dapat login;
tidak dapat mengirim pertanyaan;
session aktif dapat dihentikan;
tetap dipertahankan untuk histori.
4.3 Chatbot
Halaman Chat

Halaman chatbot memiliki:

sidebar riwayat percakapan;
tombol percakapan baru;
daftar pesan;
input pertanyaan;
tombol kirim;
status loading;
tampilan sumber;
tombol feedback;
saran pertanyaan.
Percakapan Baru

Pengguna dapat membuat percakapan baru.

Sistem dapat membuat judul otomatis berdasarkan pertanyaan awal.

Mengirim Pertanyaan

Pengguna dapat mengirim pertanyaan dalam bentuk teks.

Sistem harus:

memvalidasi input;
memeriksa panjang pertanyaan;
menerapkan rate limit;
memeriksa relevansi pertanyaan;
membuat embedding pertanyaan;
mencari document chunk relevan;
mengecek similarity threshold;
mengirim context kepada model AI;
menyimpan pertanyaan;
menyimpan jawaban;
menyimpan sumber;
menampilkan jawaban kepada pengguna.
Pertanyaan Lanjutan

Chatbot mempertahankan konteks percakapan yang masih relevan.

Riwayat chat tidak boleh membuat AI mengabaikan aturan knowledge base.

Tampilan Sumber

Setiap jawaban yang menggunakan knowledge base dapat menampilkan:

judul dokumen;
kategori;
nama sumber;
bagian atau halaman;
cuplikan;
status resmi;
tanggal berlaku;
tanggal kedaluwarsa.
Pertanyaan Tanpa Jawaban

Apabila tidak ditemukan konteks yang cukup, chatbot memberikan respons aman:

“Maaf, saya belum menemukan informasi yang cukup pada sumber pengetahuan yang tersedia. Silakan periksa kembali pertanyaan Anda atau hubungi pihak kampus terkait.”

Pertanyaan kemudian dicatat sebagai unanswered question.

Pertanyaan di Luar Lingkup

Pertanyaan yang tidak berhubungan dengan kampus dapat ditolak.

Contoh:

“Maaf, saya hanya dapat membantu menjawab pertanyaan yang berkaitan dengan informasi kampus BSI.”

4.4 Riwayat Percakapan

Pengguna dapat:

melihat daftar percakapan;
membuka percakapan lama;
melanjutkan percakapan;
mengganti judul percakapan;
menghapus percakapan;
membuat percakapan baru.

Ketentuan:

pengguna hanya dapat melihat percakapannya sendiri;
administrator dapat melihat percakapan untuk monitoring dengan pembatasan akses;
data percakapan tidak boleh terlihat oleh pengguna lain.
4.5 Feedback Jawaban

Pengguna dapat memberikan feedback:

membantu;
tidak membantu.

Untuk jawaban tidak membantu, pengguna dapat memilih alasan:

jawaban salah;
informasi kedaluwarsa;
tidak jelas;
tidak lengkap;
tidak relevan;
sumber tidak ditemukan;
lainnya.

Pengguna dapat menambahkan komentar.

Satu pengguna hanya dapat memberikan satu feedback untuk satu jawaban.

4.6 Rekomendasi Pertanyaan

Sistem dapat menampilkan pertanyaan rekomendasi berdasarkan jenis pengguna.

Mahasiswa
Apa saja syarat pengajuan outline?
Bagaimana prosedur seminar proposal?
Apa saja dokumen untuk sidang?
Bagaimana syarat kelulusan?
Alumni
Bagaimana cara legalisir ijazah?
Bagaimana mengisi tracer study?
Bagaimana memperoleh dokumen kelulusan?
Lainnya
Bagaimana cara daftar kuliah?
Apa saja program studi di BSI?
Di mana lokasi kampus BSI?
Bagaimana memperoleh informasi biaya?

Rekomendasi hanya membantu navigasi dan tidak membatasi pertanyaan pengguna.

4.7 Knowledge Management

Administrator dapat mengelola:

kategori pengetahuan;
sumber pengetahuan;
dokumen;
FAQ;
document chunk;
status dokumen;
masa berlaku;
versi dokumen.
Kategori

Contoh kategori:

Pendaftaran;
Akademik;
Outline;
Skripsi;
Seminar;
Sidang;
Kelulusan;
Wisuda;
Alumni;
Informasi Umum.
Sumber Pengetahuan

Sumber dapat berasal dari:

dokumen;
website;
input manual;
peraturan;
pengumuman;
FAQ.

Sumber dapat ditandai:

resmi;
tidak resmi;
aktif;
tidak aktif.
Dokumen

Administrator dapat:

mengunggah dokumen;
melihat metadata;
melihat status proses;
mengaktifkan atau menonaktifkan;
mengarsipkan;
memproses ulang;
melihat error;
membuka file melalui temporary URL.

Format awal yang dapat didukung:

PDF;
DOCX;
TXT;
HTML hasil ekstraksi.

Format yang membutuhkan OCR tidak menjadi prioritas MVP.

4.8 Document Processing

Proses dokumen berjalan melalui queue.

Tahapan:

Administrator mengunggah dokumen.
File disimpan ke Cloudflare R2.
Metadata disimpan ke PostgreSQL.
Status menjadi pending.
Queue menjalankan job.
Status menjadi processing.
Teks diekstrak.
Teks dibersihkan.
Teks dibagi menjadi chunk.
Embedding dibuat.
Chunk dan embedding disimpan.
Status menjadi completed.

Jika terjadi kegagalan:

status menjadi failed;
pesan error disimpan;
administrator dapat menjalankan proses ulang.

Status dokumen:

draft;
pending;
processing;
completed;
failed;
archived.
4.9 FAQ

Administrator dapat membuat FAQ secara manual.

FAQ memiliki:

kategori;
pertanyaan;
jawaban;
kata kunci;
sumber;
prioritas;
status aktif;
waktu publikasi.

FAQ dapat digunakan sebagai sumber cepat sebelum atau bersamaan dengan vector search.

4.10 Monitoring Administrator

Administrator dapat melihat:

total pengguna;
pengguna aktif;
jumlah percakapan;
jumlah pertanyaan;
jumlah jawaban;
jumlah feedback;
dokumen aktif;
dokumen gagal diproses;
pertanyaan tidak terjawab;
kategori yang paling sering ditanyakan;
sumber yang paling sering digunakan.

Untuk MVP, statistik dapat ditampilkan sederhana dalam bentuk:

angka ringkasan;
tabel;
filter tanggal;
grafik dasar.
4.11 Unanswered Questions

Sistem menyimpan pertanyaan yang tidak dapat dijawab.

Data yang dicatat:

pertanyaan asli;
versi normalisasi;
pengguna;
percakapan;
alasan kegagalan;
similarity score tertinggi;
status review;
administrator yang menangani;
catatan penyelesaian.

Alasan:

tidak ada konteks;
similarity rendah;
di luar lingkup;
pertanyaan ambigu;
dokumen kedaluwarsa;
provider error;
pertanyaan diblokir.

Status review:

pending;
reviewing;
resolved;
ignored.
4.12 Manajemen Pengguna

Administrator dapat:

melihat daftar pengguna;
mencari pengguna;
memfilter berdasarkan role;
memfilter berdasarkan user type;
memfilter berdasarkan status;
melihat waktu login terakhir;
mengubah status active atau inactive;
melihat riwayat aktivitas dasar.

Administrator tidak dapat melihat password pengguna.
