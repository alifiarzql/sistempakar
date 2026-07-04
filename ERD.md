# Skema Database (Usulan)

> Catatan: Ini usulan skema yang memudahkan implementasi rule berbasis jawaban-kode.

## 1) users
- id (PK)
- nama
- email (unique)
- password
- role (enum: admin,user)

## 2) tanaman
- id (PK)
- nama
- deskripsi
- gambar (path/url)
- harga
- cara_perawatan

## 3) pertanyaan
- id (PK)
- kode (mis: P1, P2, P3)
- teks (mis: "Lokasi tanaman akan diletakkan?")
- urutan (opsional)

## 4) pilihan_jawaban
- id (PK)
- id_pertanyaan (FK)
- kode (mis: P1A, P1B, dst)
- jawaban (mis: Indoor, Outdoor)
- urutan (opsional)

## 5) rule
- id (PK)
- kode_rule (mis: R001)
- description (opsional)
- id_tanaman (FK)  // tanaman rekomendasi (konklusi)

## 6) rule_conditions
- id (PK)
- id_rule (FK)
- kode_jawaban (string)  // contoh: P1A, P2B, P3C, P4A, P5A
- urutan (opsional)

> Alternatif: simpan per condition sebagai record, sehingga rule bisa bertambah atributnya.

## 7) konsultasi
- id (PK)
- id_user (FK)
- created_at
- jawaban_json (opsional)  // mapping kode_pertanyaan -> kode_jawaban
- hasil_tanaman_id (FK)
- alasan (text/json) // jejak rule/condition yang match

## 8) konsultasi_details (opsional)
- id (PK)
- id_konsultasi (FK)
- id_pertanyaan (FK)
- id_pilihan_jawaban (FK)


