# TP10DPBO2425C1
## Janji

Saya Dhiya Ulhaq dengan NIM 2407716 Mengerjakan Tugas Praktikum 10 (MVVM) dalam Mata Kuliah Desain Pemrograman Berorientasi Objek untuk Keberkahan-Nya Maka Saya Tidak Akan Melakukan Kecurangan Seperti Yang Telah di Spesifikasikan. Aamiin

## Penjelasan Desain Program
**Home Inventory & Maintenance System** adalah aplikasi berbasis web yang digunakan untuk mencatat dan mengelola ruangan dan perabotan dari rumah. Tujuannya membantu pemilik rumah mengatur inventaris dan memantau perawatan rutin agar barang tetap terawat dan terkontrol. Program ini menggunakan arsitektur **MVVM (Model–View–ViewModel)** untuk memisahkan logika bisnis, tampilan, dan kontrol.

Terdapat 5 tabel beserta atribut pada database, diantaranya:
1. **Tabel `rooms`**

    Berfungsi untuk menyimpan data ruangan.

    `id` : ID unik ruangan

    `room_name` : Nama ruangan

2. **Tabel `categories`**

    Berfungsi untuk menyimpan data kategori barang.

    `id` : ID unik kategori

    `category_name` : Nama kategori

3. **Tabel `items`**

    Berfungsi untuk menyimpan data barang.

    `id` : ID unik barang

    `item_name` : Nama kategori

    `room_id` : Menghubungkan ruangan dengan barang (*FK → rooms.id*)

    `category_id` : Menghubungkan kategori dengan barang (*FK → categories.id*)

4. **Tabel `maintenance_tasks`**

    Berfungsi untuk menyimpan data tugas perawatan rumah.

    `id` : ID unik tugas

    `task_name` : Nama tugas

    `item_id` : Menghubungkan barang dengan tugas (*FK → items.id*)

5. **Tabel `maintenance_logs`**

    Berfungsi untuk menyimpan catatan riwayat perawatan dari setiap tugas perawatan yang telah dilakukan.

    `id` : ID unik riwayat perawatan

    `task_id` : Menghubungkan tugas dengan riwayat perawatan (*FK → maintenance_tasks.id*)

    `date_done` : Tanggal perawatan

### Desain Arsitektur Program

1. **Model**

    Model mewakili struktur data dan proses CRUD ke database. selain itu, mengembalikan data dalam bentuk array `(PDO::FETCH_ASSOC)`. Contoh model diantaranya:

    - `Room.php`
    - `Category.php`
    - `Item.php`
    - `MaintenanceTask.php`
    - `MaintenanceLog.php`

2. **View**

    View hanya menampilkan tampilan UI yang dilihat pengguna dan setiap view hanya menampilkan data tanpa logika bisnis. Terdapat dua jenis:
    - **List View** → menampilkan tabel data
    - **Form View** → membuat tombol Add/Edit

    Contoh view:

    - `rooms_list.php`
    - `rooms_form.php`
    - `items_list.php`
    - `items_form.php`
    - `maintenance_logs_list.php`
    - `maintenance_logs_form.php`

3. **ViewModel**

    Bagian yang menghubungkan Model dengan View. Disinilah logika aplikasi berjalan dengan memanggil fungsi model CRUD dan mengambil data untuk dikirim ke View.
    Contoh viewmodel:

    - `RoomViewModel.php`
    - `CategoryViewModel.php`
    - `ItemViewModel.php`

## Penjelasan Alur Program

### a. User Masuk ke Halaman Utama

Saat aplikasi diakses, user melihat navbar dengan menu utama, seperti **Rooms, Categories, Items, Tasks, Logs**. Lalu, user memilih menu sesuai kebutuhan.

### b. Pengelolaan Ruangan (`Rooms`)

Bertujuan untuk mencatat setiap ruangan yang ada di rumah. Sistem menampilkan daftar ruangan dari database. User dapat menekan Add Room (menambah data), Edit (mengubah data), Delete (menghapus data). Sistem menggunakan `RoomViewModel` untuk memproses. Lalu, model `Room.php` menjalankan query (**INSERT/UPDATE/DELETE**). Setelah data ruangan diisi, ruangan digunakan dalam pembuatan barang (*items*).

### c. Pengelolaan Kategori (`Categories`)

Bertujuan untuk mengelompokkan barang berdasarkan kategori tertentu. Alurnya User membuka menu **Categories** dan dapat melakukan Add, Edit, atau Delete kategori. Semua pemrosesan dilakukan oleh `CategoryViewModel`. Lalu, model `Category.php` berhubungan dengan database. Kategori akan dipilih ketika membuat barang baru (*Items*).

### d. Pengelolaan Barang (`Items`)

Bertujuan untuk mencatat barang-barang yang ada di rumah. Sistem menampilkan tabel barang lengkap dan user dapat memilih add, edit, dan delete. `ItemViewModel` menangani alur logika, begitu pula dengan `Item.php` yang menangani operasi database. Setelah barang tercatat, barulah user bisa membuat tugas perawatan barang.

### e. Pengelolaan Tugas Perawatan (`Maintenance Tasks`)

Bertujuan untuk menetapkan jenis tugas yang perlu dilakukan untuk tiap barang. User dapat melihat daftar semua tugas dan memilih `task_name` dari tabel `maintenance_tasks` dan `item_id`dari tabel **items**. Selain itu, dapat Mengedit atau menghapus tugas. Tabel tasks hanya menyimpan jenis tugas, tetapi belum menyimpan kapan dilakukan. Untuk itu, digunakan tabel *Logs*.

### f. Pengelolaan Riwayat Perawatan (`Maintenance Logs`)

Bertujuan untuk mencatat kapan tugas perawatan dilakukan. Setiap log berisi `task_id` dan `date_done`. User memilih **Add Log** yang berisi task + tanggal, **Edit Log**, dan **Delete Log**. Dengan logs, user dapat melihat kapan terakhir perawatan dilakukan, tugas apa saja yang sudah dilakukan, serta barang mana yang belum dirawat.


## Dokumentasi
https://github.com/user-attachments/assets/3bca2449-7baa-490e-9e2c-3a2b5c68a75b
