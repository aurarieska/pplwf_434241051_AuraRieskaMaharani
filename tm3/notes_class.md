# Knowledge Base: Class dalam OOP (PHP)

> Sumber studi kasus: Modul Praktikum Pemrograman Web — Modul 3 (Dasar PHP, Array, Function, dan Pengantar OOP)
> Versi PHP yang dibutuhkan: **7.4+** (typed property), return type `void` sejak 7.1.

---

## Daftar Isi

1. [Apa itu Class](#1-apa-itu-class)
2. [Kondisi Class Diterapkan](#2-kondisi-class-diterapkan)
3. [Class vs Procedural Programming](#3-class-vs-procedural-programming)
4. [Isi dari Class](#4-isi-dari-class)
5. [Format Umum Deklarasi Class](#5-format-umum-deklarasi-class)

---

## 1. Apa itu Class

**Class** adalah *cetak biru (blueprint)* yang mendefinisikan **data** (properti) dan **perilaku** (method) dari suatu jenis entitas. Class sendiri belum berisi data nyata; ia hanya template.

**Object** adalah *wujud nyata (instance)* yang dibuat dari class menggunakan kata kunci `new`. Dari satu class bisa dibuat banyak object, masing-masing punya data sendiri.

| Konsep | Analogi | Contoh di modul |
|---|---|---|
| Class | Cetakan kue / denah rumah | `class Role`, `class User` |
| Object | Kue / rumah yang sudah jadi | `$admin = new Role()` |
| Properti | Atribut / ciri | `$idrole`, `$nama_role`, `$status` |
| Method | Aksi / kemampuan | `set_role()`, `get_data()` |

**Ide inti:** class membungkus **data + fungsi yang mengolah data itu** dalam satu unit. Konsep ini disebut **enkapsulasi** (*encapsulation*).

---

## 2. Kondisi Class Diterapkan

Class tidak selalu wajib. Gunakan class ketika kondisi berikut terpenuhi:

### Cocok memakai class
- **Ada entitas yang jelas** di dunia nyata atau domain aplikasi (User, Role, Produk, Pesanan, Mahasiswa).
- **Data dan perilaku saling terkait.** Contoh: status role selalu diubah lewat aturan tertentu.
- **Entitas dipakai berulang** dengan data berbeda (banyak user, banyak role).
- **Perlu aturan/validasi terpusat**, misalnya normalisasi email di satu tempat saja.
- **Data harus dilindungi** dari perubahan sembarangan (`private` + getter/setter).
- **Ada relasi antar entitas** (User *memiliki* banyak Role).
- **Proyek berkembang/dikerjakan tim**, sehingga struktur kode harus rapi dan mudah dirawat.

### Tidak perlu memakai class
- Script kecil sekali jalan atau utilitas sederhana.
- Hanya butuh fungsi murni tanpa menyimpan state (contoh: `hitung_diskon($harga, $persen)`).
- Hanya memformat output sederhana.

> **Aturan praktis:** jika kamu mulai mengirim banyak variabel yang saling berkaitan ke banyak fungsi (`$id, $nama, $email, $password, ...`), itu sinyal kuat bahwa data tersebut sebaiknya dibungkus dalam class.

---

## 3. Class vs Procedural Programming

### 3.1 Perbedaan paradigma

| Aspek | Procedural | OOP (Class) |
|---|---|---|
| Fokus | **Langkah/fungsi** yang dijalankan berurutan | **Object** yang punya data dan perilaku |
| Data & fungsi | Terpisah | Dibungkus bersama dalam class |
| Akses data | Umumnya terbuka (variabel/array global atau dikirim antar fungsi) | Dikontrol lewat *visibility* (`private`, `protected`, `public`) |
| Validasi | Tersebar, mudah terlewat | Terpusat di dalam class |
| Penggunaan ulang | Memanggil fungsi yang sama | Membuat banyak object, pewarisan, komposisi |
| Representasi relasi | Array bersarang | Object berisi object lain |
| Skalabilitas | Makin sulit dirawat saat kode besar | Lebih terstruktur untuk proyek besar |
| Cocok untuk | Script kecil, tugas linear | Aplikasi dengan banyak entitas dan aturan |

### 3.2 Contoh perbandingan: kasus yang sama

**Procedural**

```php
<?php
function buat_user(int $iduser, string $nama, string $email): array {
    return [
        'iduser' => $iduser,
        'nama'   => $nama,
        'email'  => strtolower(trim($email)),   // normalisasi juga bisa di sini
    ];
}

$user = buat_user(1, 'Budi', ' Budi@Mail.COM ');
echo $user['email'];                 // budi@mail.com (hasilnya sama dengan versi class)

// tapi ini tetap lolos, tidak ada yang melarang:
$user['email'] = ' ASAL-ISI ';
```

**Poin penting:** procedural **bisa** menghasilkan output yang sama. Bedanya bukan soal *bisa atau tidak*, tetapi soal **siapa yang menjamin aturan itu dipatuhi**:
- Procedural: aturan dijaga oleh **disiplin programmer** (harus ingat selalu lewat `buat_user()` dan tidak mengubah array langsung).
- Class: aturan **dipaksa oleh bahasa** lewat `private`, sehingga tidak ada jalan lain.

**OOP (Class)**

```php
<?php
class User {
    private string $email;

    public function set_email(string $email): void {
        $this->email = strtolower(trim($email));   // aturan selalu berjalan
    }

    public function get_email(): string {
        return $this->email;
    }
}

$u = new User();
$u->set_email(' Budi@Mail.COM ');
echo $u->get_email();      // budi@mail.com
// $u->email = 'x';        // Error: properti private tidak bisa diakses dari luar
```

Hasilnya sama dengan versi procedural. Keuntungannya ada di **jaminan**: karena `$email` bersifat `private`, satu-satunya cara mengisinya adalah lewat `set_email()`, jadi aturan normalisasi tidak bisa dilewati, bahkan oleh programmer lain yang tidak tahu aturannya.

### 3.3 Kapan procedural tetap lebih baik?
Untuk tugas pendek dan linear, procedural lebih ringkas dan cepat ditulis. OOP bukan "selalu lebih baik"; ia unggul ketika kompleksitas bertambah.

> **Catatan jujur:** hampir semua hal yang dilakukan class (validasi, normalisasi, menyimpan data terstruktur) juga bisa dilakukan secara procedural. Nilai tambah class ada di tiga hal: (1) **penegakan aturan** lewat `private`, (2) **pengelompokan** data dan fungsinya dalam satu unit, dan (3) fitur seperti **pewarisan dan polimorfisme** yang sulit ditiru secara procedural.

---

## 4. Isi dari Class

Sebuah class dapat berisi komponen berikut.

### 4.1 Properti (atribut/field)
Variabel milik class yang menyimpan **state** object.

```php
private int    $idrole;
private string $nama_role;
private bool   $status;
private array  $role = [];     // boleh memberi nilai default
```

### 4.2 Method (fungsi di dalam class)
Fungsi yang mendefinisikan **perilaku** object.

```php
public function get_status(): bool {
    return $this->status;
}
```

### 4.3 Visibility (hak akses)

| Modifier | Dapat diakses dari |
|---|---|
| `public` | Di mana saja (dalam class, turunan, dan dari luar) |
| `protected` | Di dalam class itu sendiri dan class turunannya |
| `private` | **Hanya** di dalam class itu sendiri |

> Praktik umum: **properti dibuat `private`**, **method yang menjadi antarmuka dibuat `public`**.

### 4.4 `$this`
Referensi ke **object yang sedang menjalankan method**. Dipakai untuk mengakses properti atau method lain milik object yang sama.

```php
$this->status = $newstatus;     // memakai "->" bukan "."
```

### 4.5 Type declaration
Menentukan tipe properti, parameter, dan nilai kembali. Membuat kode lebih aman dan terdokumentasi.

```php
public function set_role(Role $role): void { ... }   // parameter bertipe class Role
public function get_data(): array { ... }            // mengembalikan array
```

### 4.6 Setter dan Getter
Pola method untuk **mengisi** dan **membaca** properti `private`.
- **Setter:** `set_...` mengisi data (boleh disertai validasi/normalisasi).
- **Getter:** `get_...` mengambil data.

### 4.7 Constructor (opsional, tapi sangat umum)
Method khusus `__construct()` yang dijalankan **otomatis saat `new`**.

```php
public function __construct(int $idrole, string $nama_role, bool $status) {
    $this->idrole    = $idrole;
    $this->nama_role = $nama_role;
    $this->status    = $status;
}
```

> Pada modul ini **tidak memakai constructor**; pengisian data dilakukan lewat method `set_role()` / `set_user()`. Keduanya valid.

### 4.8 Komponen lain (tingkat lanjut)

| Komponen | Fungsi singkat |
|---|---|
| `const` | Konstanta milik class: `const AKTIF = true;` |
| `static` | Properti/method milik class, bukan object: `User::hitung()` |
| `extends` | Pewarisan (class anak mewarisi class induk) |
| `interface` / `abstract` | Kontrak/kerangka yang harus dipenuhi class turunan |
| `__destruct()` | Dijalankan saat object dihancurkan |

---

## 5. Format Umum Deklarasi Class

### 5.1 Template

```php
<?php
class NamaClass {

    // 1. Properti
    private tipe $namaProperti;
    private tipe $propertiLain = nilaiDefault;

    // 2. Constructor (opsional)
    public function __construct(tipe $param) {
        $this->namaProperti = $param;
    }

    // 3. Setter
    public function set_x(tipe $x): void {
        $this->namaProperti = $x;
    }

    // 4. Getter
    public function get_x(): tipe {
        return $this->namaProperti;
    }

    // 5. Method perilaku lainnya
    public function namaMethod(): tipeKembalian {
        // logika
    }
}
```

### 5.2 Aturan penulisan
- Kata kunci `class` diikuti **nama class**, lalu badan class di dalam `{ }`.
- Nama class memakai **PascalCase** (`Role`, `User`, `DetailPesanan`).
- Satu class sebaiknya **satu tanggung jawab**.
- Setiap properti dan method diberi **visibility** dan, bila memungkinkan, **tipe data**.
- Mengakses anggota object memakai **`->`**, sedangkan anggota static memakai **`::`**.
- Pada PHP, file yang hanya berisi PHP boleh tanpa tag penutup `?>`.

### 5.3 Langkah agar class bisa digunakan

```php
<?php
// Langkah 1: sertakan file yang berisi class
require_once 'classes.php';

// Langkah 2: buat object (instansiasi)
$objek = new NamaClass();

// Langkah 3: gunakan lewat method public
$objek->set_x(...);
echo $objek->get_x();
```

Urutan wajib: **deklarasi class → `require` (jika beda file) → `new` → panggil method**. Class tidak bisa dipakai langsung tanpa dijadikan object (kecuali anggota `static`).
