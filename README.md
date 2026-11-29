# Portofolio Pengujian dan Implementasi: NoTech v1.0 (FORTECH COMPUTER)

Repositori ini merupakan artefak resmi Tugas Proyek PjBL Mata Kuliah **Testing dan Implementasi Sistem** (Semester V, 3 SKS — Program Studi S1 Sistem Informasi, Fakultas Sains dan Teknologi, UIN Sulthan Thaha Saifuddin Jambi, Dosen Pengampu: **Fatima Felawati, M.Kom.**).

## 1. Deskripsi Singkat Aplikasi
* **Nama Aplikasi:** NoTech v1.0 (Sistem Informasi Manajemen Servis dan Pelacakan Nota QR)
* **Objek Studi Kasus (Klien):** FORTECH COMPUTER (UMKM Layanan Jasa Perbaikan Laptop, Komputer, dan Printer)
* **Arsitektur & Teknologi:** PHP Native (PDO MySQL), MariaDB/MySQL (`db_notech`), HTML5/CSS3, dan pustaka generator QR (`phpqrcode` dengan ekstensi PHP `gd`).
* **Alur Utama yang Diuji:**
  1. Autentikasi Admin & Teknisi (`login.php` — verifikasi *hash* bcrypt).
  2. Pencatatan Tiket Servis Baru & Otomasi Status Awal (`admin/index.php` — pembuatan `id_nota` dan `qr_token` 64-karakter heksadesimal).
  3. Pembaruan Status Pengerjaan, Estimasi Biaya, dan Pembayaran (`admin/edit_service.php` & `update_status.php`).
  4. Pencetakan Tanda Terima Nota Ber-QR & Laporan Rekapitulasi Bulanan A4 (`cetak_nota.php` & `laporan.php`).
  5. Pelacakan Status Mandiri & Konfirmasi Persetujuan Biaya oleh Pelanggan via Pemindaian QR (`tracking.php`).

## 2. Anggota Kelompok & Pembagian Peran
| No | Nama Mahasiswa | NIM | Peran Utama | Tanggung Jawab Artefak |
| :--- | :--- | :--- | :--- | :--- |
| 1 | **Mohammad Rezky Al-Fath** | `701240137` | **QA Lead & Test Planner** | Penyusunan *Test Plan* (`E-01`), *Unit Testing* (`TC-001`, `TC-007`), eksekusi ulang integrasi/sistem (`TC-004`, `TC-005`, `TC-006`, `TC-008`, `TC-015`), perbaikan kode *defect* `D-04`, simulasi *Backup/Restore* (`E-09`), dan refleksi individu. |
| 2 | **Richo** | *(Isi NIM)* | **Project Manager & Implementation Lead** | Koordinasi mitra FORTECH COMPUTER, uji cetak fisik printer EPSON L1110 (`TC-020`, `E-13`), pelaksanaan UAT lapangan (`E-14`), pelatihan pengguna (`E-08`), dan pengesahan klien (`E-11`). |
| 3 | **Edo Rizky Febryanda** | *(Isi NIM)* | **Integration & System Tester** | Perancangan skenario uji fungsional & integrasi (`TC-002` s.d. `TC-015`) serta pengujian validasi alur pelacakan QR pelanggan (`TC-016` s.d. `TC-019`). |
| 4 | *(Nama Anggota 4 / Quality Analyst)* | *(Isi NIM)* | **Quality Analyst & Documentation Lead** | Pemetaan model kualitas ISO/IEC 25010 (`E-02`), perhitungan dashboard KPI, diagram Pareto & 5 Whys (`E-04`), pembersihan data konversi (`E-06`), serta integrasi laporan akhir. |

## 3. Struktur Direktori Portofolio
* `01-test-plan/` — Dokumen *Test Plan* (`E-01`) & *Quality Checklist* ISO/IEC 25010 (`E-02`)
* `02-test-case/` — Matriks 22 *Test Case* (Unit, Integration, System, Acceptance) & skrip uji CLI
* `03-evidence/` — Indeks bukti (`EVIDENCE-INDEX.md`) serta tangkapan layar & foto eksekusi terindeks
* `04-defect-log/` — Log *Defect* (`D-01` s.d. `D-04`), bukti perbaikan kode, dan rantai keterlacakan
* `05-laporan/` — Laporan Akhir Terintegrasi (PDF), *Implementation Readiness Report*, & Slide Demo
* `06-metrik/` — Dashboard KPI, analisis Pareto & 5 Whys, serta perbandingan metrik v1 vs v2
* `07-refleksi/` — Refleksi individu siklus Gibbs dan lembar *peer assessment* tim

## 4. Cara Menelusuri Bukti (*Traceability Guide*)
1. **Berdasarkan ID Skenario Uji (`TC-001` s.d. `TC-022`):** Buka berkas `03-evidence/EVIDENCE-INDEX.md` untuk melihat pemetaan dari kode *Test Case* menuju subfolder bukti tangkapan layar.
2. **Berdasarkan ID Defect (`D-01` s.d. `D-04`):** Buka direktori `04-defect-log/` untuk menelusuri deskripsi temuan awal, potongan kode perbaikan pada `config/service_model.php`, hingga bukti *regression test* (`TC-006`).
3. **Berdasarkan Bukti Keandalan & Operasional (`E-01` s.d. `E-14`):** Bukti simulasi *backup* SQL dan waktu pemulihan (*Recovery Time Objective* = **13,84 detik**) tersimpan di `03-evidence/E-09/`, sedangkan dokumentasi operasional toko berada di subfolder masing-masing di dalam `03-evidence/`.

## 5. Pernyataan Etika, Integritas Data, dan Penggunaan Alat Bantu AI
Seluruh hasil pengujian, waktu pemulihan basis data, dan dokumentasi lapangan dilaporkan secara objektif sesuai kondisi aktual tanpa rekayasa. Alat bantu AI generatif (*Gemini* dan *Claude*) digunakan secara terbatas untuk membantu penyusunan kerangka dokumentasi, skrip uji CLI, dan peninjauan sintaks kode, sedangkan seluruh eksekusi pengujian dan pengambilan bukti lokal dilakukan secara mandiri oleh tim.
