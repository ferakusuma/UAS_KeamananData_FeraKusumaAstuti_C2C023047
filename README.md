# Praktikum Keamanan Data – Simulasi Aplikasi Web

## Deskripsi Umum
Project ini merupakan simulasi praktikum mata kuliah **Keamanan Data** yang bertujuan untuk memahami
kerentanan umum pada aplikasi web serta penerapan mitigasi dasarnya.  
Aplikasi dijalankan **hanya di localhost** dan **tidak digunakan untuk eksploitasi dunia nyata**.

Struktur aplikasi terdiri dari dua versi:
- `/vulnerable` : versi dengan celah keamanan
- `/secure` : versi yang telah menerapkan kontrol keamanan

---

## 1. Deskripsi Kerentanan

### 1.1 Login – Brute Force & Password Lemah
Pada versi rentan, modul login menggunakan password lemah dan tidak memiliki pembatasan percobaan login.
Hal ini memungkinkan penyerang mencoba kombinasi username dan password berulang kali hingga berhasil.

**Dampak utama:**
- Pengambilalihan akun
- Akses tidak sah ke sistem

---

### 1.2 Komentar – Cross Site Scripting (XSS) & CSRF
Input komentar pada versi rentan langsung ditampilkan kembali ke halaman tanpa validasi atau encoding.
Kondisi ini memungkinkan eksekusi script berbahaya melalui browser pengguna.

**Dampak utama:**
- Eksekusi JavaScript berbahaya
- Pencurian session pengguna
- Manipulasi tampilan halaman

---

### 1.3 File Viewer – Local File Inclusion (LFI)
Modul file viewer pada versi rentan menerima parameter file langsung dari URL tanpa validasi.
Hal ini memungkinkan pembacaan file di luar direktori yang diizinkan.

**Dampak utama:**
- Kebocoran file sensitif
- Informasi sistem terbuka

---

## 2. Teknik Mitigasi

### 2.1 Mitigasi Login
- Hashing password menggunakan **bcrypt**
- Rate limiting sederhana berbasis session
- Penggunaan password dengan kompleksitas lebih tinggi

**Hasil:**
Percobaan brute force dapat dibatasi dan password tidak dapat dibaca secara langsung.

---

### 2.2 Mitigasi Komentar
- Validasi dan encoding output menggunakan `htmlspecialchars`
- Implementasi **CSRF Token**
- Validasi request sebelum diproses

**Hasil:**
Script berbahaya tidak dieksekusi dan request palsu ditolak.

---

### 2.3 Mitigasi File Viewer
- Validasi input menggunakan **whitelist**
- Penyimpanan file di direktori non-public
- Pembatasan akses file berdasarkan daftar yang diizinkan

**Hasil:**
Path traversal dan akses file sistem berhasil dicegah.

---

## 3. Analisis Risiko Singkat

| Kerentanan | Dampak | Kemungkinan | Prioritas |
|-----------|--------|-------------|-----------|
| Brute Force Login | Tinggi | Sedang | Tinggi |
| XSS / CSRF | Sedang–Tinggi | Tinggi | Tinggi |
| LFI | Tinggi | Sedang | Tinggi |

### Kesimpulan Risiko
Seluruh kerentanan yang diuji memiliki tingkat risiko **tinggi** karena dapat menyebabkan kebocoran data,
pengambilalihan akun, dan gangguan keamanan sistem. Oleh karena itu, mitigasi perlu diterapkan sejak tahap
pengembangan aplikasi.

---

## Catatan Etika
Pengujian keamanan dilakukan secara:
- Non-destruktif
- Mode terbatas
- Hanya pada lingkungan localhost
- Untuk tujuan edukasi dan akademik
