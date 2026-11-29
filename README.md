# Portofolio Pengujian dan Implementasi: NoTech v1.0 (FORTECH COMPUTER)

Repositori ini merupakan artefak resmi Tugas Proyek PjBL Mata Kuliah **Testing dan Implementasi Sistem** (Semester V, 3 SKS — Program Studi S1 Sistem Informasi, Fakultas Sains dan Teknologi, UIN Sulthan Thaha Saifuddin Jambi, Dosen Pengampu: **Fatima Felawati, S.Kom., M.Kom.**).

---

## 1. Deskripsi Singkat Aplikasi & Penyesuaian Ruang Lingkup
* **Kelompok:** Kelompok 3
* **Nama Aplikasi:** NoTech v1.0 (Sistem Informasi Manajemen Servis dan Pelacakan Nota QR)
* **Objek Studi Kasus (Klien):** FORTECH COMPUTER (UMKM Layanan Jasa Perbaikan Laptop, Komputer, dan Printer)
* **Catatan Penyesuaian Ruang Lingkup & Tim:** Pada awal semester (*Project Charter* v1.0 tanggal 17 September 2026), kelompok beranggotakan 7 orang dan merancang pengujian prototipe bot Telegram (*Hartabot*). Pada fase proyek akhir (Pertemuan 9–15), ruang lingkup objek pengujian dialihkan ke aplikasi web operasional **NoTech v1.0** agar pengujian *white-box* dan *black-box* bertingkat, pencetakan fisik nota servis, serta *User Acceptance Testing* (UAT) dapat dievaluasi langsung bersama pengguna lapangan. Selain itu, terjadi penambahan 1 anggota tim (Muhammad Alba Dawi Ilham) sehingga total menjadi 8 anggota yang seluruhnya dipetakan ke dalam 4 klaster peran PjBL.
* **Arsitektur & Teknologi:** PHP Native (PDO MySQL), MariaDB/MySQL (`db_notech`), HTML5/CSS3, dan pustaka generator QR (`phpqrcode` dengan ekstensi PHP `gd`).
* **Alur Utama yang Diuji:**
  1. Autentikasi Admin & Teknisi (`login.php` — verifikasi *hash* bcrypt).
  2. Pencatatan Tiket Servis Baru & Otomasi Status Awal (`admin/index.php` — pembuatan `id_nota` dan `qr_token` 64-karakter heksadesimal).
  3. Pembaruan Status Pengerjaan, Estimasi Biaya, dan Status Pembayaran (`admin/edit_service.php` & `update_status.php`).
  4. Pencetakan Tanda Terima Nota Ber-QR & Laporan Rekapitulasi Bulanan A4 (`cetak_nota.php` & `laporan.php`).
  5. Pelacakan Status Mandiri & Konfirmasi Persetujuan Biaya oleh Pelanggan via Pemindaian QR (`tracking.php`).

---

## 2. Susunan Anggota Kelompok 3 & Pemetaan Peran PjBL
Seluruh 8 anggota Kelompok 3 dipetakan ke dalam 4 klaster peran evaluasi kualitas dan implementasi:

| No | Nama Mahasiswa | NIM | Klaster Peran PjBL | Tanggung Jawab Artefak & Eksekusi |
| :--- | :--- | :--- | :--- | :--- |
| 1 | **Richo Afdytia** | `701240138` | **Project & Implementation Lead** | Koordinasi tim & mitra FORTECH COMPUTER, uji cetak fisik printer EPSON L1110 (`TC-020`, `E-13`), pelaksanaan UAT lapangan (`E-14`), pelatihan pengguna (`E-08`), dan pengesahan klien (`E-11`). |
| 2 | **Mohammad Rezky Al-Fath** | `701240137` | **QA Lead & Fix Owner** | Penyusunan *Test Plan* (`E-01`), eksekusi *Unit Testing* (`TC-001`, `TC-007`), uji ulang integrasi/sistem (`TC-004`, `TC-005`, `TC-006`, `TC-008`, `TC-015`), perbaikan kode *defect* `D-04`, simulasi *Backup/Restore* (`E-09`), dan pengelolaan repositori. |
| 3 | **Jamaludin** | `701240148` | **Test Planner & QA** | Perancangan skenario pengujian (*Test Case* suite), verifikasi kesiapan cetak laporan & nota (`E-13`), serta validasi skenario keandalan data (`E-09`). |
| 4 | **Edo Rizky Febryanda** | `701240134` | **Integration & System Tester** | Eksekusi pengujian fungsional & integrasi (`TC-002` s.d. `TC-015`), pengujian pelacakan QR pelanggan (`TC-016` s.d. `TC-019`), serta pencatatan awal *defect log*. |
| 5 | **Suci Rama Dhani** | `701240196` | **Documentation & Quality Lead** | Kompilasi Laporan Akhir Terintegrasi (`05-laporan/`), verifikasi *acceptance criteria* (`TC-022`), serta pengarsipan dokumentasi UAT & refleksi tim (`07-refleksi/`). |
| 6 | **Suci Jusna Dahlia** | `701240127` | **Documentation & Quality Analyst** | Pemetaan standar kualitas ISO/IEC 25010 (`E-02`), penyusunan matriks keterlacakan (*traceability*), serta penyuntingan konsistensi dokumen akhir. |
| 7 | **M. Adry Ardiansyah** | `701240151` | **Stakeholder Reviewer & Data QA** | Peninjauan kelayakan operasional dari sudut pandang pengguna, verifikasi konversi data tiket servis (`E-06`), serta evaluasi alur bisnis toko. |
| 8 | **Muhammad Alba Dawi Ilham** | `701240247` | **Quality Analyst & Metrics Support** | Pengolahan perhitungan indikator KPI, penyusunan analisis Pareto & 5 Whys (`06-metrik/`), serta penyiapan skrip demo dan bukti cadangan presentasi (`05-laporan/`). |

---

## 3. Struktur Direktori Portofolio
Seluruh artefak disusun mengikuti struktur standar evaluasi kualitas dan kesiapan *go-live*:

```text
portofolio-notech/
├── 01-test-plan/       # Dokumen Test Plan (E-01) & Quality Checklist ISO/IEC 25010 (E-02)
├── 02-test-case/       # Matriks 22 Test Case (Unit, Integration, System, Acceptance) & skrip uji CLI
├── 03-evidence/        # Indeks bukti (EVIDENCE-INDEX.md) serta tangkapan layar & foto eksekusi terindeks
├── 04-defect-log/      # Log Defect (D-01 s.d. D-04), bukti perbaikan kode, dan rantai keterlacakan
├── 05-laporan/         # Laporan Akhir Terintegrasi (PDF), Implementation Readiness Report, & Slide Demo
├── 06-metrik/          # Dashboard KPI, analisis Pareto & 5 Whys, serta perbandingan metrik v1 vs v2
├── 07-refleksi/        # Refleksi individu siklus Gibbs dan lembar peer assessment tim
└── README.md           # Panduan navigasi repositori dan keterlacakan bukti
