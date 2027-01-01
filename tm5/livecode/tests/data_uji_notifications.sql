-- Data uji Live Coding Minggu 5 (jalankan di database kuliah_wf_2025).
-- user_id diambil lewat email sehingga tidak bergantung pada nomor iduser di laptop masing-masing.

-- 4 notifikasi milik John Doe (user yang dipakai login): campuran sudah dan belum dibaca
INSERT INTO notifications (user_id, title, body, is_read)
SELECT u.iduser, v.title, v.body, v.is_read
FROM "user" u
CROSS JOIN (VALUES
    ('Selamat datang',        'Akun Anda berhasil dibuat. Lengkapi profil Anda.',     TRUE),
    ('Jadwal vaksin',         'Vaksin rabies untuk Mochi dijadwalkan Senin, 09.00.',  FALSE),
    ('Pembayaran diterima',   'Pembayaran pemeriksaan sebesar Rp150.000 sudah masuk.', TRUE),
    ('Hasil lab tersedia',    'Hasil pemeriksaan darah sudah dapat dilihat.',          FALSE)
) AS v(title, body, is_read)
WHERE u.email = 'mingyuganteng@gmail.com';

-- 2 notifikasi milik Siti Aminah (user lain) untuk menguji pengecekan kepemilikan
INSERT INTO notifications (user_id, title, body, is_read)
SELECT u.iduser, v.title, v.body, v.is_read
FROM "user" u
CROSS JOIN (VALUES
    ('Pengingat kontrol',     'Kontrol pasca operasi hari Rabu pukul 10.00.',          FALSE),
    ('Promo grooming',        'Diskon grooming 20% sampai akhir bulan.',               TRUE)
) AS v(title, body, is_read)
WHERE u.email = 'siti@mail.com';

-- cek hasil
SELECT n.id, u.email, n.title, n.is_read, n.created_at
FROM notifications n JOIN "user" u ON u.iduser = n.user_id
ORDER BY n.id;
