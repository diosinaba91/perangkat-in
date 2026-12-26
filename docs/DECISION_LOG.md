# DECISION LOG — PERANGKAT.IN

**Versi:** 1.3 (diperbarui dengan OD-09, DEC-M1-01, dan catatan penajaman M1)
**Tanggal:** 26 Desember 2026
**Pemilik keputusan:** DSign.web.id / pemilik produk
**Status:** Dokumen kerja — mencatat keputusan FINAL, keputusan teknis mengikat, penajaman, pertanyaan terbuka, dan keputusan M1

---

## Cara membaca Decision Log

| Label | Arti |
| --- | --- |
| **FINAL** | Keputusan produk yang disepakati pemilik produk. Tidak boleh diubah tanpa Change Request. |
| **TEKNIS MENGIKAT** | Keputusan implementasi yang ditetapkan wasit AI. Mengikat kedua AI; perubahan via Change Request teknis. |
| **PENAJAMAN** | Penajaman teknis/redaksional dari Gemini atau ChatGPT yang diterima wasit. Bagian dari keputusan terkait. |
| **SEMENTARA** | Keputusan sementara yang menunggu konfirmasi pemilik produk. Dapat diubah tanpa Change Request penuh. |
| **DITUTUP** | Pertanyaan terbuka yang sudah terjawab. |
| **TERBUKA** | Pertanyaan yang masih menunggu keputusan. |

---

## A. KEPUTUSAN PRODUK FINAL (PO)

### PO-01 — Satu akun = satu sekolah

| Elemen | Isi |
| --- | --- |
| **ID** | PO-01 |
| **Tanggal** | 25 Desember 2026 |
| **Konteks** | OD-01: apakah satu akun mendukung beberapa sekolah/konteks identitas? |
| **Keputusan** | **Satu akun WordPress = satu sekolah.** Tidak ada UI pemilih sekolah. Tidak ada relasi many-to-one user→sekolah. Satu baris profil sekolah per `owner_user_id`. |
| **Alasan** | Kesederhanaan MVP; menghindari kompleksitas skema dan UI yang belum dibutuhkan. |
| **Dampak** | OD-01 ditutup. Guru dengan beberapa penugasan di sekolah berbeda harus memakai akun terpisah atau menunggu versi berikutnya. Perubahan ke multi-sekolah di masa depan = Change Request + migrasi skema. |
| **Status** | **FINAL** |
| **Acuan Blueprint** | 5.3, 17.3 OD-01 |

---

### PO-02 — Uninstall: data tetap ada, hapus hanya jika opt-in

| Elemen | Isi |
| --- | --- |
| **ID** | PO-02 |
| **Tanggal** | 25 Desember 2026 |
| **Konteks** | OD-11: kebijakan uninstall Core dan add-on. |
| **Keputusan** | `uninstall.php` **tidak menghapus data secara default**. Sediakan opsi di pengaturan: "Hapus semua data Perangkat.in saat plugin dihapus" — **default tidak dicentang**. Jika dicentang, hapus semua tabel, opsi, dan metadata milik plugin. Opsi opt-in adalah **per-situs** (admin WordPress yang centang), bukan per-user. |
| **Alasan** | Mencegah kehilangan data akibat penghapusan plugin yang tidak sengaja. |
| **Dampak** | OD-11 ditutup. Test case: uninstall tanpa opt-in → data utuh; uninstall dengan opt-in → data terhapus bersih. |
| **Status** | **FINAL** |
| **Acuan Blueprint** | 12.3, 17.3 OD-11 |

---

### PO-03 — Retensi data: 3 tahun dari `superseded_at`, cron + manual

