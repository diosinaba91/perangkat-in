# Perangkat.in
## Ruang Kerja Perencanaan dan Pembelajaran Guru

**Oleh DSign.web.id**

---

## Tentang Produk

Perangkat.in adalah plugin WordPress mandiri yang berfungsi sebagai ruang kerja pribadi guru untuk mengelola:

- Identitas guru dan sekolah
- Perencanaan pembelajaran (CP, TP, ATP)
- Kalender pendidikan dan kapasitas waktu
- Program semester dan program tahunan (Promes/Prota)
- Modul Ajar
- Sumber pembelajaran
- Dokumen hasil perencanaan (pratinjau, cetak, Save as PDF)

Produk dirancang untuk digunakan oleh seorang guru secara mandiri. Perangkat.in bukan sistem administrasi sekolah terpusat, bukan aplikasi e-Rapor, dan bukan platform yang mengharuskan administrator sekolah memverifikasi setiap guru.

---

## Ekosistem Produk

| Plugin | Posisi | Kepemilikan Data |
| --- | --- | --- |
| **Perangkat.in** | Core Plugin | Identitas guru, sekolah, tahun ajaran, semester, penugasan, perencanaan pembelajaran |
| **Soal.in** | Official Add-on | Bank soal |
| **Nilai.in** | Official Add-on | Data siswa dan penilaian |

- Core harus tetap berfungsi tanpa add-on.
- Add-on wajib bergantung pada Core yang aktif dan kompatibel.
- Integrasi lintas-plugin melalui service layer internal berversi.

---

## Struktur Menu Utama

| Menu | Area |
| --- | --- |
| **A. Identitas dan Pengaturan** | Profil Guru; Identitas Sekolah; Tahun Ajaran; Semester; Penugasan Mengajar |
| **B. Perencanaan Dasar** | B1 CP; B2 TP; B3 ATP |
| **C. Perencanaan Waktu** | C1 Kalender Pendidikan; C2 Penghitungan Hari dan Jam Efektif |
| **D. Program Pembelajaran** | D1 Prota/Promes; D2 Modul Ajar; D3 Sumber Pembelajaran |
| **E. Pengelolaan Dokumen** | Status, pratinjau, cetak/Save as PDF |

---

## Dokumen Acuan

| Dokumen | Fungsi |
| --- | --- |
| `docs/BLUEPRINT_PERANGKAT_IN_v1.2.md` | Sumber kebenaran produk dan teknis |
| `docs/PANDUAN_KOLABORASI_3_AI_v1.2.md` | Pembagian peran, alur kerja, pengendalian perubahan |
| `docs/DECISION_LOG.md` | Catatan keputusan FINAL, teknis mengikat, dan pertanyaan terbuka |

---

## Status Pengembangan

- **Versi Blueprint:** 1.2 (FINAL)
- **Status:** Dalam pengembangan — persiapan fondasi (M0–M1)
- **Target rilis:** 20 Juni 2027

---

## Prinsip Produk

- **Single Teacher Workspace** — satu guru mengelola ruang kerjanya sendiri.
- **Single source of truth** — data sumber disimpan satu kali, direferensikan modul lain.
- **Draft-friendly workflow** — guru boleh memulai sebagian data.
- **Explicit finalization** — finalisasi adalah tindakan sadar guru.
- **Snapshot for finalized outputs** — dokumen final menyimpan salinan data saat finalisasi.
- **Review-needed, not silent rewrite** — perubahan sumber menandai dokumen turunan, bukan menulis ulang.
- **Teacher remains decision-maker** — sistem menghitung dan memberi peringatan; guru tetap menentukan.

---

## Lisensi

Semua fitur gratis. Tidak ada kode lisensi, aktivasi, trial, phone-home, atau fitur premium terkunci. Monetisasi melalui jasa instalasi dan pelatihan penggunaan.

---

## Atribusi

**Perangkat.in**
Ruang Kerja Perencanaan dan Pembelajaran Guru
Oleh **DSign.web.id**