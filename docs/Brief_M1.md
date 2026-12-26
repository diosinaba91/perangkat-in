# REVISI BRIEF M1 — ARSITEKTUR & FONDASI TEKNIS PERANGKAT.IN (v1.1)

**Periode:** 4–24 Januari 2027

**Alokasi:** 45 jam efektif

**Status:** REVISI TAHAP 3/4 (Menunggu persetujuan baseline M1 oleh Pemilik Produk)

**Acuan:** `Blueprint_Perangkat.in_v1.2.md`, `DECISION_LOG.md` v1.2, `Panduan_Kolaborasi_3_AI_v1.2.md`, `Jadwal_Kerja_Perangkat_in_Simple_v3.xlsx`, serta keputusan Tahap 3 ChatGPT & **DEC-M1-01**

---

## 1. Ringkasan Revisi (AUD-M1-C1 s.d. AUD-M1-L1 & DEC-M1-01)

* **AUD-M1-C1 (R-1):** Seluruh contoh respons, aturan, dan fixture memakai `status: "ok"` atau `status: "error"` (bukan `"success"`).
* **AUD-M1-C2 (Reorder TP):** Mempertahankan `UNIQUE KEY uq_atp_sequence (atp_id, sequence_no)` dengan protokol reorder atomik (transaksi, lock, rentang sementara/offset, commit, retry terbatas, dan test case).
* **AUD-M1-H1 (`change_events`):** Menetapkan aturan pengisian `superseded_at` untuk event yang digantikan/ditutup; event aktif/terbuka tidak boleh dihapus; guard & log ringkas wajib.
* **AUD-M1-H2 (Junction Ownership):** Mempertahankan junction tanpa kolom `owner_user_id` redundan; validasi same-owner eksplisit di service/repository + uji IDOR lintas-akun wajib.
* **AUD-M1-H3 / DEC-M1-01:** Menghapus `semester_id` dari identitas `teaching_assignments`; penugasan terikat pada `academic_year` (1 tahun ajaran), sedangkan semester menjadi konteks kerja D1/dokumen.
* **AUD-M1-M1 (`teaching_modules`):** Mengganti 5 kolom `LONGTEXT` JSON mentah dengan struktur terarah + envelope JSON berversi (`schema_version`, validasi ukuran, aturan versi/flag review).
* **AUD-M1-M2 (Migrasi):** `migration_key` bersifat immutable; `checksum` bukan satu-satunya penentu kegagalan; schema drift ditangani terpisah oleh safe mode.
* **AUD-M1-M3 (Verifikasi):** Membedakan eksplisit dokumen yang tersedia, dibaca, belum diverifikasi langsung, dan keputusan yang menunggu pemilik.
* **AUD-M1-L1 (ERD):** Mengganti blok CSS SVG mentah dengan Mermaid standar yang dipecah menjadi 3 diagram fokus.



---

## 2. Catatan Verifikasi Dokumen & Status Keputusan

| Dokumen / Keputusan | Status pada Sesi Ini | Catatan |
| --- | --- | --- |
| `Blueprint_Perangkat.in_v1.2.md` | Tersedia & dibaca | Sumber kebenaran induk produk/teknis

 |
| `DECISION_LOG.md` v1.2 | Tersedia & dibaca | PO-01–PO-07, K-01–K-04, R-1–R-3, G-1–G-2, C-1–C-2

 |
| `Panduan_Kolaborasi_3_AI_v1.2.md` | Tersedia & dibaca | Alur 7 tahap & peran ad hoc Wasit AI

 |
| `Jadwal_Kerja_Perangkat_in_Simple_v3.xlsx` | Tersedia & diperiksa | 72 hari kerja / 360 jam (M0 30 jam, M1–M11 330 jam; ≈ 23,29 minggu kalender) |
| Ringkasan Keputusan Tahap 3 & **DEC-M1-01** | Diterima dari prompt user | Menunggu pencatatan resmi di `DECISION_LOG.md`

 |
| **OD-09** | DIPUTUSKAN PEMILIK | PHP 8.0+, WordPress 6.9+, MySQL 5.7+ / MariaDB 10.3+

 |
| **OD-02 s.d. OD-08** | TERBUKA | Tidak boleh dikunci oleh schema v1

 |
| **OD-10** | TERBUKA (FINAL sementara) | Deaktivasi tidak menghapus data; belum permanen

 |

---

## 3. ERD Konseptual (Mermaid Standar — Terpisah)

### 3.1 Workspace, Konteks Akademik & Penugasan (DEC-M1-01)

```mermaid
erDiagram
    WP_USERS ||--|| PROFILES : owns
    WP_USERS ||--|| SCHOOL_CONTEXTS : owns
    WP_USERS ||--o{ ACADEMIC_YEARS : owns
    ACADEMIC_YEARS ||--o{ SEMESTERS : contains
    WP_USERS ||--o{ TEACHING_ASSIGNMENTS : owns
    ACADEMIC_YEARS ||--o{ TEACHING_ASSIGNMENTS : scopes
    ACADEMIC_YEARS ||--o{ CALENDAR_ENTRIES : schedules

```

