<?php
include_once("bootstrap.php");

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['user'])) {
    Flash::set("Silakan login terlebih dahulu.");
    header("Location: login.php");
    exit();
}

$user = $_SESSION['user'];
Log::catat("AKSES", [
    "email"  => $user['email'],
    "method" => $_SERVER['REQUEST_METHOD'],
    "url"    => $_SERVER['REQUEST_URI']
]);

// ===================== CRUD notifikasi =====================
// user_id diambil dari $_SESSION['user']['iduser'] yang diisi User::get_user() saat login.
$iduser_login = (int) $user['iduser'];

/*
 * ambil_notifikasi_milik()  [PENYESUAIAN: helper halaman, tidak disebut soal]
 * Flow   : terima id dari form -> Notification::find(id) -> jika null atau user_id berbeda, kembalikan null
 *          -> jika cocok, kembalikan object
 * Logic  : find() mengembalikan null untuk id yang tidak ada; getUserId() dibandingkan dengan id user login.
 * Kenapa : id di form (hidden input / query string) bisa diubah pengguna, sehingga kepemilikan dicek di
 *          server sebelum edit, tandai dibaca, atau hapus. Id tidak ada dan milik orang lain diberi hasil
 *          yang sama agar keberadaan notifikasi user lain tidak bocor.
 * Return : object Notification milik user login, atau null
 */
function ambil_notifikasi_milik(int $id, int $iduser_login): ?Notification {
    $notif = Notification::find($id);
    if ($notif === null || $notif->getUserId() !== $iduser_login) {
        return null;
    }
    return $notif;
}

// Aksi yang mengubah data hanya diterima lewat POST, lalu redirect ke dashboard (pola Post/Redirect/Get)
// agar refresh browser tidak mengirim ulang form.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $aksi  = $_POST['aksi'] ?? '';
    $id    = (int) ($_POST['id'] ?? 0);
    $title = trim($_POST['title'] ?? '');
    $body  = trim($_POST['body'] ?? '');

    try {
        if ($aksi === 'create') {
            if ($title === '' || $body === '') {
                Flash::set("Judul dan isi notifikasi wajib diisi.");
            } else {
                $baru = Notification::create($iduser_login, $title, $body);
                Flash::set("Notifikasi #" . $baru->getId() . " berhasil ditambahkan.");
            }
        } elseif (in_array($aksi, ['update', 'read', 'delete'], true)) {
            $notif = ambil_notifikasi_milik($id, $iduser_login);
            if ($notif === null) {
                Flash::set("Notifikasi #$id tidak ditemukan atau bukan milik Anda.");
            } elseif ($aksi === 'update') {
                if ($title === '' || $body === '') {
                    Flash::set("Judul dan isi notifikasi wajib diisi.");
                    header("Location: dashboard.php?edit=$id");
                    exit();
                }
                $notif->update($title, $body);
                Flash::set("Notifikasi #$id berhasil diubah.");
            } elseif ($aksi === 'read') {
                $notif->markAsRead();
                Flash::set("Notifikasi #$id ditandai sudah dibaca.");
            } else {
                $notif->delete();
                Flash::set("Notifikasi #$id berhasil dihapus.");
            }
        } else {
            Flash::set("Aksi tidak dikenal.");
        }
    } catch (DatabaseException $e) {
        // [PENYESUAIAN] Flash::tampilkan() mencetak pesan apa adanya, jadi pesan error di-escape di sini
        Flash::set("Kesalahan database: " . htmlspecialchars($e->getMessage()));
    }

    header("Location: dashboard.php");
    exit();
}

// READ: daftar notifikasi milik user login + data notifikasi yang sedang diedit
$daftar_notifikasi = [];
$notif_edit = null;
$error_db = null;
try {
    $daftar_notifikasi = Notification::findByUser($iduser_login);
    if (isset($_GET['edit'])) {
        $notif_edit = ambil_notifikasi_milik((int) $_GET['edit'], $iduser_login);
        if ($notif_edit === null) {
            $error_db = "Notifikasi #" . (int) $_GET['edit'] . " tidak ditemukan atau bukan milik Anda.";
        }
    }
} catch (DatabaseException $e) {
    $error_db = "Kesalahan database: " . $e->getMessage();
}
$jumlah_belum_dibaca = Notification::countUnread($daftar_notifikasi); // tanpa query baru
?>

