# BRIEF M0 — PRODUCT FREEZE & DISCOVERY

**Proyek:** Perangkat.in
**Versi brief:** 1.0 — Revisi Tahap 3 (3 penajaman redaksional)
**Acuan:** Blueprint Lengkap Perangkat.in v1.2 dan Decision Log v1.2
**Periode:** 26–31 Desember 2026
**Alokasi:** 30 jam efektif
**Peran penyusun:** Product Owner & System Architect
**Status:** REVISI — siap verifikasi akhir dan penguncian baseline

---

## 1. Tujuan dan batas pekerjaan M0

M0 bertujuan mengubah Blueprint v1.2 menjadi requirement yang lebih operasional sebelum pekerjaan teknis dimulai pada M1.

M0 bukan tahap implementasi. Tidak ada coding, pembuatan database, pembangunan UI, atau pemilihan teknologi final.

Ada tujuh keluaran utama:

1. Requirement Register.
2. Glossary.
3. Daftar keputusan FINAL, TEKNIS MENGIKAT, PENAJAMAN, dan TERBUKA.
4. Persona pengguna.
5. Alur utama pengguna.
6. Non-goals MVP.
7. Acceptance Criteria M0.

### 1.1 Batas ruang lingkup yang berlaku

**P0 — MVP**

- A — Identitas dan Pengaturan
- B — Perencanaan Dasar (CP, TP, ATP)
- C — Perencanaan Waktu (Kalender)
- D1 — Prota / Promes
- D2 — Modul Ajar
- E — Pengelolaan Dokumen

**P1 — D3 Sumber Pembelajaran:** Tidak termasuk ruang lingkup implementasi M0–M11. D3 tetap berada dalam backlog P1 dan dapat direncanakan setelah MVP inti P0 stabil. Penghapusan D3 dari roadmap produk secara permanen harus melalui Change Request (CR).

**Batas D2:** Input media pembelajaran, alat, dan sumber belajar tetap tersedia secara inline sesuai K-02. Tidak ada mini-D3, katalog, picker, tabel repositori sumber, atau fetch server-side pada P0.

Urutan dependensi yang digunakan:

`A → B → C (C2) → D1 → D2 → E`

D3 merupakan pengembangan terpisah P1, bukan dependensi wajib MVP.

---

## 2. Requirement Register

### 2.1 Konvensi identifikasi

Mengikuti Lampiran B Blueprint v1.2:

| Prefix | Makna |
| --- | --- |
| PRD | Product Requirement |
| UX | User Experience |
| DB | Database |
| API | API dan service layer |
| SEC | Security |
| DOC | Document dan printing |
| QA | Quality Assurance |

Format ID menggunakan nomor berurutan, misalnya `PRD-001`.

Status requirement:

- **BASELINE:** kebutuhan sudah didukung Blueprint atau keputusan FINAL.
- **PENAJAMAN:** membutuhkan perincian operasional tanpa mengubah keputusan.
- **TERKAIT TERBUKA:** implementasi tertentu menunggu keputusan OD.
- **P1:** tidak termasuk MVP.

Catatan: Register ini adalah baseline awal untuk dikonfirmasi Gemini, bukan klaim bahwa seluruh detail teknis sudah final.

### 2.2 Product Requirements (PRD)

| ID | Requirement | Prioritas | Acuan |
| --- | --- | --- | --- |
| PRD-001 | Perangkat.in merupakan ruang kerja pribadi guru, bukan sistem administrasi sekolah terpusat. | P0 | Blueprint 1.1, 2.1 |
| PRD-002 | Satu akun WordPress hanya memiliki satu konteks sekolah. | P0 | PO-01 |
| PRD-003 | Guru dapat mengelola profil dan identitas sekolah secara mandiri. | P0 | Blueprint 5.2, 5.3 |
| PRD-004 | Sistem mendukung tahun ajaran dan semester sebagai konteks kerja. | P0 | Blueprint 5.4 |
| PRD-005 | Sistem mendukung beberapa penugasan mengajar dalam satu workspace. | P0 | Blueprint 5.5 |
| PRD-006 | Mata pelajaran dapat dimasukkan secara manual, termasuk muatan lokal. | P0 | Blueprint 5.5 |
| PRD-007 | Guru dapat memasukkan CP secara manual. | P0 | Blueprint 6.1.1 |
| PRD-008 | Satu CP dapat menjadi sumber bagi beberapa TP. | P0 | Blueprint 6.1, 6.2 |
| PRD-009 | Guru dapat menyusun ATP berdasarkan urutan TP. | P0 | Blueprint 6.3 |
| PRD-010 | CP yang sama dapat digunakan untuk beberapa kelas paralel sesuai relasi yang ditentukan. | P0 | Blueprint 6.1 |
| PRD-011 | Sistem menyediakan kalender pendidikan dan rekap hari efektif. | P0 | Blueprint 7.1, 7.3 |
| PRD-012 | Promes Ganjil dan Genap dapat dikelola secara independen. | P0 | Blueprint 8.1.2 |
| PRD-013 | Prota merupakan rekap otomatis dari Promes Ganjil dan Genap. | P0 | Blueprint 8.1.3 |
| PRD-014 | Guru dapat membuat Modul Ajar berdasarkan TP dan alokasi JP. | P0 | Blueprint 8.2.2 |
| PRD-015 | Modul Ajar menyediakan input inline media, alat, dan sumber belajar. | P0 | K-02 |
| PRD-016 | Sistem menyediakan pengelolaan dokumen, pratinjau, finalisasi, dan cetak/Save as PDF. | P0 | Blueprint 9.2–9.4 |
| PRD-017 | Perubahan data sumber tidak boleh mengubah dokumen final secara diam-diam. | P0 | Blueprint 10.1, 10.2 |
| PRD-018 | Sistem mendukung penyimpanan draft parsial. | P0 | Blueprint 2.1 |
| PRD-019 | Semua fitur Core tersedia gratis tanpa sistem lisensi. | P0 | PO-04 |
| PRD-020 | Sistem tidak memerlukan Soal.in atau Nilai.in untuk berfungsi. | P0 | Blueprint 11.6 A |
| PRD-021 | D3 Sumber Pembelajaran terstruktur dipindahkan ke P1. | P1 | AUD-02 |

