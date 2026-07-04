# TODO - Sistem Pakar Rekomendasi Tanaman (Laravel + React + Tailwind)

- [ ] 1) Tentukan skema database (tables: users, tanaman, pertanyaan, pilihan_jawaban, rule, rule_answers)
- [ ] 2) Buat ERD/logical schema + kode migrasi (Laravel)
- [ ] 3) Implement modul autentikasi (admin/user) (Laravel)
- [ ] 4) Implement CRUD tanaman/pertanyaan/pilihan/rule untuk admin
- [ ] 5) Implement sesi konsultasi user (form jawaban pertanyaan)
- [ ] 6) Implement mesin inferensi forward chaining:
      - [ ] Ambil rule yang cocok berdasarkan kombinasi jawaban
      - [ ] Hitung/resolve konflik (jika lebih dari 1 rule match)
      - [ ] Simpan hasil konsultasi + alasan
- [ ] 7) Buat API untuk frontend React
- [ ] 8) Buat UI React + Tailwind untuk: login, konsultasi, hasil, riwayat
- [ ] 9) Seed data contoh (±25-30 tanaman, 8-10 pertanyaan, 30-50 rule)
- [ ] 10) Uji end-to-end (admin CRUD -> user konsultasi -> hasil)

