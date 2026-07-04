# Brainstorm Plan (Knowledge Base + Forward Chaining)

## Informasi yang sudah diketahui
- Website flow: login → mulai konsultasi → user menjawab pertanyaan → jawaban disimpan → forward chaining → rekomendasi tanaman + alasan.
- Dibutuhkan data: 25–30 tanaman, 8–10 pertanyaan, 30–50 rule.
- Rule berbentuk kombinasi pilihan jawaban berdasarkan kode (mis: P1A, P2B, dst) → hasil tanaman.

## Ide inti implementasi Forward Chaining
- Representasi rule: setiap rule berisi sekumpulan **kondisi** (kode_jawaban) yang harus terpenuhi.
- Ketika user menyelesaikan konsultasi:
  1. Bangun `setUserAnswers = {kode_jawaban_user_1, kode_jawaban_user_2, ...}`
  2. Ambil semua rule (atau rule kandidat) dari database.
  3. Untuk tiap rule, cek apakah seluruh kondisi rule ada di `setUserAnswers`.
  4. Jika banyak rule match:
     - gunakan strategi skor (jumlah condition match / atau prioritas) atau ambil rule dengan jumlah condition terbesar.
  5. Tanaman rekomendasi diambil dari rule pemenang.
  6. Alasan: tampilkan kondisi yang terpenuhi dan rule yang memicu.

## Penentuan skor/konflik
- Karena format rule umumnya AND semua kondisi, maka match harus penuh.
- Konflik hanya jika:
  - ada lebih dari satu rule yang memiliki kondisi sama persis, atau
  - rule overlap.
- Strategi yang aman:
  - pilih rule dengan `jumlah_condition` terbesar (paling spesifik),
  - jika seri: pilih berdasarkan `kode_rule` terkecil atau `created_at`.

## Batasan data
- Untuk memudahkan, setiap pertanyaan punya pilihan jawaban dengan kode unik.
- Semua rule harus menyebut satu kode jawaban per pertanyaan (secara konseptual).

## Output yang dibutuhkan di UI
- Rekomendasi tanaman (nama + deskripsi singkat)
- Gambar
- Alasan (misalnya: "Lokasi Indoor, Cahaya Rendah, Penyiraman 1 minggu sekali, Pengalaman Pemula, Budget <50 ribu" → Rule RXXX)


