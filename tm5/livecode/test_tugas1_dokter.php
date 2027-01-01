<?php
include_once("bootstrap.php");
$nl = (PHP_SAPI === 'cli') ? PHP_EOL : "<br>";

// akun dokter uji (dibuat otomatis jika belum ada)
$dokter_uji = [
    'nama' => 'drh. Andi Pratama', 'email' => 'dokter.andi@mail.com', 'password' => 'dokter123',
    'idrole' => 2, 'no_izin' => 'SIP-503/RSHP/2026', 'spesialisasi' => 'Bedah Hewan Kecil',
];

$akun_uji = [
    ['dokter.andi@mail.com',    'dokter123'],   // diharapkan Dokter
    ['siti@mail.com',           'rahasia123'],  // diharapkan Pemilik
    ['mingyuganteng@gmail.com', 'ming1234'], //diharapkan User
    ['dokter.andi@mail.com', 'salah'],       // diharapkan null (password salah)
];

try {
    $db = new DBconnection();
    $userModel   = new UserModel($db);
    $dokterModel = new DokterModel($db);

    // 1) siapkan akun dokter: user -> role aktif -> data dokter
    $row = $userModel->find_by_email($dokter_uji['email']);
    if ($row === null) {
        $respon = $userModel->insert($dokter_uji);
        $iduser = (int) $respon->data[0]['iduser'];
        $userModel->simpan_role_aktif($iduser, $dokter_uji['idrole']);
        $hasil = $dokterModel->insert([
            'no_izin' => $dokter_uji['no_izin'], 'spesialisasi' => $dokter_uji['spesialisasi'], 'iduser' => $iduser,
        ]);
        echo $hasil->status
            ? "Akun dokter dibuat, iduser $iduser, iddokter " . $hasil->data[0]['iddokter'] . $nl
            : "Data dokter gagal disimpan: " . $hasil->message . $nl;
    } else {
        $iduser = (int) $row['iduser'];
        echo "Akun dokter sudah ada, iduser $iduser" . $nl;
    }

    // 2) kasus gagal: satu user hanya boleh punya satu data dokter (iduser UNIQUE)
    $ganda = $dokterModel->insert(['no_izin' => 'SIP-LAIN', 'spesialisasi' => 'Umum', 'iduser' => $iduser]);
    echo "Insert dokter ganda -> status " . ($ganda->status ? "true" : "false") . $nl;
    echo "  pesan: " . trim(strtok($ganda->message, "\n")) . $nl;
    echo "Table " . $dokterModel->nama_tabel() . " berisi " . count($dokterModel->find_all()) . " baris" . $nl . $nl;

    // 3) verifikasi() membentuk object sesuai data pengguna
    foreach ($akun_uji as [$email, $password]) {
        $user = $userModel->verifikasi($email, $password);
        if ($user === null) {
            echo "$email / $password -> null (email atau password tidak sesuai)" . $nl;
            continue;
        }
        echo "$email -> " . get_class($user) . " | " . $user . $nl;
        echo "  get_user(): " . json_encode($user->get_user(), JSON_UNESCAPED_UNICODE) . $nl;
    }

    $db->close_connection();
} catch (DatabaseException $e) {
    echo "Kesalahan database: " . $e->getMessage() . $nl;
}