<!-- data user dicetak lewat htmlspecialchars() karena berasal dari input registrasi -->
<h1>Selamat datang, <?= htmlspecialchars($user['nama']) ?></h1>
<p>Email : <?= htmlspecialchars($user['email']) ?></p>
<p>Role aktif : <strong><?= htmlspecialchars($user['role']) ?></strong></p>
<p>Jenis akun : <?= htmlspecialchars($_SESSION['jenis_user'] ?? 'User') ?></p>
<?php if (isset($user['no_wa'])) { ?>
    <p>No. WhatsApp : <?= htmlspecialchars($user['no_wa']) ?></p>
    <p>Alamat : <?= htmlspecialchars($user['alamat']) ?></p>
<?php } ?>
<?php if (isset($user['no_izin'])) { // Tugas 1: data tambahan hanya untuk object Dokter ?>
    <p>No. Izin Praktik : <?= htmlspecialchars($user['no_izin']) ?></p>
    <p>Spesialisasi : <?= htmlspecialchars($user['spesialisasi']) ?></p>
<?php } ?>
<p><?= Konfigurasi::APP_NAME ?> versi <?= Konfigurasi::VERSI ?></p>
<a href="daftar_user.php">Daftar User</a> | <a href="logout.php">Logout</a>

<hr>
<h2>Notifikasi</h2>
<?php Flash::tampilkan(); ?>
<?php if ($error_db !== null) { ?>
    <p style="color:red;"><?= htmlspecialchars($error_db) ?></p>
<?php } ?>
<p>Belum dibaca: <strong><?= $jumlah_belum_dibaca ?></strong> dari <?= count($daftar_notifikasi) ?> notifikasi</p>

<?php if ($notif_edit !== null) { ?>
    <!-- UPDATE: form edit terisi data lama -->
    <h3>Edit Notifikasi #<?= $notif_edit->getId() ?></h3>
    <form action="dashboard.php" method="post">
        <input type="hidden" name="aksi" value="update">
        <input type="hidden" name="id" value="<?= $notif_edit->getId() ?>">
        <label>Judul:</label><br>
        <input type="text" name="title" maxlength="150" size="60" required
               value="<?= htmlspecialchars($notif_edit->getTitle()) ?>"><br>
        <label>Isi:</label><br>
        <textarea name="body" rows="3" cols="60" required><?= htmlspecialchars($notif_edit->getBody()) ?></textarea><br>
        <input type="submit" value="Simpan Perubahan"> <a href="dashboard.php">Batal</a>
    </form>
<?php } else { ?>
    <!-- CREATE: form tambah notifikasi untuk user login -->
    <h3>Tambah Notifikasi</h3>
    <form action="dashboard.php" method="post">
        <input type="hidden" name="aksi" value="create">
        <label>Judul:</label><br>
        <input type="text" name="title" maxlength="150" size="60" required><br>
        <label>Isi:</label><br>
        <textarea name="body" rows="3" cols="60" required></textarea><br>
        <input type="submit" value="Tambah">
    </form>
<?php } ?>

<h3>Daftar Notifikasi</h3>
<?php if (count($daftar_notifikasi) === 0) { ?>
    <p>Belum ada notifikasi.</p>
<?php } else { ?>
    <table border="1" cellpadding="6" cellspacing="0">
        <tr>
            <th>ID</th><th>Judul</th><th>Isi</th><th>Status</th><th>Dibuat</th><th>Ringkasan</th><th>Aksi</th>
        </tr>
        <?php foreach ($daftar_notifikasi as $n) { ?>
            <tr>
                <td><?= $n->getId() ?></td>
                <td><?= htmlspecialchars($n->getTitle()) ?></td>
                <td><?= nl2br(htmlspecialchars($n->getBody())) ?></td>
                <td><?= $n->isRead() ? 'Sudah dibaca' : '<strong>Belum dibaca</strong>' ?></td>
                <td><?= htmlspecialchars(substr($n->getCreatedAt(), 0, 19)) ?></td>
                <td><?= htmlspecialchars((string) $n) ?></td> <!-- __toString() -->
                <td>
                    <a href="dashboard.php?edit=<?= $n->getId() ?>">Edit</a>
                    <?php if (!$n->isRead()) { ?>
                        <form action="dashboard.php" method="post" style="display:inline">
                            <input type="hidden" name="aksi" value="read">
                            <input type="hidden" name="id" value="<?= $n->getId() ?>">
                            <input type="submit" value="Tandai dibaca">
                        </form>
                    <?php } ?>
                    <form action="dashboard.php" method="post" style="display:inline"
                          onsubmit="return confirm('Hapus notifikasi ini secara permanen?');">
                        <input type="hidden" name="aksi" value="delete">
                        <input type="hidden" name="id" value="<?= $n->getId() ?>">
                        <input type="submit" value="Hapus">
                    </form>
                </td>
            </tr>
        <?php } ?>
    </table>
<?php } ?>