### 3.2 Perencanaan Dasar & Program Pembelajaran (K-01, K-03, AUD-M1-C2)

```mermaid
erDiagram
    WP_USERS ||--o{ CP_GROUPS : owns
    CP_GROUPS ||--o{ CURRICULUM_CP : versions
    CP_GROUPS o|--o| CURRICULUM_CP : active_version_id
    TEACHING_ASSIGNMENTS ||--o{ LEARNING_TP : scopes
    CURRICULUM_CP ||--o{ LEARNING_TP : derives
    TEACHING_ASSIGNMENTS ||--o{ LEARNING_ATP : scopes
    LEARNING_ATP ||--o{ LEARNING_ATP_ITEMS : contains
    LEARNING_TP ||--o{ LEARNING_ATP_ITEMS : referenced_by
    TEACHING_ASSIGNMENTS ||--o{ PROMES : scopes
    SEMESTERS ||--o{ PROMES : context
    PROMES ||--o{ PROMES_ALLOCATIONS : allocates
    LEARNING_TP ||--o{ PROMES_ALLOCATIONS : referenced_by
    TEACHING_ASSIGNMENTS ||--o{ TEACHING_MODULES : scopes
    TEACHING_MODULES ||--o{ MODULE_TP_ITEMS : maps
    LEARNING_TP ||--o{ MODULE_TP_ITEMS : referenced_by

```

### 3.3 Dokumen, Snapshot Append-Only & Audit Retensi (K-04, PO-03, AUD-M1-H1)

```mermaid
erDiagram
    WP_USERS ||--o{ DOCUMENTS : owns
    DOCUMENTS ||--o{ DOCUMENT_SNAPSHOTS : versions
    DOCUMENTS o|--o| DOCUMENT_SNAPSHOTS : active_snapshot_id
    WP_USERS ||--o{ CHANGE_EVENTS : owns

```

(Catatan: Entitas D3 `learning_sources`, `learning_source_tp`, dan `module_source_items` tidak masuk schema operasional M1; tetap P1 dan dicatat di ADR-M1-08.)

---

## 4. Data Dictionary & DDL Revisi (Schema v1)

Perubahan kunci pada kamus data dan DDL:

* **`teaching_assignments` (DEC-M1-01):** Kolom `semester_id` **dihapus** dari identitas penugasan; indeks `idx_assignment_owner_semester` dihapus; dipertahankan `academic_year_id`.


* **`learning_atp_items` (AUD-M1-C2):** `UNIQUE KEY uq_atp_sequence (atp_id, sequence_no)` **dipertahankan**; reorder wajib melalui transaksi + lock `FOR UPDATE` pada baris ATP/item + offset rentang sementara (mis. `sequence_no + 1000000`) + commit + retry terbatas.


* **`teaching_modules` (AUD-M1-M1):** Mengganti 5 kolom `LONGTEXT` mentah dengan struktur terarah (`summary_notes`, `content_json`, `content_schema_version`, `content_checksum`, `source_ref_version`) dengan batas ukuran aplikasi (usulan uji: 512 KB–1 MB) dan flag review saat sumber berubah.


* **`change_events` (AUD-M1-H1):** Menambahkan kolom `event_status` (`open` | `superseded` | `archived`) dan aturan pengisian `superseded_at` hanya ketika event digantikan oleh event baru pada `(entity_type, entity_id, event_type)` yang sama; event berstatus `open` tidak pernah dihapus oleh purge.



```sql
CREATE TABLE wp_perangkat_teaching_assignments (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    owner_user_id BIGINT UNSIGNED NOT NULL,
    academic_year_id BIGINT UNSIGNED NOT NULL,
    education_level VARCHAR(20) NOT NULL,
    class_name VARCHAR(80) NOT NULL,
    phase VARCHAR(30) NULL,
    subject_name VARCHAR(190) NOT NULL,
    assignment_category VARCHAR(50) NOT NULL DEFAULT 'regular',
    weekly_jp SMALLINT UNSIGNED NOT NULL DEFAULT 0,
    status VARCHAR(20) NOT NULL DEFAULT 'active',
    created_at DATETIME NOT NULL,
    updated_at DATETIME NULL,
    PRIMARY KEY (id),
    KEY idx_assignment_owner_year (owner_user_id, academic_year_id),
    KEY idx_assignment_owner_status (owner_user_id, status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE wp_perangkat_learning_atp_items (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    atp_id BIGINT UNSIGNED NOT NULL,
    tp_id BIGINT UNSIGNED NOT NULL,
    sequence_no INT UNSIGNED NOT NULL,
    created_at DATETIME NOT NULL,
    PRIMARY KEY (id),
    UNIQUE KEY uq_atp_tp (atp_id, tp_id),
    UNIQUE KEY uq_atp_sequence (atp_id, sequence_no),
    KEY idx_atp_item_tp (tp_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE wp_perangkat_teaching_modules (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    owner_user_id BIGINT UNSIGNED NOT NULL,
    teaching_assignment_id BIGINT UNSIGNED NOT NULL,
    title VARCHAR(190) NOT NULL,
    content_schema_version VARCHAR(20) NOT NULL DEFAULT '1.0.0',
    content_json LONGTEXT NULL,
    content_checksum CHAR(64) NULL,
    source_ref_version VARCHAR(40) NULL,
    duration_jp SMALLINT UNSIGNED NOT NULL DEFAULT 0,
    status VARCHAR(20) NOT NULL DEFAULT 'draft',
    created_at DATETIME NOT NULL,
    updated_at DATETIME NULL,
    PRIMARY KEY (id),
    KEY idx_module_owner_assignment (owner_user_id, teaching_assignment_id),
    KEY idx_module_owner_status (owner_user_id, status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE wp_perangkat_change_events (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    owner_user_id BIGINT UNSIGNED NOT NULL,
    entity_type VARCHAR(50) NOT NULL,
    entity_id BIGINT UNSIGNED NOT NULL,
    event_type VARCHAR(50) NOT NULL,
    event_status VARCHAR(20) NOT NULL DEFAULT 'open',
    event_payload LONGTEXT NULL,
    superseded_at DATETIME NULL,
    created_at DATETIME NOT NULL,
    PRIMARY KEY (id),
    KEY idx_event_owner_entity (owner_user_id, entity_type, entity_id),
    KEY idx_event_purge (event_status, superseded_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

```

