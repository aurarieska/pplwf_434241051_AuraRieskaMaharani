# Perbedaan Tanpa Parameterized Query dan Parameterized Query

## 1. Tujuan contoh

Misalnya aplikasi ingin mencari data pengguna berdasarkan nama.

Pengguna mengisi kolom nama, lalu aplikasi menjalankan query untuk mencari nama tersebut di tabel `user`.

Kita akan membandingkan dua cara:
1. Menggabungkan input pengguna langsung ke query SQL.
2. Mengirim input pengguna sebagai parameter terpisah menggunakan `pg_query_params()`.

---

## 2. Tanpa parameterized query

Contoh kode:

```php
$nama = $_POST['nama'];

$query = "SELECT * FROM \"user\" WHERE nama = '$nama'";

$result = pg_query($dbconn, $query);
```

Pada cara ini, nilai `$nama` digabungkan langsung ke dalam teks query.

### Jika input pengguna normal

Input:
```text
Aura
```

Query yang terbentuk:
```sql
SELECT * FROM "user" WHERE nama = 'Aura';
```

Database mencari baris dengan nama `Aura`. Ini sesuai tujuan program.

### Jika input pengguna berisi teks yang menyerupai SQL

Input:
```text
' OR '1'='1
```

Karena input digabungkan langsung ke query, hasil akhirnya menjadi:

```sql
SELECT * FROM "user" WHERE nama = '' OR '1'='1';
```

Mengapa struktur query berubah?

1. Programmer menulis `nama = '` untuk membuka nilai teks.
2. Tanda petik pertama dari input pengguna menutup nilai teks tersebut.
3. Teks `OR '1'='1'` kemudian dibaca sebagai bagian dari logika SQL.
4. Kondisi `'1'='1'` selalu benar (`TRUE`), sehingga kondisi pencarian dapat menjadi benar untuk semua baris.

Inilah contoh SQL Injection: input pengguna mengubah logika perintah SQL yang dibuat programmer.

**Catatan:** Tanda petik bukan otomatis berbahaya. Masalahnya adalah input digabung langsung ke dalam teks SQL, sehingga karakter khusus dari input dapat ditafsirkan sebagai sintaks SQL.

---

## 3. Dengan parameterized query

Contoh kode:

```php
$nama = $_POST['nama'];

$query = 'SELECT * FROM "user" WHERE nama = $1';

$result = pg_query_params($dbconn, $query, array($nama));
```

Pada cara ini, query dan nilai input dikirim secara terpisah.

### Apa yang dikirim?

**Bagian pertama — struktur query:**

```sql
SELECT * FROM "user" WHERE nama = $1
```

**Bagian kedua — nilai untuk `$1`:**

```text
' OR '1'='1
```

PostgreSQL mengetahui bahwa `$1` adalah tempat untuk satu nilai parameter. Seluruh teks input diperlakukan sebagai satu nilai nama, bukan sebagai potongan perintah SQL.

Artinya, database mencari pengguna yang nama-nya persis:

```text
' OR '1'='1
```

Database tidak menjalankan `OR '1'='1` sebagai logika SQL.

---

## 4. Perbandingan langsung

Misalkan input pengguna sama pada kedua cara:

```text
' OR '1'='1
```

| Hal yang dibandingkan | Tanpa parameterized query | Dengan parameterized query |
|---|---|---|
| Cara mengirim input | Input digabung langsung ke teks SQL. | Input dikirim terpisah sebagai parameter. |
| Hasil pembacaan input | Dapat dibaca sebagai bagian dari sintaks SQL. | Dibaca sebagai satu nilai data. |
| Dampak input khusus | Dapat mengubah struktur atau logika query. | Tidak mengubah struktur query melalui nilai parameter. |
| Risiko SQL Injection | Rentan jika input digabung tanpa penanganan yang aman. | Mencegah SQL Injection melalui nilai parameter. |

**Poin terpenting:** Isi inputnya sama. Yang berbeda adalah cara PHP mengirimkannya dan cara PostgreSQL menafsirkannya.

---

## 5. Kenapa tanda petik bisa menjadi masalah?

Perhatikan kode tanpa parameterized query:

```php
$query = "SELECT * FROM \"user\" WHERE nama = '$nama'";
```

Ada tanda petik yang ditulis programmer sebelum dan sesudah `$nama`. Tanda petik itu digunakan untuk membatasi nilai teks SQL.

Jika `$nama` berisi:

```text
' OR '1'='1
```

Maka tanda petik dari input bisa menutup nilai teks yang dibuat programmer. Akibatnya, bagian setelahnya dapat dibaca sebagai sintaks SQL.

Pada parameterized query:

```php
$query = 'SELECT * FROM "user" WHERE nama = $1';

$result = pg_query_params($dbconn, $query, array($nama));
```

Input tidak ditempel ke dalam teks query. Karena dikirim sebagai parameter tersendiri, tanda petik di dalam input tetap menjadi bagian dari nilai data.

---

## 6. Hubungannya dengan kode registrasi

Kode registrasi menggunakan cara yang kedua:

```php
$query = 'INSERT INTO "user" (nama, email, password)
          VALUES ($1, $2, $3)
          RETURNING iduser';

$result = pg_query_params(
    $dbconn,
    $query,
    array($nama, $email, $hashed_password)
);
```

Penjelasannya:

- `$query` menentukan perintah SQL dan kolom tujuan.
- `$1`, `$2`, dan `$3` adalah placeholder untuk nilai.
- `array($nama, $email, $hashed_password)` mengirim nilai sesuai urutan placeholder.
- `pg_query_params()` menjalankan query dengan nilai parameter yang dikirim terpisah.

Dengan demikian:
- `$1` menerima nilai `$nama`.
- `$2` menerima nilai `$email`.
- `$3` menerima nilai `$hashed_password`.

Cara ini membantu mencegah SQL Injection karena nilai input diperlakukan sebagai data, bukan sebagai bagian dari sintaks SQL.

---

## 7. Penjelasan singkat untuk presentasi

"Tanpa parameterized query, input pengguna digabungkan langsung ke dalam teks SQL. Jika input mengandung karakter atau potongan SQL tertentu, input tersebut dapat mengubah struktur atau logika query. Sementara itu, parameterized query memisahkan struktur query dari nilai input. Pada PHP, saya menggunakan `pg_query_params()` dengan placeholder seperti `$1` dan mengirim nilai melalui array. Dengan begitu, input pengguna diperlakukan sebagai data, bukan sebagai perintah SQL. Metode ini membantu mencegah SQL Injection."

---

## 8. Ingat inti perbedaannya

- **Tanpa parameterized query:** input ditempel ke teks SQL.
- **Dengan parameterized query:** input dikirim terpisah sebagai nilai parameter.
- **SQL Injection:** terjadi ketika input dapat memengaruhi struktur atau logika perintah SQL.
- **`pg_query_params()`:** fungsi PHP untuk menjalankan query PostgreSQL dengan parameter yang dikirim terpisah.

> Bukan isi input yang berubah. Cara input dikirim dan ditafsirkan oleh database-lah yang berbeda.


---

## 9. Bentuk query setelah input dimasukkan (perbandingan)

Gunakan input yang sama pada kedua metode:

```text
' OR '1'='1
```

### Tanpa parameterized query

**Query awal yang ditulis programmer:**

```sql
SELECT * FROM "user" WHERE nama = '$nama';
```

**Query setelah input pengguna dimasukkan:**

```sql
SELECT * FROM "user" WHERE nama = '' OR '1'='1';
```

Input ditempel langsung ke dalam query. Akibatnya, input tersebut dapat mengubah logika SQL.

### Dengan parameterized query

**Query yang dikirim:**

```sql
SELECT * FROM "user" WHERE nama = $1;
```

**Nilai parameter `$1`:**

```text
' OR '1'='1
```

Query tetap menggunakan placeholder `$1`, sementara input dikirim terpisah sebagai nilai parameter. Query tidak berubah menjadi SQL yang ditempeli input.

**Catatan penting:** Pada parameterized query, kita tidak menggambarkan query akhir sebagai teks SQL yang sudah ditempel dengan nilai input. Query dan nilai parameter diproses secara terpisah.