### 2.3 User Experience Requirements (UX)

| ID | Requirement | Acuan |
| --- | --- | --- |
| UX-001 | Navigasi utama mengikuti struktur menu A–E. | Blueprint 4 |
| UX-002 | Tidak tersedia UI pemilih sekolah. | PO-01 |
| UX-003 | Tahun ajaran, semester, dan penugasan aktif harus terlihat sebagai konteks kerja. | Blueprint 5.4, 13.2 |
| UX-004 | Form mendukung penyimpanan draft tanpa mewajibkan seluruh data hulu lengkap. | Blueprint 2.1, 4.1 |
| UX-005 | Status Draft, Aktif, Tersimpan, Pratinjau, Final, dan Perlu Ditinjau Ulang dibedakan secara jelas. | Blueprint 4.2 |
| UX-006 | Sistem memberikan pemberitahuan ketika perubahan sumber berdampak pada dokumen turunan. | Blueprint 10.1 |
| UX-007 | Aksi finalisasi, arsip, dan penghapusan memerlukan konfirmasi yang sesuai. | Blueprint 13.2 |
| UX-008 | Sistem menyediakan empty state, loading, error, success, dan review-needed state. | Blueprint 13.1 |
| UX-009 | Tampilan responsif dan dapat digunakan dengan keyboard. | Blueprint 13.4 |
| UX-010 | Tidak ada approval workflow kepala sekolah dalam MVP. | Blueprint 1.6, 2.2 |
| UX-011 | D2 menggunakan input inline, bukan picker atau katalog D3. | K-02 |
| UX-012 | Prota dan Promes tampil sebagai dokumen/area yang terpisah sesuai keputusan desain terbaru. | Blueprint 8.1, 9.3 — Hybrid Sederhana |

### 2.4 Database Requirements (DB)

| ID | Requirement | Acuan |
| --- | --- | --- |
| DB-001 | Setiap data workspace memiliki `owner_user_id` yang jelas. | Blueprint 11.2 |
| DB-002 | Satu akun memiliki satu baris profil sekolah sesuai PO-01. | PO-01 |
| DB-003 | Entitas utama memiliki identitas dan relasi yang konsisten. | Blueprint 11.3 |
| DB-004 | Data CP menggunakan model kelompok stabil `cp_groups` dan versi `curriculum_cp`. | K-03 |
| DB-005 | `cp_groups.active_version_id` harus menunjuk versi CP dari kelompok yang sama. | K-03 |
| DB-006 | Kombinasi `(cp_group_id, version)` harus unik. | K-03 |
| DB-007 | Versi CP lama tidak boleh ditimpa oleh versi baru. | K-03 |
| DB-008 | Data dokumen memiliki pointer `active_snapshot_id`. | K-04 |
| DB-009 | Snapshot bersifat append-only. | K-04 |
| DB-010 | Kombinasi `(document_id, version_no)` harus unik. | K-04 |
| DB-011 | Penambahan snapshot dan pembaruan pointer dilakukan secara atomik. | K-04 |
| DB-012 | Snapshot memiliki `schema_version` untuk kebutuhan reproduksi dokumen. | K-04 |
| DB-013 | `document_snapshots` memiliki `superseded_at` sebagai dasar retensi. | PO-03, K-04 |
| DB-014 | Snapshot aktif tidak boleh dihapus oleh proses retensi. | PO-03, C-1 |
| DB-015 | Data yang diarsipkan tetap mempertahankan metadata dan jejak relasinya. | C-2 |
| DB-016 | Penghapusan permanen mengikuti kebijakan PO-02 dan PO-03. | PO-02, PO-03 |
| DB-017 | Relasi antarentitas harus mendukung validasi same-owner sesuai K-01. | K-01 |
| DB-018 | Skema migrasi harus memiliki version marker dan mendukung migrasi idempotent. | R-2 |

**Catatan M1:** relasi `learning_sources.atp_id` terhadap D3 P1 dan OD-04 harus dibahas dalam ERD. Jangan membuat keputusan relasional final di M0.

### 2.5 API dan Service Layer Requirements

| ID | Requirement | Acuan |
| --- | --- | --- |
| API-001 | Core menyediakan service layer internal untuk kebutuhan integrasi add-on. | Blueprint 11.6 C |
| API-002 | Add-on tidak boleh mengakses tabel internal Core secara langsung. | Blueprint 11.6 C |
| API-003 | Setiap kontrak integrasi memiliki versi semantik. | Blueprint 11.6 D |
| API-004 | Respons service layer mengikuti struktur `contract_version`, `status`, `data`, dan `error`. | Blueprint 11.6 D |
| API-005 | Kontrak contoh dan contract test fixture wajib tersedia sebelum M1 ditutup (R-1). | R-1 |
| API-006 | Seluruh operasi yang melibatkan ID relasi harus memvalidasi ownership setiap ID. | K-01 |
| API-007 | Core tetap berfungsi normal tanpa Soal.in dan Nilai.in. | Blueprint 11.6 A |
| API-008 | Add-on yang tidak kompatibel harus dinonaktifkan secara operasional tanpa fatal error. | PO-07, G-2 |

### 2.6 Security Requirements

