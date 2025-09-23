# Enhancing Interactivity with DOM & JS (Mission 4)

Proyek ini adalah implementasi sistem informasi akademik sederhana yang dibangun menggunakan framework CodeIgniter 4. Sistem ini memungkinkan admin untuk mengelola data mahasiswa dan mata kuliah, serta memungkinkan mahasiswa untuk mendaftar (enroll) mata kuliah yang tersedia.

---

### ✨ Fitur Utama

-   **Otentikasi Pengguna**: Sistem login terpisah untuk **Admin** dan **Mahasiswa**.
-   **Dashboard Dinamis**:
    -   **Admin**: Menampilkan ringkasan jumlah total mahasiswa dan mata kuliah.
    -   **Mahasiswa**: Menampilkan daftar mata kuliah yang telah diambil.
-   **Manajemen Mahasiswa (Admin)**:
    -   CRUD (Create, Read, Update, Delete) untuk data mahasiswa.
    -   Validasi input form (required, min length, unique username).
    -   Dialog konfirmasi sebelum menghapus data.
    -   Semua aksi dilakukan secara *asynchronous* (tanpa refresh halaman).
-   **Manajemen Mata Kuliah (Admin)**:
    -   CRUD (Create, Read, Update, Delete) untuk data mata kuliah.
    -   Antarmuka yang interaktif dan *real-time*.
-   **Pendaftaran Mata Kuliah (Mahasiswa)**:
    -   Mahasiswa dapat memilih satu atau lebih mata kuliah dari daftar.
    -   Total SKS yang dipilih akan dihitung secara dinamis.
    -   Proses pendaftaran dilakukan tanpa me-refresh halaman.
    -   Validasi untuk mencegah *double enroll* dan *submit* form kosong.

---

### 🛠️ Teknologi yang Digunakan

-   **Backend**: PHP 8.1
-   **Framework**: CodeIgniter 4
-   **Frontend**: HTML, CSS, JavaScript (ES6+)
-   **UI Framework**: Bootstrap 5
-   **Database**: MySQL (via MySQLi)
-   **Fitur JavaScript**:
    -   DOM Manipulation & Event Handling
    -   Asynchronous JavaScript (Fetch API)
    -   Validasi Form Sisi Klien

---

### 📸 Screenshot Hasil Uji Coba

**1. Halaman Login**
<img width="1919" height="967" alt="Screenshot 2025-09-23 200354" src="https://github.com/user-attachments/assets/11f86750-8003-45af-a494-cf0af65badfa" />

**2. Dashboard Admin**
<img width="1920" height="865" alt="Screenshot 2025-09-23 200546" src="https://github.com/user-attachments/assets/22c83b2b-c449-462c-9e77-1f9c5918aa62" />

**3. Manajemen Mahasiswa (CRUD tanpa refresh)**
<img width="1920" height="875" alt="Screenshot 2025-09-23 200714" src="https://github.com/user-attachments/assets/4828cec5-280a-40a7-add0-0edb51e71666" />
<img width="1916" height="859" alt="Screenshot 2025-09-23 201432" src="https://github.com/user-attachments/assets/81754eea-504d-4ee5-9b4f-8fe0332e49eb" />

**4. Halaman Pendaftaran Mata Kuliah (Mahasiswa)**
<img width="1918" height="864" alt="Screenshot 2025-09-23 201907" src="https://github.com/user-attachments/assets/00bc5e09-a77e-47ad-b398-1ec0361f0375" />

<img width="1920" height="859" alt="Screenshot 2025-09-23 202122" src="https://github.com/user-attachments/assets/1a640b29-6001-4c36-82c9-853b9a74f9e5" />

---