---

## 5. Penajaman Kontrak R-1, Migrasi R-2 & Junction K-01

* **R-1 (`getTeachingContext`):** Respons standar wajib memakai `status: "ok"` atau `status: "error"`. Payload `data` tidak lagi menyertakan `semester` sebagai identitas penugasan; semester diteruskan sebagai parameter konteks opsional saat membaca alokasi/dokumen.
* **R-2 (Migrasi):** `migration_key` immutable per rilis. Perubahan `checksum` pada migrasi `completed` dicatat sebagai peringatan/audit, bukan otomatis memblokir seluruh situs; deteksi drift struktur tabel/kolom/indeks dilakukan terpisah dan memicu **safe mode** bila tidak konsisten.


* **K-01 (Junction):** `learning_atp_items`, `promes_allocations`, dan `module_tp_items` tetap tanpa `owner_user_id` redundan; setiap repository/service wajib memvalidasi same-owner seluruh ID induk sebelum transaksi dan lulus uji IDOR lintas-akun.



---

# AUDIT ULANG M1 (PASCA-REVISI)

**Status Audit Ulang:** **LAYAK MASUK PERSETUJUAN BASELINE M1 (DENGAN 2 CATATAN NON-BLOKER)**

Tidak ada temuan **Critical** atau **High** tersisa.

### Medium

#### AUD-M1-R1 — Validasi Offset Sementara pada `uq_atp_sequence` di MySQL 5.7 / MariaDB 10.3

* **Bukti:** Protokol reorder memakai offset sementara (`sequence_no + 1000000`) pada `UNIQUE KEY uq_atp_sequence (atp_id, sequence_no)`.
* **Dampak:** Jika ATP memiliki jumlah item ekstrem atau pembaruan tidak berurutan pada rentang offset, dapat memicu error rentang `INT UNSIGNED` atau lock wait timeout.
* **Rekomendasi:** Uji skenario reorder 50+ item dan 2 request paralel di integration test M1 sebelum M3 dimulai.

#### AUD-M1-R2 — Sinkronisasi `DECISION_LOG.md` untuk `DEC-M1-01` & `OD-09`

* **Bukti:** `DEC-M1-01` (penugasan per tahun ajaran) dan keputusan pemilik `OD-09` sudah diterapkan pada revisi brief, namun belum terlihat pada file `DECISION_LOG.md` v1.2 yang terlampir.


* **Dampak:** Risiko drift antar-dokumen saat handoff ke DeepSeek pada M1/M2.
* **Rekomendasi:** Tambahkan entri `DEC-M1-01` dan penutupan `OD-09` ke `DECISION_LOG.md` pada Tahap 7 (Integrasi & Arsip).



### Low

#### AUD-M1-R3 — Skema Validasi `content_json` pada `teaching_modules`

* **Bukti:** Kolom `content_json` + `content_schema_version` sudah menggantikan 5 kolom `LONGTEXT` terpisah, tetapi skema JSON 6 bagian Modul Ajar belum dijabarkan field-per-field.


* **Dampak:** Potensi inkonsistensi payload saat M6 (Modul Ajar).
* **Rekomendasi:** Lengkapi JSON schema validator pada ADR M1 sebelum implementasi M6.

---

### Ringkasan Kepatuhan Akhir

* **PO-01 s.d. PO-07:** Patuh.


* **K-01 s.d. K-04:** Patuh (termasuk pointer `active_version_id` dan `active_snapshot_id` tervalidasi same-owner & atomik).


* **R-1 s.d. R-3:** Patuh (`status: "ok"`/`"error"`, `migration_key` immutable, safe mode terpisah dari checksum-only, retensi `change_events` & `document_snapshots` terjaga).


* **Keputusan Gate:** Siap disetujui Pemilik Produk sebagai baseline M1 (setelah **AUD-M1-R2** dicatat di `DECISION_LOG.md`).