| ID | Requirement | Acuan |
| --- | --- | --- |
| SEC-001 | Pengguna tidak boleh membaca atau mengubah data milik akun lain. | Blueprint 12.1 |
| SEC-002 | Semua query data harus dibatasi berdasarkan ownership. | Blueprint 12.1, 12.2 |
| SEC-003 | Seluruh ID relasi yang diterima harus divalidasi terhadap pemilik yang sama. | K-01 |
| SEC-004 | Setiap operasi mutasi harus memeriksa capability dan nonce sesuai konteks. | Blueprint 11.5 |
| SEC-005 | REST route harus memiliki permission callback. | Blueprint 11.5 |
| SEC-006 | Input disanitasi dan output di-escape sesuai konteks. | Blueprint 11.5, 12.1 |
| SEC-007 | Query database menggunakan prepared statements. | Blueprint 11.5, 11.8 |
| SEC-008 | URL eksternal tidak boleh di-fetch server-side pada MVP. | Blueprint 8.3.2, 12.1 |
| SEC-009 | Migrasi gagal harus memicu safe mode dan admin notice. | R-2 |
| SEC-010 | Uninstall tidak menghapus data tanpa opt-in eksplisit. | PO-02 |
| SEC-011 | Proses retensi tidak boleh menghapus snapshot aktif atau snapshot yang masih dilindungi guard. | PO-03, G-1, C-1 |
| SEC-012 | Add-on menggunakan operational circuit-breaker sesuai G-2. | PO-07, G-2 |

### 2.7 Document Requirements

| ID | Requirement | Acuan |
| --- | --- | --- |
| DOC-001 | Dokumen mengambil identitas guru dan sekolah dari Menu A. | Blueprint 5.2, 5.3 |
| DOC-002 | Dokumen mengambil konteks tahun ajaran dan semester dari Menu A. | Blueprint 5.4 |
| DOC-003 | Prota merupakan rekap Promes, bukan input alokasi terpisah. | Blueprint 8.1.3 |
| DOC-004 | Modul Ajar menggunakan relasi TP dan alokasi JP. | Blueprint 8.2.2 |
| DOC-005 | Dokumen final memiliki snapshot data saat finalisasi. | K-04 |
| DOC-006 | Snapshot historis dapat dibuka dan dicetak selama masa retensi (C-1). | C-1 |
| DOC-007 | Snapshot aktif dipertahankan tanpa batas waktu. | C-1 |
| DOC-008 | Snapshot digantikan mengikuti retensi, termasuk pada dokumen arsip (C-2). | C-2 |
| DOC-009 | Metadata dokumen induk tetap ada setelah snapshot historis dihapus. | C-2 |
| DOC-010 | Output menggunakan A4 portrait sebagai standar awal. | Blueprint 13.3 |
| DOC-011 | Sistem menyediakan pratinjau dan cetak/Save as PDF. | Blueprint 9.4 |
| DOC-012 | Isi snapshot final tidak berubah hanya karena data sumber berubah. | Blueprint 10.2 |

### 2.8 Quality Assurance Requirements

| ID | Requirement | Acuan |
| --- | --- | --- |
| QA-001 | Uji penyimpanan draft parsial. | Blueprint 14.2 |
| QA-002 | Uji isolasi data dua akun. | Blueprint 14.2, SEC-001 |
| QA-003 | Uji IDOR untuk seluruh relasi baru (K-01). | K-01 |
| QA-004 | Uji CP versioning dan pointer `active_version_id`. | K-03 |
| QA-005 | Uji ATP satu TP. | Blueprint 14.2 |
| QA-006 | Uji perubahan CP yang memicu status review. | Blueprint 10.1 |
| QA-007 | Uji kalkulasi hari efektif dan kalender. | Blueprint 14.2 |
| QA-008 | Uji Promes Ganjil/Genap dan rekap Prota. | Blueprint 14.2 |
| QA-009 | Uji validasi alokasi JP lintas Modul Ajar. | Blueprint 14.2 |
| QA-010 | Uji snapshot append-only dan pointer atomik. | K-04 |
| QA-011 | Uji reproduksi snapshot lama menggunakan `schema_version` sebelumnya. | K-04 |
| QA-012 | Uji print A4 untuk dokumen pendek dan panjang. | Blueprint 14.2 |
| QA-013 | Uji purge retensi melalui cron dan tombol manual. | PO-03, G-1 |
| QA-014 | Uji uninstall dengan dan tanpa opt-in. | PO-02 |
| QA-015 | Uji migrasi gagal di tengah dan safe mode. | R-2 |
| QA-016 | Uji kontrak Core–Add-on sesuai R-1. | R-1 |
| QA-017 | Uji circuit-breaker saat Core tidak aktif. | PO-07, G-2 |
| QA-018 | Uji tidak adanya fitur lisensi, aktivasi, trial, dan phone-home. | PO-04 |

---

## 3. Glossary — Kamus Istilah Proyek

Glossary berikut menjadi referensi bersama bagi ChatGPT, Gemini, DeepSeek, dan developer.

Istilah tidak boleh diganti atau diberi arti berbeda secara sepihak.