| Elemen | Isi |
| --- | --- |
| **ID** | PO-03 |
| **Tanggal** | 25 Desember 2026 |
| **Konteks** | OD-12 dan OD-13: retensi data dan penghapusan permanen. |
| **Keputusan** | **a)** Data yang dihapus otomatis: `change_events` + `document_snapshots` yang sudah digantikan (`superseded_at IS NOT NULL`). **b)** Umur dihitung dari `superseded_at`, bukan `created_at`. **c)** Eksekusi: WP-Cron mingguan + tombol manual "Bersihkan sekarang" di pengaturan. Default **3 tahun**, dapat diubah admin. Konfirmasi menampilkan jumlah baris sebelum hapus. |
| **Yang TIDAK dihapus otomatis** | Snapshot aktif (`active_snapshot_id`); versi lama `curriculum_cp`; `documents` berstatus arsip (metadata tetap; snapshot digantikan mengikuti retensi — lihat C-2). |
| **Alasan** | Mencegah pertumbuhan database tak terkendali tanpa mengorbankan data yang masih dipakai atau sengaja diarsipkan guru. |
| **Dampak** | OD-12 dan OD-13 ditutup. Kolom `superseded_at` wajib ada di `document_snapshots`. WP-Cron tidak diandalkan sebagai satu-satunya mekanisme; tombol manual adalah jalur yang dijamin. |
| **Status** | **FINAL** |
| **Acuan Blueprint** | 12.3, 17.3 OD-12/OD-13, 11.2 |
| **Penajaman terkait** | G-1 (batching/locking/guard/log), C-1 (reproduksibilitas selama retensi), C-2 (status arsip vs retensi), AUD-M1-H1 (event_status & superseded_at) |

**G-1 — Penajaman teknis PO-03 (dari Gemini, diterima wasit):**
> Penghapusan retensi wajib: (a) **batch/chunked** (mis. 100–500 baris per batch); (b) **locking** via transient/option untuk mencegah proses ganda; (c) **guard** bahwa snapshot yang masih ditunjuk `active_snapshot_id` atau masih dirujuk rantai revisi tidak terhapus; (d) **log ringkas** jumlah baris terhapus per eksekusi; (e) tombol manual menjalankan **logika yang sama** dengan cron, bukan jalur terpisah; (f) **dry-run** opsional sebelum eksekusi.

**C-1 — Penajaman PO-03 (dari ChatGPT, diterima wasit):**
> Kemampuan membuka dan mencetak snapshot historis berlaku **selama snapshot berada dalam masa retensi**. Snapshot aktif tetap dipertahankan tanpa batas waktu. Setelah retensi, snapshot yang sudah digantikan dapat dihapus; metadata dokumen induk tetap ada.

**C-2 — Penajaman PO-03 (dari ChatGPT, diterima wasit):**
> Status arsip pada `documents` **tidak** mengecualikan snapshot yang sudah digantikan dari retensi. Yang dipertahankan: (a) metadata `documents` berstatus arsip; (b) snapshot aktif (`active_snapshot_id`). Snapshot lama yang sudah digantikan mengikuti retensi 3 tahun, **termasuk** bila dokumen induknya berstatus arsip. Penghapusan snapshot historis **tidak** menghapus metadata dokumen induk.

**AUD-M1-H1 — Penajaman `change_events` (dari audit M1, diterima Tahap 3):**
> `superseded_at` hanya diisi ketika event benar-benar digantikan oleh event baru untuk status/kondisi logis yang sama. Event aktif (`event_status = 'open'`) tidak boleh diberi `superseded_at` hanya karena ada event baru pada entitas yang sama. Event dengan `superseded_at IS NULL` tidak boleh dihapus oleh retensi PO-03. Event tergantikan dapat dihapus setelah 3 tahun. Purge wajib guard + log.

---

### PO-04 — Semua fitur gratis; monetisasi dari jasa instalasi & pelatihan

| Elemen | Isi |
| --- | --- |
| **ID** | PO-04 |
| **Tanggal** | 25 Desember 2026 |
| **Konteks** | Kebijakan lisensi dan distribusi Soal.in serta Nilai.in. |
| **Keputusan** | **Semua fitur gratis.** Tidak ada kode lisensi, aktivasi, trial, phone-home, atau fitur premium terkunci. Monetisasi dari **jasa instalasi dan pelatihan penggunaan**. |
| **Alasan** | Model bisnis jasa; menghindari kompleksitas lisensi dan pembatasan fitur. |
| **Dampak** | Pertanyaan terbuka lisensi add-on ditutup. Add-on tetap wajib memeriksa kompatibilitas versi Core (teknis, bukan komersial). Risiko bisnis: tidak ada mekanisme mencegah pihak lain menjual ulang plugin — dicatat sebagai risiko produk, bukan blocker. |
| **Status** | **FINAL** |
| **Acuan Blueprint** | 17.2, 17.3 keputusan terbuka ekosistem add-on |

---

### PO-05 — Data siswa Nilai.in: input manual guru

