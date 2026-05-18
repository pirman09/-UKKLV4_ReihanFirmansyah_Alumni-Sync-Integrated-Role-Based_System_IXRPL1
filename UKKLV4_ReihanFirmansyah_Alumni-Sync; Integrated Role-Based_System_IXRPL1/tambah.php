<?php
include 'koneksi.php';

if (isset($_POST['register'])) {

    $nama_lengkap = trim($_POST['nama_lengkap'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm = $_POST['confirm'] ?? '';
    $angkatan = trim($_POST['angkatan'] ?? '');
    $jurusan = $_POST['jurusan'] ?? '';

    $nama_lengkap = mysqli_real_escape_string($koneksi, $nama_lengkap);
    $username = mysqli_real_escape_string($koneksi, $username);
    $angkatan = mysqli_real_escape_string($koneksi, $angkatan);
    $jurusan = mysqli_real_escape_string($koneksi, $jurusan);

    if (
        empty($nama_lengkap) ||
        empty($username) ||
        empty($password) ||
        empty($confirm) ||
        empty($angkatan) ||
        empty($jurusan)
    ) {
        $error = "Semua field wajib diisi!";
    } elseif ($password !== $confirm) {
        $error = "Konfirmasi password tidak cocok!";
    } else {

        $cek = mysqli_query($koneksi, "SELECT * FROM users WHERE username='$username'");

        if (mysqli_num_rows($cek) > 0) {
            $error = "Username sudah digunakan!";
        } else {

            $hash = password_hash($password, PASSWORD_DEFAULT);

            $insertUser = mysqli_query($koneksi,
                "INSERT INTO users (nama_lengkap, username, password, role)
                 VALUES ('$nama_lengkap', '$username', '$hash', 'user')"
            );

            if ($insertUser) {

                $insertAlumni = mysqli_query($koneksi,
                    "INSERT INTO alumni (nama, angkatan, jurusan)
                     VALUES ('$nama_lengkap', '$angkatan', '$jurusan')"
                );

                if ($insertAlumni) {
                    $success = "Registrasi berhasil! Silakan login.";
                } else {
                    $error = "Gagal simpan data alumni";
                }

            } else {
                $error = "Gagal simpan user";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1.0">
    <title>Register Alumni</title>
    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        body {
            background-image: url('telkom.jpeg');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            background-attachment: fixed;
        }

        .overlay {
            background: rgba(0, 0, 0, .35);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        .glass {
            background: rgba(255, 255, 255, .88);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, .3);
        }
    </style>
</head>

<body>

<div class="overlay">

    <div class="glass w-full max-w-md p-8 rounded-[35px] shadow-2xl">

        <!-- HEADER -->
        <div class="text-center">

            <img src="telkom.png" class="w-24 mx-auto">

            <h1 class="text-3xl font-black mt-4">
                <span class="text-red-600">Alumni</span> Management
            </h1>

            <p class="text-gray-500 mt-2">
                Buat akun alumni baru
            </p>

        </div>

        <!-- ERROR -->
        <?php if (isset($error)) { ?>
            <div class="bg-red-100 text-red-600 p-3 rounded-2xl mt-5 text-center">
                <?= $error ?>
            </div>
        <?php } ?>

        <!-- SUCCESS -->
        <?php if (isset($success)) { ?>
            <div class="bg-green-100 text-green-600 p-3 rounded-2xl mt-5 text-center">
                <?= $success ?>
            </div>
        <?php } ?>

        <!-- FORM -->
        <form method="POST" class="space-y-5 mt-6">

            <div>
                <label class="font-semibold text-gray-700">Nama Lengkap</label>
                <input type="text" name="nama_lengkap" required
                    class="w-full mt-2 px-5 py-3 rounded-2xl border focus:ring-2 focus:ring-red-500 outline-none">
            </div>

            <div>
                <label class="font-semibold text-gray-700">Username</label>
                <input type="text" name="username" required
                    class="w-full mt-2 px-5 py-3 rounded-2xl border focus:ring-2 focus:ring-red-500 outline-none">
            </div>

            <div>
                <label class="font-semibold text-gray-700">Password</label>
                <input type="password" name="password" required
                    class="w-full mt-2 px-5 py-3 rounded-2xl border focus:ring-2 focus:ring-red-500 outline-none">
            </div>

            <div>
                <label class="font-semibold text-gray-700">Konfirmasi Password</label>
                <input type="password" name="confirm" required
                    class="w-full mt-2 px-5 py-3 rounded-2xl border focus:ring-2 focus:ring-red-500 outline-none">
            </div>

            <div>
                <label class="font-semibold text-gray-700">Angkatan</label>
                <input type="text" name="angkatan" required placeholder="2026"
                    class="w-full mt-2 px-5 py-3 rounded-2xl border focus:ring-2 focus:ring-red-500 outline-none">
            </div>

            <div>
                <label class="font-semibold text-gray-700">Jurusan</label>
                <select name="jurusan" required
                    class="w-full mt-2 px-5 py-3 rounded-2xl border focus:ring-2 focus:ring-red-500 outline-none">

                    <option value="">Pilih Jurusan</option>
                    <option>Rekayasa Perangkat Lunak</option>
                    <option>Teknik Komputer Jaringan</option>
                    <option>Animasi</option>
                    <option>Teknik Jaringan Akses Telekomunikasi</option>

                </select>
            </div>

            <button type="submit" name="register"
                class="w-full bg-red-600 text-white py-3 rounded-2xl font-bold hover:bg-red-700 transition hover:scale-[1.02]">

                Daftar

            </button>

        </form>

        <!-- LINK LOGIN -->
        <div class="text-center mt-6">

            <p class="text-gray-500">
                Sudah punya akun?
                <a href="dashboard_superadmin.php" class="text-red-600 font-bold hover:underline">
                    Login
                </a>
            </p>

        </div>

        <p class="text-center text-gray-400 mt-6 text-sm">
            © 2026 | Reihan Firmansyah
        </p>

    </div>

</div>

</body>
</html>