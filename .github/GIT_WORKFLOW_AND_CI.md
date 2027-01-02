# Panduan Alur Kerja Git (3 Fase) & CI

Dokumen ini menjelaskan standar pengelolaan branch, isi repository di branch `main`, serta otomatisasi **Continuous Integration (CI)** menggunakan GitHub Actions agar proyek tetap rapi, aman, dan mudah dipahami oleh kontributor baru.

---

## 1. Strategi 3 Branch Utama

Proyek ini menggunakan **3 branch utama** dengan `main` sebagai **Default Branch** di GitHub.

| Branch | Status / Fase | Fungsi Utama | Aturan Akses |
| :--- | :--- | :--- | :--- |
| **`main`** | **Production** | Kode yang sudah stabil, teruji, dan siap dipakai pengguna. Menjadi tampilan utama saat orang pertama kali membuka repository. | Tidak boleh `git push` langsung. Wajib lewat Pull Request (PR) dari `testing` dan lulus CI. |
| **`testing`** | **Testing / Staging** | Tempat menguji fitur yang sudah digabungkan sebelum masuk ke produksi (QA / uji integrasi / staging deploy). | Wajib lewat PR dari `develop` dan lulus CI. |
| **`develop`** | **Development** | Tempat menggabungkan semua pekerjaan pengembangan sehari-hari dari branch fitur (`feature/...` atau `fix/...`). | Wajib lewat PR dan disarankan lulus cek CI dasar. |

### Alur Kerja (Flow)

```text
feature/nama-fitur  ──PR──►  develop  ──PR──►  testing  ──PR──►  main
fix/nama-bug        ──PR──►  develop  ──PR──►  testing  ──PR──►  main
```

1. Buat branch baru dari **`develop`** (contoh: `feature/login-otp` atau `fix/validasi-email`).
2. Setelah selesai dan lolos cek lokal, buat **Pull Request** ke **`develop`**.
3. Jika kumpulan fitur di `develop` sudah siap diuji secara menyeluruh, buat PR dari **`develop` → `testing`**.
4. Jika di `testing` sudah dipastikan aman tanpa bug kritis, buat PR dari **`testing` → `main`** untuk rilis produksi.

---

## 2. Apa Saja yang Ada di Branch `main`?

Agar siapa pun yang baru membuka repository langsung paham dan mendapatkan versi yang bersih, branch `main` **hanya** boleh berisi:

* **Kode produksi yang sudah stabil** dan berhasil di-*build* tanpa error.
* **Dokumentasi utama yang sudah mutakhir:**
  * `README.md` (ringkasan proyek, cara instalasi, cara menjalankan, dan ringkasan alur branch).
  * `GIT_WORKFLOW_AND_CI.md` (dokumen ini).
* **Konfigurasi CI/CD:**
  * `.github/workflows/ci.yml` (workflow GitHub Actions).
* **File environment contoh** seperti `.env.example` (tanpa rahasia/API key asli).

> **Dilarang ada di `main`:** dokumen Markdown selain `README.md` dan dokumen alur kerja ini, file instruksi lokal Claude/Cursor/agent, kode setengah jadi/eksperimen, file sementara, `node_modules/`, hasil *build* lokal yang tidak perlu, maupun kredensial asli (`.env`, API key, App Password).

---

## 3. Otomatisasi CI (GitHub Actions)

CI berfungsi sebagai **penjaga gerbang otomatis** setiap kali ada Pull Request ke `develop`, `testing`, atau `main`. Karena proyek ini menggunakan Laravel, PHP, PHPUnit, Pint, dan Vite, perintah CI mengikuti stack tersebut (bukan contoh Node-only generik).

Workflow `.github/workflows/ci.yml` menjalankan tes Laravel dan pemeriksaan format pada semua PR. Build Vite dijalankan untuk PR menuju `testing` atau `main`.

Status checks untuk aturan branch protection:

* `Laravel tests and formatting`
* `Frontend production build` (wajib pada `testing` dan `main`)

---

## 4. Langkah Penerapan di GitHub

### A. Membuat Branch Awal dari `main`
Jalankan perintah ini sekali di terminal proyek Anda:

```bash
git checkout main
git pull origin main

# Buat dan push branch develop
git checkout -b develop
git push -u origin develop

# Buat dan push branch testing
git checkout -b testing
git push -u origin testing
```

### B. Mengaktifkan Branch Protection di GitHub
1. Buka repository di GitHub → **Settings** → **Branches**.
2. Pada bagian **Branch protection rules**, klik **Add branch protection rule**.
3. Masukkan pola nama branch **`main`** (lalu ulangi untuk **`testing`** dan, bila tersedia, `develop`).
4. Centang:
   * **Require a pull request before merging**
   * **Require status checks to pass before merging** → pilih `Laravel tests and formatting`; untuk `testing` dan `main`, pilih juga `Frontend production build`.
5. Pastikan **Default branch** di **Settings → General** tetap diatur ke **`main`**.

---

## 5. Checklist Sebelum Merge ke `main`

- [ ] Kode sudah mengikuti prinsip *clean code* (penamaan jelas, sederhana, konsisten, dan efisien).
- [ ] Alur logika penting sudah dibungkus dalam fungsi dengan nama yang deskriptif serta memiliki komentar singkat yang jelas.
- [ ] Tidak ada file rahasia (`.env`, token, API key) yang ikut ter-commit.
- [ ] Semua fitur sudah diuji di branch `testing`.
- [ ] Semua status check CI di GitHub Actions berwarna hijau (lulus).