| Elemen | Isi |
| --- | --- |
| **ID** | PO-05 |
| **Tanggal** | 25 Desember 2026 |
| **Konteks** | Sumber data induk siswa pada Nilai.in. |
| **Keputusan** | **Input manual guru** di Nilai.in. Tidak ada impor Excel, tidak ada integrasi sistem sekolah (Dapodik, dsb.) di MVP Nilai.in. Field: nama, nomor induk, kelas, status aktif, riwayat pindah (jika ada). |
| **Alasan** | Kesederhanaan; integrasi sistem sekolah butuh spesifikasi dan kesepakatan terpisah. |
| **Dampak** | Pertanyaan terbuka sumber data siswa ditutup. **Tidak mengubah Blueprint Core** — tabel siswa tidak masuk Perangkat.in. |
| **Status** | **FINAL (untuk Nilai.in)** |
| **Acuan Blueprint** | 17.3 keputusan terbuka ekosistem add-on |

---

### PO-06 — Transfer nilai Soal.in → Nilai.in: manual

| Elemen | Isi |
| --- | --- |
| **ID** | PO-06 |
| **Tanggal** | 25 Desember 2026 |
| **Konteks** | Mekanisme hubungan hasil ujian dari Soal.in ke Nilai.in. |
| **Keputusan** | **Manual** — guru mengetik ulang nilai di Nilai.in. Tidak ada service layer `transferScore()` di MVP. |
| **Alasan** | Mengurangi kompleksitas kontrak integrasi; menghindari risiko integritas data lintas-plugin. |
| **Dampak** | Pertanyaan terbuka mekanisme transfer nilai ditutup. Service layer Core v1 tidak perlu menyediakan kontrak transfer nilai. |
| **Status** | **FINAL (untuk integrasi add-on)** |
| **Acuan Blueprint** | 17.3 keputusan terbuka ekosistem add-on |

---

### PO-07 — Add-on saat Core nonaktif: mati total + pesan jelas

| Elemen | Isi |
| --- | --- |
| **ID** | PO-07 |
| **Tanggal** | 25 Desember 2026 |
| **Konteks** | Kebijakan penggunaan data cache add-on ketika Core tidak aktif. |
| **Keputusan** | Add-on **wajib** memeriksa: Core terpasang? aktif? versi kompatibel? Jika tidak, **fitur operasional dinonaktifkan** + admin notice jelas (bukan fatal error). **Tidak ada** data cache, **tidak ada** mode read-only. |
| **Alasan** | Menghindari data basi yang menyesatkan; memastikan integritas konteks akademik. |
| **Dampak** | Pertanyaan terbuka cache add-on ditutup. Test case blocker sesuai Blueprint 14.4 tetap berlaku. |
| **Status** | **FINAL** |
| **Acuan Blueprint** | 11.6 E, 14.4, 17.3 |
| **Penajaman terkait** | G-2 (operational circuit-breaker) |

**G-2 — Penajaman PO-07 (dari Gemini, diterima wasit):**
> "Mati total" berarti **operational circuit-breaker**: semua menu, REST route, AJAX handler, dan cron operasional add-on tidak terdaftar atau menolak dengan `WP_Error` + admin notice jelas. **Bukan** `exit`/`die`, **bukan** penghapusan capability/option, **bukan** fatal error. Deactivation hook dan `uninstall.php` tetap berjalan sesuai PO-02.

---

## B. KEPUTUSAN TEKNIS MENGIKAT (K dan R)

### K-01 — Derived ownership untuk tabel relasi

| Elemen | Isi |
| --- | --- |
| **ID** | K-01 |
| **Tanggal** | 25 Desember 2026 |
| **Keputusan** | Derived ownership untuk MVP, **dengan syarat mengikat:** (1) setiap service/repository method memvalidasi same-owner eksplisit terhadap `owner_user_id` entitas induk; (2) validasi berlaku untuk **seluruh ID** yang terlibat dalam satu operasi; (3) transaksi database tidak menggantikan validasi ownership; (4) uji IDOR lintas-akun wajib sebagai test case blocker per tabel relasi baru; (5) tabel junction boleh punya `owner_user_id` sendiri jika ada alasan query/filter. Composite FK tidak dipaksakan di MVP. |
| **Alasan** | Menyeimbangkan keamanan dan kompleksitas skema/migrasi di shared hosting. |
| **Dampak** | 11.2, 12.1, 14.2 diperbarui. Skenario uji IDOR relasi (Blueprint 14.2) menjadi blocker. |
| **Status** | **TEKNIS MENGIKAT** |
| **Acuan Blueprint** | 11.2, 12.1, 14.2 |
| **Penajaman terkait** | AUD-M1-H2 (junction tanpa owner redundan; validasi same-owner + IDOR) |

