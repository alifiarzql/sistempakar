# Sistem Pakar Rekomendasi Tanaman (Laravel + React + Tailwind)

Repo ini berisi desain dan rencana implementasi Sistem Pakar rekomendasi tanaman menggunakan **Knowledge Base (Tanaman, Pertanyaan, Pilihan Jawaban, Rule)** dan **Inference Engine (Forward Chaining)**.

## Struktur yang ditargetkan
- Database
  - Data Tanaman
  - Data Pertanyaan
  - Data Pilihan Jawaban
  - Rule (dan mapping jawaban yang membentuk kondisi)
- Mesin Inferensi
  - Forward Chaining (cocokkan rule berdasarkan jawaban user)
- Hasil Rekomendasi
  - Tanaman rekomendasi + alasan (rule yang terpenuhi)

## Komponen Utama
1. **Backend (Laravel)**
   - Auth (Admin & User)
   - CRUD data knowledge base (khusus admin)
   - API konsultasi + forward chaining
   - Riwayat konsultasi
2. **Frontend (React + Tailwind)**
   - Login
   - Flow konsultasi (jawab pertanyaan)
   - Halaman hasil + alasan
   - Riwayat konsultasi

## Checklist Implementasi
Lihat `TODO.md`.