| Istilah | Definisi resmi dalam proyek |
| --- | --- |
| Workspace | Ruang kerja pribadi seorang guru untuk mengelola identitas dan perencanaan pembelajaran. |
| Penugasan | Konteks mengajar yang meliputi jenjang, kelas, fase, mata pelajaran/program, kategori, dan JP. |
| CP | Capaian Pembelajaran; sumber kompetensi yang menjadi dasar penyusunan TP. |
| TP | Tujuan Pembelajaran; sasaran pembelajaran spesifik yang diturunkan dari CP. |
| ATP | Alur Tujuan Pembelajaran; susunan TP berdasarkan urutan pembelajaran. |
| Promes | Program Semester; sumber alokasi TP dan JP pada semester tertentu. |
| Prota | Program Tahunan; rekap otomatis dari Promes Ganjil dan Genap. |
| Modul Ajar | Rancangan pelaksanaan pembelajaran yang terkait dengan TP dan alokasi JP. |
| Snapshot | Salinan data yang digunakan ketika suatu dokumen difinalisasi. |
| Append-only | Pola penyimpanan yang menambahkan versi baru tanpa menimpa versi sebelumnya. |
| Soft delete | Menonaktifkan data tanpa langsung menghapus rekaman secara permanen. |
| Archive | Status arsip untuk data yang tidak lagi aktif digunakan, tetapi metadata dan riwayatnya tetap dipertahankan. |
| Perlu Ditinjau Ulang | Status yang diberikan ketika sumber data dokumen final mengalami perubahan yang memengaruhi relevansinya. |
| `cp_groups` | Tabel identitas kelompok CP yang stabil, terpisah dari versi isi CP. |
| `curriculum_cp` | Tabel yang menyimpan versi isi CP. |
| `active_version_id` | Pointer menuju versi CP yang sedang aktif dalam kelompok CP. |
| `active_snapshot_id` | Pointer menuju snapshot aktif dari suatu dokumen. |
| `superseded_at` | Waktu ketika snapshot digantikan oleh versi baru; menjadi dasar perhitungan masa retensi. |
| Derived ownership | Kepemilikan data relasi yang diturunkan dari entitas induk dan harus divalidasi secara eksplisit. |
| Same-owner validation | Pemeriksaan bahwa seluruh entitas yang terlibat dalam operasi dimiliki akun yang sama. |
| IDOR | Insecure Direct Object Reference; celah yang memungkinkan pengguna mengakses objek milik pengguna lain melalui manipulasi ID. |
| Schema version | Penanda versi struktur data snapshot agar renderer dapat membaca versi lama. |
| Version marker | Penanda versi skema/migrasi yang digunakan untuk mengetahui status migrasi database. |
| Safe mode | Kondisi ketika plugin menonaktifkan fitur operasional karena skema tidak konsisten atau migrasi gagal, disertai pemberitahuan admin. |
| Circuit-breaker | Mekanisme penghentian fitur operasional add-on ketika Core tidak tersedia atau tidak kompatibel, tanpa menyebabkan fatal error. |
| Contract test | Pengujian untuk memastikan Core dan add-on menggunakan kontrak service layer yang sama. |
| DTO | Data Transfer Object; struktur data yang digunakan untuk pertukaran data melalui kontrak service layer. |
| Retention | Kebijakan jangka waktu penyimpanan data sebelum penghapusan permanen. |
| Change Request | Permintaan perubahan formal terhadap requirement, keputusan, atau spesifikasi yang sudah dikunci. |
| P0 | Prioritas fitur yang harus tersedia dalam MVP. |
| P1 | Fitur yang direncanakan setelah MVP. |

### 3.1 Aturan penggunaan istilah

1. Gunakan istilah Indonesia sebagai label utama antarmuka.
2. Nama teknis seperti `cp_groups`, `active_snapshot_id`, dan `superseded_at` dipertahankan persis.
3. Jangan menyamakan status Aktif dengan Final.
4. Jangan menyamakan Tersimpan dengan Final.
5. Jangan menyamakan Soft delete dengan penghapusan permanen.
6. Jangan menyamakan snapshot aktif dengan snapshot historis.
7. Jangan menganggap dokumen arsip otomatis bebas dari retensi snapshot (C-2).

---

## 4. Daftar Keputusan dan Status Resmi

Bagian ini merupakan daftar kendali keputusan. Seluruh keputusan yang sudah FINAL atau TEKNIS MENGIKAT wajib dipertahankan.

### 4.1 Keputusan produk FINAL — PO-01 sampai PO-07

| ID | Keputusan | Status |
| --- | --- | --- |
| PO-01 | Satu akun WordPress = satu sekolah. Tidak ada UI pemilih sekolah. | FINAL |
| PO-02 | Uninstall tidak menghapus data secara default. Penghapusan hanya jika admin mengaktifkan opt-in per situs. | FINAL |
| PO-03 | Retensi `change_events` dan snapshot yang sudah digantikan adalah 3 tahun dari `superseded_at`, melalui WP-Cron mingguan dan tombol manual. | FINAL |
| PO-04 | Semua fitur gratis. Monetisasi berasal dari jasa instalasi dan pelatihan. | FINAL |
| PO-05 | Data siswa Nilai.in diinput manual oleh guru. Tidak ada impor Excel atau integrasi sistem sekolah pada MVP Nilai.in. | FINAL |
| PO-06 | Transfer nilai Soal.in ke Nilai.in dilakukan manual. Tidak ada service `transferScore()` pada MVP. | FINAL |
| PO-07 | Add-on tidak beroperasi ketika Core tidak aktif atau tidak kompatibel. Ada admin notice, tanpa cache atau mode read-only. | FINAL |

**Penegasan dampak:**

- PO-01 membatasi pengguna yang mengajar di beberapa sekolah.
- PO-02 berarti penghapusan data tidak boleh menjadi efek samping uninstall biasa.
- PO-03 tidak mengizinkan snapshot aktif dihapus otomatis.
- PO-04 melarang mekanisme lisensi tersembunyi.
- PO-05 dan PO-06 hanya berlaku pada ekosistem Nilai.in dan Soal.in, bukan menambah fitur siswa pada Core.
- PO-07 tidak boleh diterjemahkan sebagai penggunaan `exit`, `die`, atau fatal error.

### 4.2 Keputusan teknis MENGIKAT — K-01 sampai K-04

| ID | Keputusan | Kewajiban implementasi |
| --- | --- | --- |
| K-01 | Derived ownership | Validasi same-owner eksplisit untuk setiap ID yang terlibat; uji IDOR per tabel relasi baru; transaksi bukan pengganti validasi. |
| K-02 | D2 P0 input inline | Media, alat, dan sumber belajar diinput langsung; sumber berupa teks atau URL opsional; tidak ada mini-D3, picker, katalog, atau server-side fetch. |
| K-03 | CP versioning | Menggunakan `cp_groups`, `curriculum_cp`, dan `active_version_id`; versi lama tidak ditimpa. |
| K-04 | Snapshot append-only | Snapshot ditambahkan sebagai versi baru; pointer aktif diperbarui atomik; renderer memperhitungkan `schema_version`. |

Ketentuan tambahan K-03:

- `cp_groups` menjadi identitas kelompok CP yang stabil.
- `curriculum_cp` menyimpan versi CP.
- `(cp_group_id, version)` harus unik.
- `active_version_id` harus menunjuk versi dari kelompok yang sama.
- Perubahan CP memicu flag peninjauan pada TP dan dokumen turunannya.

Ketentuan tambahan K-04:

- Satu dokumen memiliki satu pointer snapshot aktif.
- `(document_id, version_no)` harus unik.
- Snapshot historis tetap dapat dibuka dan dicetak selama masa retensi.
- Penambahan snapshot dan pembaruan pointer dilakukan dalam satu transaksi.

### 4.3 Keputusan teknis MENGIKAT — R-1 sampai R-3

| ID | Keputusan | Kewajiban |
| --- | --- | --- |
| R-1 | Kontrak service layer contoh dan contract test fixture | Wajib ditetapkan dan lulus sebelum M1 ditutup. |
| R-2 | Migrasi idempotent dengan version marker dan safe mode | Kegagalan migrasi harus dideteksi; fitur operasional dinonaktifkan dengan admin notice. |
| R-3 | Retensi audit konservatif | Snapshot dan `change_events` mengikuti kebijakan retensi PO-03; tidak dihapus di luar kebijakan tersebut. |

R-1 menggunakan contoh kontrak:

`getTeachingContext(owner_user_id, assignment_id): TeachingContextDTO`

Versi contoh:

`contract_version: "1.0.0"`

Struktur respons minimal:

- `contract_version`
- `status`
- `data`
- `error`

Contoh tersebut adalah kontrak pengujian yang wajib disepakati dan diuji, bukan keputusan bahwa seluruh API Core sudah selesai dirancang pada M0.

### 4.4 Penajaman yang diterima — G-1, G-2, C-1, C-2

| ID | Terkait | Penajaman |
| --- | --- | --- |
| G-1 | PO-03 | Purge harus menggunakan batching, locking, guard, log ringkas, dan dry-run opsional. |
| G-2 | PO-07 | Operational circuit-breaker: menu, REST, AJAX, dan cron operasional add-on tidak terdaftar atau menolak dengan `WP_Error`; bukan fatal error. |
| C-1 | PO-03/K-04 | Snapshot historis dapat dibuka dan dicetak selama masa retensi. Snapshot aktif dipertahankan tanpa batas. |
| C-2 | PO-03 | Status arsip tidak mengecualikan snapshot yang sudah digantikan dari retensi. Metadata dokumen induk tetap ada. |

**Rincian G-1:**

1. Penghapusan bertahap, misalnya 100–500 baris per batch.
2. Locking melalui transient atau option.
3. Guard terhadap snapshot aktif dan snapshot yang masih dirujuk rantai revisi.
4. Log ringkas jumlah baris terhapus.
5. Cron dan tombol manual memakai logika yang sama.
6. Dry-run bersifat opsional.

**Rincian G-2:**

Circuit-breaker harus menonaktifkan fungsi operasional add-on tanpa merusak mekanisme lifecycle WordPress. Deactivation hook dan `uninstall.php` tetap berjalan sesuai kebijakan masing-masing.

**Rincian C-1 dan C-2:**

- Snapshot aktif tidak memiliki batas retensi.
- Snapshot yang sudah digantikan mengikuti masa retensi.
- Dokumen induk tetap ada meskipun snapshot historis dihapus.
- Status arsip tidak menjadi pengecualian terhadap retensi snapshot yang sudah digantikan.

### 4.5 Pertanyaan terbuka — OD-02 sampai OD-10

Tidak ada keputusan baru yang dibuat dalam brief ini.

| ID | Pertanyaan | Rekomendasi sementara dalam Decision Log | Status |
| --- | --- | --- | --- |
| OD-02 | Satu ATP utama dan ATP alternatif? | Satu ATP aktif utama per konteks sebagai default; dukung status/arsip jelas. | TERBUKA |
| OD-03 | TP boleh dipakai lintas kelas? | Tidak ada sharing otomatis; gunakan copy/clone terlebih dahulu. | TERBUKA |
| OD-04 | Sumber D3 boleh dipakai lintas kelas/ATP? | Relasi eksplisit ATP/TP; hindari sharing global otomatis. | TERBUKA |
| OD-05 | Prota/Promes draft boleh langsung dicetak? | Preview diperbolehkan; cetak diberi label Draft sampai final. | TERBUKA |
| OD-06 | Tombol Cetak Sampul masuk MVP? | Tunda ke P1. | TERBUKA |
| OD-07 | Export/import data pengguna masuk MVP? | Tunda, tetapi jangan mengunci desain. | TERBUKA |
| OD-08 | Jalur ekstrakurikuler/program khusus? | MVP menyimpan identitas penugasan; tidak memaksakan CP–ATP. | TERBUKA |
| OD-09 | Target minimum PHP/WordPress/MySQL? | Diputuskan awal M1 berdasarkan environment hosting target. | TERBUKA |
| OD-10 | Kebijakan deactivate Core dan add-on? | Deactivate tidak boleh menghapus data. | TERBUKA |

**Catatan khusus OD-10:** Decision Log v1.2 mencatat status FINAL sementara bahwa deaktivasi plugin tidak boleh menghapus data. Namun, OD-10 tetap berada dalam daftar pertanyaan terbuka dan belum dikunci sebagai keputusan permanen. Brief ini mempertahankan perlindungan data tersebut sebagai ketentuan sementara, tanpa menaikkannya menjadi FINAL permanen.

**Catatan khusus OD-04:** meskipun D3 dipindahkan ke P1, pertanyaan tentang relasi sumber dan ATP tetap perlu dicatat untuk desain D3 berikutnya. Jangan menganggap pengeluaran D3 dari MVP otomatis menutup OD-04.

### 4.6 Ringkasan kontrol keputusan

| Kelompok | Jumlah | Perlakuan |
| --- | --- | --- |
| PO FINAL | 7 | Tidak boleh diubah |
| K teknis mengikat | 4 | Tidak boleh diubah sepihak |
| R teknis mengikat | 3 | Tidak boleh diubah sepihak |
| G/C penajaman | 4 | Bagian dari keputusan terkait |
| OD terbuka | 9 | Menunggu keputusan pemilik |

---

## 5. Persona Pengguna