**AUD-M1-H2 — Penajaman K-01 (dari audit M1, diterima Tahap 3):**
> Untuk Schema v1, `learning_atp_items`, `promes_allocations`, `module_tp_items` tetap **tanpa** `owner_user_id` redundan — derived ownership melalui tabel induk. Repository tidak boleh hanya memeriksa ID junction; semua ID induk dan anak harus divalidasi same-owner; uji IDOR harus mencakup akses melalui junction. Penambahan `owner_user_id` di masa depan harus didasarkan pada kebutuhan query/performa terukur.

---

### K-02 — Input inline D2 pada P0

| Elemen | Isi |
| --- | --- |
| **ID** | K-02 |
| **Tanggal** | 25 Desember 2026 |
| **Keputusan** | D2 P0 memiliki media pembelajaran, alat pembelajaran, dan sumber belajar sebagai **input inline sederhana**. Sumber belajar boleh teks atau URL manual opsional; URL hanya divalidasi sintaksis dan skema http/https. **Tidak ada** tabel repositori, katalog, pemetaan ATP/TP, picker, atau mini-D3 pada P0. Tidak ada fetch server-side atau klaim akses URL. |
| **Alasan** | Menjaga batas P0/P1; D3 tetap P1. |
| **Dampak** | 8.2.1, 8.3.3, 16.2 diperbarui. Penambahan mini-D3 di D2 = Change Request. |
| **Status** | **TEKNIS MENGIKAT** |
| **Acuan Blueprint** | 8.2.1, 8.3.3, 16.2 |

---

### K-03 — Riwayat versi CP dengan `cp_groups`

| Elemen | Isi |
| --- | --- |
| **ID** | K-03 |
| **Tanggal** | 25 Desember 2026 |
| **Keputusan** | Tabel `cp_groups` (identitas kelompok stabil: `id`, `owner_user_id`, `group_key`, `subject_ref`, `phase_ref`, `created_at`) + `curriculum_cp` sebagai versi (`id`, `owner_user_id`, `cp_group_id`, `version`, `content`, `curriculum_year`, `source_ref`, `status`, `created_at`) + `cp_groups.active_version_id`. Aturan: `active_version_id` wajib menunjuk baris `curriculum_cp` dengan `cp_group_id` sama; `(cp_group_id, version)` unik; versi lama tidak ditimpa; perubahan CP memicu flag Perlu Ditinjau Ulang pada TP dan dokumen turunan; `owner_user_id` ada di `cp_groups` dan `curriculum_cp`. |
| **Alasan** | Menghindari sumber kebenaran ganda; memudahkan query CP aktif per mapel/fase. |
| **Dampak** | 6.1, 6.1.1, 11.2 diperbarui. Ini keputusan implementasi, bukan perubahan keputusan produk FINAL. |
| **Status** | **TEKNIS MENGIKAT** |
| **Acuan Blueprint** | 6.1, 6.1.1, 11.2 |

---

### K-04 — Snapshot append-only dengan pointer atomik

| Elemen | Isi |
| --- | --- |
| **ID** | K-04 |
| **Tanggal** | 25 Desember 2026 |
| **Keputusan** | `documents` dengan referensi `(entity_type, entity_id)` + whitelist tipe + validasi ownership; satu pointer `active_snapshot_id`; `document_snapshots` append-only; `(document_id, version_no)` unik; `active_snapshot_id` wajib menunjuk snapshot milik dokumen yang sama; penambahan snapshot + update pointer atomik dalam satu transaksi; snapshot historis dapat dibuka/dicetak tanpa bergantung pada status aktif atau keberadaan entitas sumber; renderer memperhitungkan `schema_version`; snapshot historis diuji dengan versi lama. |
| **Alasan** | Menjamin reproduksibilitas dokumen final dan integritas pointer. |
| **Dampak** | 9.4, 10.2, 11.2, 14.2 diperbarui. Snapshot aktif tidak pernah dihapus otomatis (lihat PO-03). |
| **Status** | **TEKNIS MENGIKAT** |
| **Acuan Blueprint** | 9.4, 10.2, 11.2, 14.2 |

---

### R-1 — Kontrak service layer Core–Add-on: contoh + contract test

