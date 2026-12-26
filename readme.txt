=== Perangkat.in ===
Contributors: dsignweb
Tags: pendidikan, kurikulum, guru, perangkat pembelajaran
Requires at least: 6.9
Tested up to: 6.9
Requires PHP: 8.0
Stable tag: 0.1.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Fondasi teknis perangkat pembelajaran guru: konteks akademik, CP/TP/ATP, Promes, Modul Ajar, dan dokumen snapshot append-only.

== Description ==

Perangkat.in adalah plugin WordPress untuk membantu guru menyusun perangkat pembelajaran:
konteks akademik (tahun ajaran, semester), CP/TP/ATP, Promes, Modul Ajar, dan dokumen
snapshot append-only. Semua fitur gratis (PO-04); monetisasi dari jasa instalasi dan pelatihan.

Kebutuhan minimum (OD-09):
* PHP 8.0+
* WordPress 6.9+
* MySQL 5.7+ / MariaDB 10.3+

== Installation ==

1. Unggah folder `perangkat-in` ke `wp-content/plugins/`.
2. Aktifkan plugin melalui menu Plugins.
3. Aktivasi menjalankan migration framework (R-2). Jika gagal, plugin masuk safe mode
   (fitur operasional nonaktif + admin notice), bukan fatal error.

== Frequently Asked Questions ==

= Apakah uninstall menghapus data? =

Tidak, secara default. Sesuai PO-02, penghapusan data hanya terjadi jika admin mencentang
opsi "Hapus semua data Perangkat.in saat plugin dihapus" (default tidak dicentang).
Opsi ini per-situs.

= Bagaimana cara menjalankan migration manual? =

Gunakan WP-CLI: `wp perangkat-in migrate` atau `wp perangkat-in migrate:status`.

== Changelog ==

= 0.1.0 =
* Rilis awal M1: plugin skeleton + migration framework (R-2).