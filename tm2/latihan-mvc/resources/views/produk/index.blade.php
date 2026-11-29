@extends('layouts.app')

@section('judul', 'Katalog Produk')

@section('konten')
    {{-- Jika ada kategori, buat hyperlink tampilkan semua
         yang mengarah ke route katalog.index
        --> http://127.0.0.1:8000/katalog/.
         Karena jika ada kategori, data yang ditampilkan hanya
         kategori tersebut, maka dibutuhkan tombol back. --}}
    <h1>Katalog Produk</h1>
    @if ($kategori)
        <p>Menyaring kategori: <strong>{{ $kategori }}</strong> —
           <a href="{{ route('katalog.index') }}">tampilkan semua</a></p>
    @endif
    {{-- manual  tanpa kartu :
    @forelse ($produk as $item)
        <div class="kartu">
            <a href="{{ route('katalog.show', $item['id']) }}">{{ $item['nama'] }}</a><br>
            <span class="harga">Rp {{ number_format($item['harga'], 0, ',', '.') }}</span>
            <small>&middot; {{ $item['kategori'] }}</small>
        </div>
    --}}
    @forelse ($produk as $item)
        {{-- "x-kartu-produk" = manggil komponen dari file
             resources/views/components/kartu-produk.blade.php
             (prefix "x-" + nama file, otomatis dari Laravel);
             parameter komponen: namaProperti="$variabelSatuan" ->
             "produk" = nama prop yang dideklarasikan di @props(['produk'])
             pada file komponen tsb, diisi dengan $item (satu produk
             hasil iterasi forelse di atas) --}}
        <x-kartu-produk :produk="$item" />
    @empty
        <p>Belum ada produk pada kategori ini.</p>
    @endforelse
@endsection
