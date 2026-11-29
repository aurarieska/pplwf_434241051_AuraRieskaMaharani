@props(['produk'])

<div class="kartu">
    <a href="{{ route('katalog.show', $produk['id']) }}">{{ $produk['nama'] }}</a><br>
    <span class="harga">Rp {{ number_format($produk['harga'], 0, ',', '.') }}</span>
    <small>&middot; {{ $produk['kategori'] }}</small>
</div>