| Elemen | Isi |
| --- | --- |
| **ID** | R-1 |
| **Tanggal** | 25 Desember 2026 |
| **Keputusan** | Sebelum M1 ditutup, tetapkan **satu kontrak contoh** (`getTeachingContext(owner_user_id, assignment_id): TeachingContextDTO` dengan `contract_version: "1.0.0"`) sebagai **contract test fixture** yang wajib lulus di Core dan di add-on percobaan. Struktur respons standar: `contract_version`, `status`, `data`, `error`. |
| **Alasan** | Menegakkan 11.6 D; mencegah add-on "lulus" PoC dengan kontrak berbeda-beda. |
| **Dampak** | 11.6 D, 14.4 diperbarui. Bukan fitur baru — penegakan kontrak yang sudah ada. |
| **Status** | **TEKNIS MENGIKAT** |
| **Acuan Blueprint** | 11.6 D, 14.4 |
| **Penajaman terkait** | AUD-M1-C1 (status `"ok"`/`"error"`, bukan `"success"`) |

**AUD-M1-C1 — Penajaman R-1 (dari audit M1, diterima Tahap 3):**
> Nilai `status` hanya **`"ok"`** dan **`"error"`** — bukan `"success"`. Bentuk respons konsisten antara Core dan add-on. Contract test harus menguji kedua kondisi. `owner_user_id` tidak boleh dipercaya hanya karena dikirim pemanggil — tetap validasi terhadap pengguna yang sedang terautentikasi.

---

### R-2 — Migrasi gagal: idempotent + safe mode

| Elemen | Isi |
| --- | --- |
| **ID** | R-2 |
| **Tanggal** | 25 Desember 2026 |
| **Keputusan** | Setiap migrasi **wajib idempotent** dan **wajib punya version marker** sebelum/sesudah. Jika migrasi gagal, plugin **wajib masuk safe mode** (fitur operasional nonaktif, admin notice jelas), **bukan** fatal error. Plugin wajib mendeteksi skema tidak konsisten dan menolak beroperasi daripada merusak data. Uji "kegagalan migrasi di tengah" wajib sebagai test case blocker. |
| **Alasan** | DDL MySQL/MariaDB dapat implicit commit; rollback penuh tidak selalu dapat dijanjikan di shared hosting. |
| **Dampak** | 11.5, 14.2 diperbarui. Backup sebelum migrasi tetap tanggung jawab operator. |
| **Status** | **TEKNIS MENGIKAT** |
| **Acuan Blueprint** | 11.5, 14.2 |
| **Penajaman terkait** | AUD-M1-M2 (migration_key immutable; checksum bukan satu-satunya penentu; schema drift terpisah) |

**AUD-M1-M2 — Penajaman R-2 (dari audit M1, diterima Tahap 3):**
> Gunakan `migration_key` yang immutable untuk setiap migrasi skema (mis. `001_create_core_tables`). Migrasi yang sudah dirilis tidak diedit untuk mengubah skema — perubahan berikutnya dibuat sebagai migrasi baru. Checksum tetap boleh disimpan sebagai catatan integritas, tetapi perubahan checksum pada migrasi yang sudah selesai **tidak** otomatis menjalankan ulang migrasi. Ketidaksesuaian struktur database yang berbahaya ditangani melalui deteksi **schema drift** dan safe mode. Migrasi gagal di tengah harus dapat didiagnosis dan dilanjutkan dengan aman — bukan dijalankan ulang secara buta.

---

### R-3 — Retensi audit: default konservatif

| Elemen | Isi |
| --- | --- |
| **ID** | R-3 |
| **Tanggal** | 25 Desember 2026 |
| **Keputusan** | Snapshot dan `change_events` tidak dihapus otomatis di luar kebijakan PO-03; wajib ada mekanisme manual purge berdasarkan tanggal. |
| **Alasan** | Menjaga kepatuhan OD-12 tanpa mengunci kebijakan final. |
| **Dampak** | Sudah tercakup dan diperjelas oleh PO-03. |
| **Status** | **TEKNIS MENGIKAT** |
| **Acuan Blueprint** | 12.4, 17.3 OD-12 |

---

## C. PENAJAMAN DARI GEMINI & CHATGPT (DITERIMA WASIT)