Persona mengikuti Blueprint 3.1. Persona ini merupakan gambaran kebutuhan penggunaan, bukan penambahan jenis role atau sistem hak akses.

### 5.1 Persona A — Guru mata pelajaran

**Kebutuhan utama**

- Menyusun CP, TP, dan ATP.
- Mengelola kalender dan alokasi JP.
- Membuat Prota, Promes, dan Modul Ajar.
- Menghasilkan dokumen siap cetak.

**Risiko UX:** input berulang, terlalu banyak halaman, dan istilah yang tidak konsisten.

### 5.2 Persona B — Guru muatan lokal

**Kebutuhan utama**

- Memasukkan nama mapel secara manual.
- Mengelola CP sendiri.
- Tidak dipaksa mengikuti struktur elemen/aspek mapel umum.
- Menghasilkan dokumen berdasarkan kebutuhan lokal.

**Risiko UX:** sistem terlalu kaku dan mengharuskan struktur mapel bawaan.

### 5.3 Persona C — Guru dengan beberapa kelas

**Kebutuhan utama**

- Menggunakan CP yang sama untuk mapel dan fase yang relevan.
- Mengelola TP/ATP per kelas sesuai kebutuhan.
- Menghindari pencampuran data kelas paralel.
- Memisahkan alokasi dan dokumen berdasarkan konteks kelas.

**Risiko UX:** perubahan data satu kelas memengaruhi kelas lain tanpa disadari.

### 5.4 Persona D — Guru dengan beberapa penugasan

**Kebutuhan utama**

- Mengelola beberapa mapel/program.
- Mengelola JP yang berbeda.
- Memastikan tahun ajaran dan semester tepat.
- Memisahkan dokumen berdasarkan penugasan.

**Risiko UX:** identitas, alokasi waktu, dan dokumen antarpenugasan tertukar.

### 5.5 Batas persona

Sesuai PO-01, guru yang mengajar pada beberapa sekolah tidak dapat menggunakan beberapa konteks sekolah dalam satu akun.

Solusi MVP: akun terpisah untuk masing-masing sekolah.

Jangan menambahkan multi-school selector sebagai solusi UX.

---

## 6. Alur Utama Pengguna

Alur mengikuti Blueprint 3.2, dengan penyesuaian batas MVP setelah keputusan D3 P1.

### Alur kerja Perangkat.in

1. **A — Identitas dan Pengaturan**
   Guru mengisi profil, identitas sekolah, tahun ajaran, semester, dan penugasan mengajar.
2. **B — Perencanaan Dasar**
   Guru memasukkan CP manual, membuat TP, dan menyusun ATP berdasarkan kelas/penugasan.
3. **C — Perencanaan Waktu**
   Guru mengisi kalender pendidikan dan memeriksa rekap hari efektif serta jam efektif.
4. **D1 — Prota / Promes**
   Guru mengalokasikan TP dan JP pada Promes Ganjil dan/atau Genap. Prota menjadi rekap otomatis.
5. **D2 — Modul Ajar**
   Guru membuat Modul Ajar berdasarkan TP dan alokasi JP, termasuk media, alat, dan sumber belajar secara inline.
6. **E — Pengelolaan Dokumen**
   Guru memeriksa status dokumen, meninjau perubahan, melakukan finalisasi, melihat pratinjau, dan mencetak atau menyimpan PDF.

### 6.1 Ketergantungan antarbagian

| Modul | Sumber data | Hasil |
| --- | --- | --- |
| A | Input guru | Identitas dan konteks kerja |
| B | A | CP, TP, ATP |
| C | A | Kalender dan kapasitas waktu |
| D1 | A, B, C | Promes dan Prota |
| D2 | A, B, D1 | Modul Ajar |
| E | D1, D2 dan data dokumen terkait | Pratinjau, finalisasi, cetak/PDF |

### 6.2 Aturan alur yang tidak boleh dilanggar

1. Alur dependensi bukan penguncian mutlak. Guru tetap dapat menyimpan draft parsial.
2. CP dapat dipakai sebagai sumber beberapa TP.
3. ATP dapat berisi satu TP; tidak boleh otomatis dianggap tidak lengkap.
4. Promes Ganjil dan Genap merupakan sumber alokasi yang independen.
5. Prota tidak memiliki input alokasi manual tersendiri.
6. JP Modul Ajar gabungan tidak boleh melebihi alokasi TP pada Promes.
7. Perubahan sumber tidak boleh menimpa dokumen final.
8. Status Perlu Ditinjau Ulang harus menunjukkan adanya perubahan yang perlu diperiksa guru.
9. D2 menggunakan input inline K-02; D3 tidak menjadi menu operasional MVP.

### 6.3 Prinsip onboarding

Sesuai Blueprint:

- Checklist awal dapat dilewati dan dilanjutkan.
- Tidak wajib mengisi semua modul sekaligus.
- Data demonstrasi harus diberi label CONTOH.
- Setiap halaman menjelaskan sumber data dan dampak perubahan.
- Sistem tidak boleh memaksa guru menyelesaikan seluruh alur untuk sekadar mencoba plugin.

---

## 7. Non-goals MVP

Bagian ini mengacu pada Blueprint 1.6 dan 2.3 serta keputusan pemilik produk.

### 7.1 Fitur yang tidak dibangun dalam Core MVP

| No. | Non-goal | Perlakuan |
| --- | --- | --- |
| 1 | e-Rapor | Bukan bagian Core |
| 2 | Sistem nilai siswa | Add-on Nilai.in |
| 3 | Presensi siswa | Di luar MVP |
| 4 | LMS | Di luar MVP |
| 5 | Bank soal | Add-on Soal.in |
| 6 | Manajemen sekolah terpusat | Di luar MVP |
| 7 | Multi-school dalam satu akun | Dilarang oleh PO-01 |
| 8 | Approval kepala sekolah | Tidak tersedia |
| 9 | Sinkronisasi Google Drive | Tidak tersedia |
| 10 | Sinkronisasi OneDrive | Tidak tersedia |
| 11 | Sinkronisasi Dropbox | Tidak tersedia |
| 12 | Inspeksi isi folder cloud | Tidak tersedia |
| 13 | AI generatif untuk menyusun CP/TP/Modul Ajar | Tidak tersedia |
| 14 | Penentuan kalender resmi otomatis | Tidak tersedia |
| 15 | Penentuan alokasi JP otomatis atas nama sekolah | Tidak tersedia |
| 16 | D3 terstruktur | P1 |
| 17 | Cetak Sampul | Menunggu OD-06; rekomendasi P1 |
| 18 | Export/import data pengguna | Menunggu OD-07 |

