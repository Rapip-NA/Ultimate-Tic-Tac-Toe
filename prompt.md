# Phase 1 - Project Setup

## Objective

Buat sebuah project Laravel 12 sebagai fondasi game multiplayer Ultimate Tic-Tac-Toe (Custom Rules).

Project ini nantinya akan dideploy secara manual menggunakan shared hosting HostData, sehingga seluruh implementasi harus kompatibel dengan lingkungan shared hosting.

---

## Tech Stack

- Laravel 12
- PHP 8.3+
- Blade
- Livewire 3
- Tailwind CSS
- MySQL
- Laravel Broadcasting (persiapan realtime)
- Tanpa Breeze
- Tanpa Jetstream
- Tanpa Laravel Authentication

---

## Rules

Jangan membuat fitur yang belum diminta.

Fokus hanya membuat struktur project yang rapi.

Gunakan folder yang mudah dikembangkan.

Pisahkan:

- Models
- Livewire Components
- Services
- Game Logic
- Events

---

## Layout

Buat layout utama.

Navbar sederhana berisi:

- Logo Game
- Home

Halaman:

- Home
- Create Room
- Join Room

Belum perlu membuat logika apapun.

---

## Coding Standard

- Gunakan Laravel Best Practice
- Gunakan Eloquent
- Gunakan Form Request jika diperlukan
- Hindari duplicate code
- Berikan komentar pada bagian penting

# Phase 2 - Database & Room System

## Objective

Membuat sistem Room seperti Kahoot.

Tidak ada akun.

Tidak ada login.

Player cukup memasukkan nickname.

---

## Database

Buat tabel:

rooms

- id
- room_code (unique, 6 karakter)
- status
- current_turn
- created_at
- updated_at

players

- id
- room_id
- nickname
- symbol (X/O)
- is_host
- joined_at

games

- id
- room_id
- game_state (JSON)
- winner
- created_at
- updated_at

---

## Room

Host dapat:

- Create Room

Generate:

Contoh:

AB12CD

Room Code harus unik.

---

## Join Room

Player cukup memasukkan:

- Room Code
- Nickname

Jika room penuh (2 pemain)

Tolak.

Jika room tidak ditemukan

Tampilkan pesan.

---

## Validation

Nickname

- wajib
- maksimal 20 karakter

Room Code

- wajib
- 6 karakter

# Phase 3 - Waiting Room

## Objective

Membuat Waiting Room sebelum permainan dimulai.

---

## Tampilan

Room Code besar.

Contoh

AB12CD

Daftar pemain

Host

Rafif

Player

Budi

Jika player kedua belum masuk

Tampilkan

Waiting for Player...

---

## Start Game

Hanya Host yang dapat melihat tombol

Start Game

Game hanya dapat dimulai jika terdapat 2 pemain.

# Phase 4 - Game Board UI

## Objective

Buat tampilan papan permainan.

Belum perlu membuat logika permainan.

---

## Board

Terdiri dari:

9 Board kecil

Setiap board

3x3

Total

81 Cell

---

## Design

Responsive

Modern

Minimalis

Setiap board memiliki border yang jelas.

Board yang sudah dimenangkan nanti dapat diberi overlay.

---

## Header

Tampilkan

Room Code

Nama Player X

Nama Player O

Giliran Saat Ini

# Phase 5 - Game Logic

## Objective

Implementasikan seluruh aturan permainan.

Gunakan GameService agar logika tidak bercampur dengan UI.

---

## Aturan

Semua 81 kotak bebas dipilih.

Tidak ada aturan board aktif.

Player bebas memilih cell kosong mana saja.

Cell yang sudah diisi tidak dapat dipilih lagi.

Giliran:

X

↓

O

↓

X

↓

O

---

## Small Board

Jika terdapat

Horizontal

Vertical

Diagonal

maka board dimenangkan.

Board langsung dikunci.

Semua cell pada board tersebut tidak dapat dimainkan lagi.

Overlay besar:

X

atau

O

---

## Big Board

Jika terdapat

3 board sejajar

Horizontal

Vertical

Diagonal

maka game selesai.

---

## Draw

Jika semua board selesai

dan

tidak ada pemenang

Maka pertandingan Draw.

# Phase 6 - Realtime Gameplay

## Objective

Sinkronkan permainan antar dua browser secara realtime.

---

## Requirement

Ketika Player X bermain

Player O langsung melihat perubahan tanpa refresh.

Ketika giliran berubah

Semua client ikut berubah.

Ketika board dimenangkan

Semua client ikut berubah.

Gunakan Laravel Broadcasting agar mudah dideploy pada Laravel.

Jangan menggunakan polling.

# Phase 7 - Finish Game

## Objective

Menyelesaikan alur permainan.

---

## Popup

Jika menang

🎉

Player X Menang

atau

Player O Menang

Jika Draw

Game Draw

---

## Button

Main Lagi

Jika kedua pemain setuju

Game direset.

Room tetap digunakan.

Player tetap sama.

Nickname tetap sama.

# Phase 8 - UI Polish

## Objective

Meningkatkan pengalaman pengguna.

---

## Tambahkan

Hover Effect

Transition

Loading

Toast Notification

Copy Room Code

Indikator giliran

Animasi sederhana ketika board dimenangkan.

---

## Responsive

Desktop

Tablet

Mobile

Pastikan seluruh layout tetap nyaman digunakan.

---

## Final Checklist

- Tidak ada error
- Tidak ada warning
- Validasi lengkap
- Struktur kode rapi
- Mudah dikembangkan
- Siap ditambahkan fitur baru pada versi berikutnya