| ID | Sumber | Terkait | Isi |
| --- | --- | --- | --- |
| **G-1** | Gemini | PO-03 | Purge retensi wajib batching/chunked, locking via transient/option, guard snapshot aktif/dirujuk, log ringkas, tombol manual logika sama dengan cron, dry-run opsional. |
| **G-2** | Gemini | PO-07 | "Mati total" = operational circuit-breaker: menu/REST/AJAX/cron operasional add-on tidak terdaftar atau menolak dengan `WP_Error` + admin notice; bukan `exit`/`die`, bukan hapus capability/option, bukan fatal error; deactivation hook dan `uninstall.php` tetap berjalan sesuai PO-02. |
| **C-1** | ChatGPT | PO-03, K-04 | Kemampuan membuka/mencetak snapshot historis berlaku selama masa retensi; snapshot aktif tanpa batas waktu; setelah retensi snapshot digantikan dapat dihapus; metadata dokumen induk tetap ada. |
| **C-2** | ChatGPT | PO-03 | Status arsip pada `documents` tidak mengecualikan snapshot digantikan dari retensi; metadata dokumen arsip dan snapshot aktif dipertahankan; snapshot digantikan mengikuti retensi 3 tahun termasuk bila dokumen induk arsip; penghapusan snapshot historis tidak menghapus metadata dokumen induk. |

**Status:** **PENAJAMAN — bagian dari PO-03 dan PO-07. Tidak mengubah keputusan produk FINAL.**

---

## D. KEPUTUSAN M1 — DARI AUDIT BRIEF M1 (Tahap 3)

### DEC-M1-01 — Penugasan Mengajar Terikat Tahun Ajaran

| Elemen | Isi |
| --- | --- |
| **ID** | DEC-M1-01 |
| **Tanggal** | 26 Desember 2026 |
| **Sumber** | AUD-M1-H3, Audit Brief M1 oleh Gemini |
| **Status** | **FINAL — Keputusan Pemilik Produk** |
| **Keputusan** | `teaching_assignments` berlaku per tahun ajaran, bukan per semester. |
| **Aturan** | 1. Satu penugasan mengajar terikat pada satu tahun ajaran. 2. Semester bukan bagian dari identitas penugasan. 3. Semester menjadi konteks kerja untuk pengelolaan Prota, Promes, dan dokumen terkait. 4. Perubahan semester tidak mengharuskan guru membuat ulang penugasan yang sama. 5. Penugasan berbeda tetap dapat dibuat jika kelas atau mata pelajaran yang diajar memang berbeda. |
| **Dampak teknis** | `teaching_assignments` wajib memiliki relasi ke `academic_year`, tetapi tidak memerlukan `semester_id` sebagai identitas penugasan. |
| **Alasan** | Menghindari duplikasi penugasan dan menjaga konsistensi konteks kerja sepanjang tahun ajaran. |
| **Referensi** | AUD-M1-H3 |

---

### Catatan Penajaman M1 — AUD-M1 (dari audit Brief M1)

| ID | Severity | Terkait | Ringkasan | Status |
| --- | --- | --- | --- | --- |
| **AUD-M1-C1** | Critical | R-1 | `status: "ok"` / `"error"` — bukan `"success"`; konsisten Core–add-on; contract test kedua kondisi; `owner_user_id` tidak dipercaya dari pemanggil | **Diterima** |
| **AUD-M1-C2** | Critical | K-04 / ATP reorder | Pertahankan `UNIQUE (atp_id, sequence_no)`; reorder atomik: transaksi, `SELECT ... FOR UPDATE`, validasi same-owner, offset rentang sementara, commit, retry terbatas; test reorder 3+ TP, reorder berulang, 2 request paralel, kegagalan di tengah | **Diterima** |
| **AUD-M1-H1** | High | PO-03 / `change_events` | `superseded_at` hanya diisi saat event digantikan event baru untuk status/kondisi sama; event aktif tidak dihapus; guard + log; `event_status` (`open`/`superseded`/`archived`) | **Diterima** |
| **AUD-M1-H2** | High | K-01 / junction | Junction tanpa `owner_user_id` redundan; validasi same-owner eksplisit; uji IDOR melalui junction; penambahan kolom di masa depan hanya jika ada kebutuhan terukur | **Diterima** |
| **AUD-M1-H3** | High | `teaching_assignments` | Penugasan per tahun ajaran (Opsi A) — lihat **DEC-M1-01** | **Diterima — DEC-M1-01** |
| **AUD-M1-M1** | Medium | `teaching_modules` | Hindari 5 kolom JSON besar; struktur terarah + envelope JSON berversi (`schema_version`, validasi ukuran, aturan versi, flag review) | **Diterima** |
| **AUD-M1-M2** | Medium | R-2 / migrasi | `migration_key` immutable; checksum bukan satu-satunya penentu; schema drift ditangani terpisah | **Diterima** |
| **AUD-M1-M3** | Medium | Verifikasi dokumen | Catatan verifikasi membedakan dokumen tersedia, dibaca, belum diverifikasi, keputusan menunggu pemilik | **Diterima** |
| **AUD-M1-L1** | Low | ERD | Mermaid standar tanpa CSS SVG mentah; pecah menjadi beberapa diagram fokus | **Diterima** |
| **AUD-M1-R1** | Medium | `uq_atp_sequence` / reorder | Uji reorder 50+ item dan 2 request paralel di integration test M1 sebelum M3 | **Diterima — test case M1** |
| **AUD-M1-R2** | Medium | Decision Log | Catat `DEC-M1-01` dan penutupan `OD-09` di `DECISION_LOG.md` (Tahap 7) | **Diterima — catat di sini** |
| **AUD-M1-R3** | Low | `content_json` / M6 | Lengkapi JSON schema validator pada ADR M1 sebelum M6 | **Diterima — catatan M6** |