### 7.2 Non-goals arsitektur

- Tidak bergantung pada Elementor, Meta Box, atau plugin page builder.
- Tidak menyediakan API untuk transfer nilai Soal.in ke Nilai.in pada MVP.
- Tidak mengizinkan add-on mengakses tabel Core secara langsung.
- Tidak menyimpan cache konteks Core untuk dipakai add-on ketika Core nonaktif.
- Tidak membuat sistem lisensi, trial, aktivasi komersial, atau phone-home.
- Tidak membuat sistem multi-school tanpa Change Request.
- Tidak membangun repositori sumber pembelajaran dalam D2.

### 7.3 Hal yang tetap wajib walaupun bukan fitur tambahan

Beberapa kemampuan teknis tetap wajib sebagai fondasi MVP:

- Ownership dan pemeriksaan IDOR.
- Migrasi database yang aman.
- Snapshot dan reproduksi dokumen.
- Audit perubahan penting.
- Retensi data sesuai PO-03.
- Service layer dan kontrak integrasi sesuai R-1.
- Safe mode sesuai R-2.

Non-goal bukan alasan untuk menghilangkan kontrol integritas data.

---

## 8. Acceptance Criteria M0

M0 dinyatakan selesai hanya jika seluruh kriteria berikut terpenuhi.

| ID | Kriteria penerimaan | Bukti yang harus tersedia |
| --- | --- | --- |
| M0-AC-01 | Requirement Register memiliki tujuh kelompok ID. | Daftar PRD, UX, DB, API, SEC, DOC, QA. |
| M0-AC-02 | Setiap requirement memiliki ID unik dan tidak duplikat. | Pemeriksaan konsistensi register. |
| M0-AC-03 | Requirement memiliki prioritas/status dan keterkaitan keputusan bila relevan. | Kolom prioritas, status, dan referensi. |
| M0-AC-04 | Glossary mencakup minimal 15 istilah. | Daftar istilah dan definisi. |
| M0-AC-05 | PO-01 sampai PO-07 tercatat sebagai FINAL. | Matriks keputusan. |
| M0-AC-06 | K-01 sampai K-04 dan R-1 sampai R-3 tercatat sebagai TEKNIS MENGIKAT. | Matriks keputusan. |
| M0-AC-07 | G-1, G-2, C-1, dan C-2 tercatat sebagai PENAJAMAN. | Matriks keputusan. |
| M0-AC-08 | OD-02 sampai OD-10 tetap TERBUKA. | Daftar open decisions. |
| M0-AC-09 | Persona mencakup empat jenis pengguna Blueprint 3.1. | Empat persona. |
| M0-AC-10 | Alur pengguna mencakup A sampai E. | Diagram/alur utama. |
| M0-AC-11 | D3 dinyatakan P1, bukan MVP. | Batas ruang lingkup M0–M11. |
| M0-AC-12 | D2 tetap menggunakan input inline sesuai K-02. | Requirement dan catatan batas D2. |
| M0-AC-13 | Non-goals sesuai Blueprint 1.6 dan 2.3. | Daftar non-goals. |
| M0-AC-14 | Tidak ada keputusan FINAL yang berubah. | Pemeriksaan silang dengan Decision Log v1.2. |
| M0-AC-15 | Konflik atau kekosongan spesifikasi ditandai, tidak diisi dengan asumsi. | Daftar isu dan pertanyaan terbuka. |
| M0-AC-16 | Brief tersedia dalam bahasa Indonesia. | Dokumen brief. |
| M0-AC-17 | Hasil audit Gemini ditanggapi dan keputusan pemilik dicatat. | Audit report dan Decision Log hasil revisi bila diperlukan. |

### 8.1 Definition of Done M0

M0 dapat ditutup jika:

- [ ] Seluruh 17 acceptance criteria terpenuhi.
- [ ] Gemini menyelesaikan audit independen.
- [ ] Semua temuan audit memiliki status: diterima, ditolak dengan alasan, atau ditunda.
- [ ] Tidak ada konflik requirement besar yang belum ditandai.
- [ ] Tidak ada blocker yang disembunyikan dalam asumsi.
- [ ] Pemilik produk menyetujui brief sebagai baseline kerja M1.

**Catatan:** persetujuan brief M0 tidak berarti seluruh pertanyaan OD sudah ditutup. OD tetap dapat terbuka sampai waktunya diperlukan.

---

## 9. Catatan Risiko dan Isu yang Perlu Dikonfirmasi

Sebagai Product Owner & System Architect, saya tidak akan menganggap semua spesifikasi sudah sempurna hanya karena sudah memiliki nomor versi.

Ada beberapa hal yang perlu diawasi sebelum M1.

### 9.1 Isu spesifikasi

| ID | Temuan | Tindakan |
| --- | --- | --- |
| M0-R01 | Relasi `learning_sources.atp_id` masih berpotensi bertentangan dengan pemindahan D3 ke P1. | Bahas dalam ERD M1. |
| M0-R02 | OD-04 masih terbuka mengenai penggunaan sumber D3 lintas kelas/ATP. | Jangan menetapkan relasi final sekarang. |
| M0-R03 | Mekanisme propagasi Perlu Ditinjau Ulang belum sepenuhnya dirinci. | Buat matriks dependensi dan hard block/soft warning pada M5/M6. |
| M0-R04 | Batas payload snapshot dan sanitasi JSON belum ditentukan. | ADR M1. |
| M0-R05 | Strategi locking dan pemulihan stale-lock belum terperinci. | ADR M1. |
| M0-R06 | Target PHP/WordPress/MySQL belum ditetapkan. | OD-09 pada awal M1. |
| M0-R07 | Penamaan direktori `workspace` dan `profile` belum konsisten. | Kunci struktur direktori kanonik M1. |
| M0-R08 | Rumus dan durasi Jadwal v3 perlu diverifikasi. | Audit formula Excel. |

