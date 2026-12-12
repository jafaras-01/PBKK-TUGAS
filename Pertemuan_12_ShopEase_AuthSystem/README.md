# Pertemuan 12 - ShopEase Authentication System (CodeIgniter 4)
**Nama:** Jafar Abdurrahman Shidiq  
**NRP:** 5025241208  
**Kelas:** PBKK-C  

## Fitur Autentikasi & RBAC
- Registrasi dengan validasi email unik, panjang password minimal 8 karakter, konfirmasi password, dan `PASSWORD_BCRYPT`.
- Login dengan verifikasi password, pembuatan session, dan redirect otomatis berdasarkan role (`admin`, `operator`, `customer`).
- Filter pembatasan akses halaman berdasarkan role (`AuthFilter`).
