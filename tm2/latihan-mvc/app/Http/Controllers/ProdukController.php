<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Support\Facades\Log;

class ProdukController extends Controller
{
    /**
     * Data contoh. Pada Modul 4 data ini akan diganti
     * dengan hasil kueri model Eloquent ke PostgreSQL.
     */
    private array $produk = [
        ['id' => 1, 'nama' => 'Keyboard Mekanik',  'harga' => 750000,  'kategori' => 'aksesoris'],
        ['id' => 2, 'nama' => 'Monitor 24 inci',   'harga' => 1850000, 'kategori' => 'elektronik'],
        ['id' => 3, 'nama' => 'Mouse Nirkabel',    'harga' => 220000,  'kategori' => 'aksesoris'],
        ['id' => 4, 'nama' => 'SSD NVMe 1 TB',     'harga' => 1150000, 'kategori' => 'komponen'],
    ];

    /** Menampilkan seluruh produk. */
    public function index(Request $request): View
    {
        Log::info('[2] CONTROLLER mulai memproses');
         /*
        Mengambil nilai kategori dari query string dan disimpan dalam variabel kategori. Hasilnya:

        /katalog → $kategori = null
        /katalog?kategori=aksesoris → $kategori = 'aksesoris'
        */
        $kategori = $request->query('kategori');


        // setiap produk pada database disaring dengan membandingkan dengan $kategori
        // jika kategori ada isi :
        $data = $kategori ? array_values(array_filter(
                $this->produk,
                // membandingkan kategori pada db produk dengan $kategori
                fn (array $p): bool => $p['kategori'] === $kategori
              ))
            // jika kategori kosong maka pakai semua produk
            : $this->produk;

        /*
        versi mudah dipahami :
        if ($kategori) {
            $data = array_values(array_filter(
            $this->produk,
            fn (array $p): bool => $p['kategori'] === $kategori
            ));
        }
        else {
            $data = $this->produk;
        }
        */
        Log::info('[3] CONTROLLER selesai, meneruskan ke VIEW', ['jumlah' => count($data)]);

        // dibuat return berupa membuka halaman views/produk.index
        // mengirim $data dikirim ke view sebagai $produk dan  $kategori dikirim  sebagai $kategori
        return view('produk.index', [
            'produk'   => $data,
            'kategori' => $kategori,
        ]);


    }

    /** Menampilkan satu produk berdasarkan id. */
    public function show(int $id): View
    {
        $item = collect($this->produk)->firstWhere('id', $id);

        abort_if($item === null, 404, 'Produk tidak ditemukan.');

        return view('produk.show', ['produk' => $item]);
    }

    /**
     * Nomor 2: Menampilkan produk pada satu kategori tertentu,
     * diambil dari segmen URL /katalog/kategori/{nama}.
     * Pakai view yang sama dengan index(), yaitu produk.index.
     */
    public function byKategori(string $nama): View
    {
        // saring produk yang kategorinya sama persis dengan $nama dari URL
        $data = array_values(array_filter(
            $this->produk,
            fn (array $p): bool => $p['kategori'] === $nama
        ));

        return view('produk.index', [
            'produk'   => $data,
            'kategori' => $nama,
        ]);
    }
}