### 9.2 Pemeriksaan kritis Jadwal v3

Ada satu hal yang perlu diperhatikan sebelum jadwal menjadi baseline operasional.

| Komponen | Perhitungan |
| --- | --- |
| M0 | 6 hari × 5 jam = 30 jam |
| M1–M11 | 22 minggu kalender × 15 jam = 330 jam |
| Total | 360 jam |
| Hari kerja | 6 + 66 = 72 hari |

Perhitungan jam dan hari tersebut konsisten dengan periode 4 Januari–6 Juni 2027.

**Total beban kerja:** 72 hari kerja dan 360 jam efektif. Rentang kalender proyek sekitar 23,29 minggu. Penyebutan "24 minggu" merupakan pembulatan perencanaan, bukan durasi kalender tepat.

### 9.3 Risiko terbesar yang harus dijaga

Ada tiga risiko yang menurut saya paling penting:

1. **Scope creep:** fitur D3, export/import, atau fitur tambahan masuk ke MVP tanpa Change Request.
2. **Kompleksitas arsitektur:** pengembangan snapshot, ownership, dan versioning terlalu rumit untuk kebutuhan workspace pribadi guru.
3. **Ketidakjelasan status:** guru tidak mengetahui apakah dokumen sekadar tersimpan, aktif, final, atau harus ditinjau ulang.

Mitigasi utama: prioritaskan kebutuhan yang dapat diuji dan jangan membuat keputusan arsitektur berdasarkan asumsi.

---

## 10. Rencana Pelaksanaan M0

Alokasi berikut merupakan pembagian 30 jam, bukan penambahan pekerjaan di luar M0.

| Tanggal | Fokus | Jam |
| --- | --- | --- |
| 26 Des | Product scope dan requirement register | 5 |
| 27 Des | Requirement register dan dependensi | 5 |
| 28 Des | Glossary dan keputusan produk | 5 |
| 29 Des | Persona dan alur utama | 5 |
| 30 Des | Non-goals, acceptance criteria, pemeriksaan konflik | 5 |
| 31 Des | Finalisasi brief dan persiapan audit Gemini | 5 |
| **Total** | | **30** |

### Tahapan kolaborasi

1. **Tahap 1 — ChatGPT (Product Owner & System Architect)**
   Menghasilkan brief M0 dan mengunci baseline requirement awal.
   Draf disusun.
2. **Tahap 2 — Gemini (Technical Analyst & Independent Reviewer)**
   Memeriksa konsistensi requirement, keputusan, dependensi, risiko, dan kekosongan spesifikasi.
   Output: laporan audit beserta tingkat Critical, High, Medium, dan Low.
3. **Tahap 3 — ChatGPT (Product Owner & System Architect)**
   Memeriksa temuan Gemini, menerima atau menolak temuan dengan alasan, dan mengajukan keputusan kepada pemilik produk bila diperlukan.
4. **Tahap 4 — Pemilik Produk**
   Menyetujui baseline M0. Perubahan keputusan FINAL hanya melalui Change Request.

**Catatan:** Wasit AI bersifat ad hoc — dipanggil hanya saat deadlock. Bukan peran rutin dalam alur 7 tahap.

---

## 11. Hasil Akhir yang Harus Disimpan

Setelah audit dan persetujuan selesai, dokumen proyek minimal memiliki:

| Dokumen | Fungsi |
| --- | --- |
| `BRIEF_M0_PRODUCT_FREEZE_v1.0.md` | Baseline requirement M0 |
| `REQUIREMENT_REGISTER_v1.0.md` | Daftar requirement terstruktur |
| `GLOSSARY_PERANGKAT.IN_v1.0.md` | Kamus istilah bersama |
| `M0_AUDIT_GEMINI.md` | Hasil audit independen |
| `DECISION_LOG.md` | Catatan keputusan yang diperbarui jika ada keputusan baru |
| `CHANGELOG.md` | Riwayat perubahan dokumen |

Dokumen Blueprint v1.2 tetap menjadi sumber kebenaran induk. Brief M0 tidak menggantikannya.

---

## 12. Penilaian PO dan Keputusan yang Belum Boleh Diambil

Ada satu prinsip yang ingin saya pertahankan selama M0:

**Jangan mengubah masalah spesifikasi menjadi keputusan teknis hanya supaya dokumen terlihat lengkap.**

Secara khusus:

- Jangan memutuskan OD-02 sampai OD-10 atas nama pemilik produk.
- Jangan mengubah PO-01 sampai PO-07.
- Jangan mengubah K-01 sampai K-04 dan R-1 sampai R-3.
- Jangan memperluas D2 menjadi D3 terselubung.
- Jangan membuat ERD final sebelum pekerjaan M1.
- Jangan menganggap rekomendasi sementara sebagai keputusan yang sudah disetujui.

**Dua catatan administratif sebelum brief ini ditetapkan:**

1. Pencarian dokumen yang tersedia berhasil menemukan Blueprint v1.2, tetapi belum berhasil memverifikasi isi lengkap file Panduan Kolaborasi 3 AI v1.2. Karena itu, brief ini terutama menggunakan Blueprint dan Decision Log yang tersedia. Panduan perlu diperiksa silang sebelum baseline final.
2. Workbook Jadwal v3 perlu diperiksa untuk memastikan label 24 minggu dan penempatan buffer tidak bertentangan dengan tanggal serta total jam.

**Status akhir brief: REVISI TAHAP 3 — siap verifikasi akhir dan penguncian baseline.**

Brief ini siap dijadikan baseline M0 setelah verifikasi Panduan Kolaborasi v1.2 dan workbook Jadwal v3 selesai.