---

## E. PERTANYAAN TERBUKA YANG DITUTUP

| ID | Pertanyaan | Ditutup oleh | Status |
| --- | --- | --- | --- |
| OD-01 | Satu akun beberapa sekolah? | PO-01 | **DITUTUP** |
| OD-11 | Kebijakan uninstall | PO-02 | **DITUTUP** |
| OD-12 | Kebijakan retensi data | PO-03 | **DITUTUP** |
| OD-13 | Kebijakan penghapusan permanen | PO-03 | **DITUTUP** |
| OD-09 | Target minimum PHP/WordPress/MySQL | Keputusan pemilik produk (26 Des 2026) | **DITUTUP** |
| — | Kebijakan lisensi add-on | PO-04 | **DITUTUP** |
| — | Sumber data induk siswa Nilai.in | PO-05 | **DITUTUP** |
| — | Mekanisme transfer nilai Soal.in → Nilai.in | PO-06 | **DITUTUP** |
| — | Kebijakan cache add-on saat Core nonaktif | PO-07 | **DITUTUP** |

### OD-09 — Target minimum PHP/WordPress/MySQL (DIPUTUSKAN)

| Elemen | Isi |
| --- | --- |
| **ID** | OD-09 |
| **Tanggal** | 26 Desember 2026 |
| **Keputusan** | PHP 8.0+, WordPress 6.9+, MySQL 5.7+ / MariaDB 10.3+ |
| **Status** | **FINAL — diputuskan pemilik produk** |
| **Dampak** | Baseline kompatibilitas teknis untuk M1+; seluruh implementasi harus mematuhi versi minimum ini |
| **Acuan** | Brief M1, ADR-M1-09 |

---

## F. PERTANYAAN TERBUKA YANG MASIH BERLAKU

| ID | Pertanyaan | Rekomendasi sementara | Dampak bila ditunda |
| --- | --- | --- | --- |
| OD-02 | Satu ATP utama dan ATP alternatif? | Satu ATP aktif utama per konteks; dukung status/arsip jelas | Aturan pemilihan Promes bisa berubah |
| OD-03 | TP boleh dipakai lintas kelas? | Jangan sharing otomatis; copy/clone dulu | Risiko perubahan TP satu kelas memengaruhi kelas lain |
| OD-04 | Sumber D3 boleh dipakai lintas kelas/ATP? | Relasi eksplisit ke ATP/TP; hindari global sharing otomatis | Skema relasi sumber dapat perlu revisi |
| OD-05 | Prota/Promes draft boleh langsung dicetak? | Boleh preview; cetak diberi label Draft sampai final | Kebijakan output perlu disepakati |
| OD-06 | Tombol Cetak Sampul masuk MVP? | Tunda ke P1 | Tidak memengaruhi arsitektur inti |
| OD-07 | Export/import data pengguna masuk MVP? | Tunda, tapi jangan kunci desain | Risiko portabilitas data |
| OD-08 | Jalur ekstrakurikuler/program khusus? | MVP simpan identitas penugasan; tidak memaksakan CP–ATP | Kebutuhan segmen guru tertentu belum terlayani penuh |
| OD-10 | Kebijakan deactivate Core dan add-on | **FINAL sementara:** deactivate tidak boleh menghapus data | Risiko kehilangan data saat pemeliharaan/update |

**Catatan:** OD-02 s.d. OD-08 dan OD-10 **tidak menghambat M1–M8**. Keputusan dapat diambil kapan saja sebelum modul terkait diimplementasikan.

