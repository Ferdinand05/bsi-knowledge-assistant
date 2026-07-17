# 1. Ringkasan Produk

BSI Knowledge Assistant adalah aplikasi chatbot berbasis Artificial Intelligence yang membantu mahasiswa, alumni, calon mahasiswa, dan masyarakat umum memperoleh informasi seputar Universitas Bina Sarana Informatika.

Pengguna dapat mengajukan pertanyaan menggunakan bahasa sehari-hari, misalnya:

    bagaimana cara mendaftar kuliah di BSI;
    apa saja syarat pengajuan outline;
    bagaimana prosedur seminar proposal;
    apa saja dokumen yang diperlukan untuk sidang;
    bagaimana proses kelulusan dan wisuda;
    bagaimana memperoleh layanan alumni;
    informasi akademik dan administrasi lainnya.

Jawaban chatbot tidak hanya mengandalkan pengetahuan umum model AI. Sistem harus mencari informasi dari knowledge base yang dikelola administrator, seperti:

    panduan akademik;
    dokumen resmi;
    peraturan;
    pengumuman;
    FAQ;
    halaman website;
    prosedur administrasi;
    dokumen pendukung lainnya.

Pendekatan yang digunakan adalah Retrieval-Augmented Generation atau RAG.

Sistem mengambil potongan informasi yang relevan dari knowledge base, kemudian mengirimkan konteks tersebut kepada model AI untuk menghasilkan jawaban yang mudah dipahami dan memiliki sumber.

# 2. Tujuan dan Sasaran

# 2.1 Visi Produk

Menjadi pusat informasi digital berbasis AI yang membantu pengguna menemukan informasi kampus BSI secara cepat, mudah, konsisten, dan dapat ditelusuri sumbernya.

BSI Knowledge Assistant diharapkan dapat mengurangi ketergantungan pengguna terhadap pencarian manual melalui banyak dokumen, grup percakapan, website, atau pertanyaan berulang kepada staf kampus.

# 2.2 Masalah yang Diselesaikan

Pengguna sering menghadapi beberapa kendala berikut:

Informasi kampus tersebar pada banyak dokumen dan halaman.
Pengguna tidak mengetahui dokumen mana yang harus dibaca.
Bahasa dalam dokumen resmi terkadang sulit dipahami.
Pertanyaan yang sama sering diajukan berulang kali.
Informasi lama dan baru dapat tercampur.
Pengguna kesulitan mengetahui sumber jawaban.
Staf kampus harus menjawab pertanyaan administrasi yang berulang.
Tidak tersedia sistem terpusat untuk mencatat pertanyaan yang belum dapat dijawab.

# 2.3 Tujuan Produk

# Produk ini dibangun untuk:

    Mempermudah pengguna mencari informasi kampus melalui percakapan.
    Memberikan jawaban berdasarkan dokumen atau sumber yang dikelola administrator.
    Menampilkan sumber yang digunakan untuk menghasilkan jawaban.
    Mencegah AI memberikan jawaban tanpa dasar informasi.
    Mencatat pertanyaan yang belum dapat dijawab.
    Membantu administrator mengetahui kekurangan knowledge base.
    Menyimpan riwayat percakapan setiap pengguna.
    Memudahkan pengelolaan dokumen melalui panel administrator.
    Menyediakan sistem yang dapat dikembangkan untuk kebutuhan kampus lainnya.
    Mengurangi pertanyaan berulang kepada staf akademik atau administrasi.
