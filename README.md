# TP9DPBO2526C1

## Janji
Saya Afif Fadilah Rahman dengan NIM 2508287 mengerjakan TP 9 dalam mata kuliah Desain Pemrograman Berbasis Objek untuk keberkahan-Nya maka saya tidak melakukan kecurangan seperti yang telah dispesifikasikan. Aamiin

## Desain Program
Project menggunakan arsitektur MVP (Model-View-Presenter) dengan masing-masing tabel memiliki file MVP nya sendiri. Presenter menjadi pusat komunikasi antara model dan view serta file utama index.php. Project juga memiliki package template yang berfungsi untuk menyediakan halaman html yang menjadi acuan tampilan website bagi presenter untuk menampilkan view nantinya.

## Penjelasan Alur
Pada file utama index.php, setiap komponen MVP masing-masing tabel diinstansiasi. Terdapat 2 variabel yang tersimpan di server php yang befungsi untuk penunjuk halaman html yang akan ditampilkan yaitu 'screen' dan 'tabel', tabel berguna sebagai penunjuk tabel mana yang sedang ditampilkan di halaman, sedangkan screen berguna untuk menandai tampilan mana (form/list data) yang perlu ditampilkan pada suatu class tabel. Template halaman html yang disediakan di package template memiliki beberapa format predefined yang berguna agar View dapat merender halaman sesuai dengan http request yang sedang dilakukan.
\
\
Saat melakukan fitur CRUD, aksi dan inputan user akan diproses melalui server request yang dideklarasi di file index, kemudian dari file utama akan memanggil presenter. Selanjutnya presenter akan mengontrol data dari server request berupa mengubah data pada database melalui kontak dengan model, lalu mengembalikan view nya lagi setelah proses CRUD diselesaikan.

## Dokumentasi

### CRUD tabel kandidat
![crud kandidat](dokumentasi/CRUD%20Kandidat.gif)

### CRUD tabel lowongan
![crud lowongan](dokumentasi/CRUD%20Lowongan.gif)