**Catatan OD-10:** status tercatat **FINAL sementara** — deaktivasi tidak boleh menghapus data — tetapi belum dikunci sebagai keputusan permanen. Brief M0 dan Brief M1 mempertahankan perlindungan data sebagai ketentuan sementara.

---

## G. RINGKASAN PERUBAHAN DARI v1.2 KE v1.3

| Area | Perubahan |
| --- | --- |
| OD-09 | **DITUTUP** — PHP 8.0+, WP 6.9+, MySQL 5.7+/MariaDB 10.3+ |
| DEC-M1-01 | **Baru** — penugasan mengajar terikat tahun ajaran, bukan semester |
| AUD-M1-C1 | **Baru** — status `"ok"`/`"error"`, bukan `"success"` |
| AUD-M1-C2 | **Baru** — reorder TP atomik; `UNIQUE (atp_id, sequence_no)` dipertahankan |
| AUD-M1-H1 | **Baru** — `change_events.event_status`; semantik `superseded_at` |
| AUD-M1-H2 | **Baru** — junction tanpa `owner_user_id` redundan; validasi same-owner + IDOR |
| AUD-M1-M1 | **Baru** — `teaching_modules` struktur terarah + envelope JSON berversi |
| AUD-M1-M2 | **Baru** — `migration_key` immutable; checksum bukan satu-satunya penentu |
| AUD-M1-M3 | **Baru** — catatan verifikasi dokumen eksplisit |
| AUD-M1-L1 | **Baru** — ERD Mermaid standar, dipecah beberapa diagram |
| AUD-M1-R1 | **Baru** — test reorder 50+ item + 2 request paralel (sebelum M3) |
| AUD-M1-R2 | **Baru** — catat DEC-M1-01 & OD-09 di Decision Log (Tahap 7) |
| AUD-M1-R3 | **Baru** — JSON schema validator `content_json` sebelum M6 |

---

## H. PETA KEPUTUSAN KE BAGIAN BLUEPRINT

| Keputusan | Bagian Blueprint yang Terdampak |
| --- | --- |
| PO-01 | 2.1, 2.3, 3.1, 5.3, 13.1, 17.3 |
| PO-02 | 11.6 E, 12.3, 17.3 |
| PO-03 | 11.2, 12.3, 12.4, 17.3 |
| PO-04 | 2.3, 17.2, 17.3 |
| PO-05 | 11.6 B, 11.6 G, 17.3 |
| PO-06 | 11.6 G, 17.3 |
| PO-07 | 11.6 E, 14.4, 17.3 |
| K-01 | 11.2, 12.1, 14.2 |
| K-02 | 8.2.1, 8.3.3, 16.2 |
| K-03 | 6.1, 6.1.1, 11.2 |
| K-04 | 9.4, 10.2, 11.2, 14.2 |
| R-1 | 11.6 D, 14.4 |
| R-2 | 11.5, 14.2 |
| R-3 | 12.4, 17.3 |
| G-1 | 12.3, 14.2 |
| G-2 | 11.6 E, 14.4 |
| C-1 | 9.4, 10.2, 12.3 |
| C-2 | 9.4, 12.3 |
| DEC-M1-01 | 5.5, 11.2 (teaching_assignments) |
| OD-09 | 11.8, ADR M1 |

---

## I. STATUS KEPUTUSAN M1

| Kelompok | Jumlah | Status |
| --- | --- | --- |
| PO FINAL | 7 | ✅ Tidak berubah |
| K TEKNIS MENGIKAT | 4 | ✅ Tidak berubah |
| R TEKNIS MENGIKAT | 3 | ✅ Tidak berubah |
| G/C PENAJAMAN | 4 | ✅ Tidak berubah |
| DEC-M1-01 | 1 | ✅ FINAL — keputusan pemilik |
| AUD-M1 (9 temuan) | 9 | ✅ Diterima Tahap 3 |
| AUD-M1-R1/R2/R3 | 3 | ✅ Diterima — catatan tindak lanjut |
| OD-09 | 1 | ✅ DITUTUP — diputuskan |
| OD-02 s.d. OD-08, OD-10 | 8 | ⏳ TERBUKA |

**Baseline M1:** ✅ LAYAK disetujui sebagai baseline implementasi M1 — dengan catatan AUD-M1-R1 (test case M1) dan AUD-M1-R2 (dicatat di sini).

---

**AKHIR DECISION LOG v1.3**