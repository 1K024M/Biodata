<?php
$nama_lengkap = "Ihsan Khoirul Azam";
$nama_panggilan = "Ihsan";
$agama = "Islam";
$tempat_lahir = "Kab. Kendal, Jawa Tengah";
$tanggal_lahir = 31;
$bulan_lahir = "Januari";
$tahun_lahir = 2010;
$alamat = "Jl. Mayangsari Barat II No. 20, RT 001/RW 002, Kel. Kalipancur, Kec. Ngaliyan, Kota Semarang, Jawa Tengah, 50183";
$hobi = ["Bermain gim", "Mengeksplorasi dan memahami teknologi", "Pemrograman serta pembuatan gim"];
$skills = [
    ["nama" => "Memahami dasar-dasar teknologi", "level" => 80],
    ["nama" => "Pemrograman dasar", "level" => 70],
    ["nama" => "Logika dan pemecahan masalah", "level" => 85]
];
$gender = "Laki-laki";
$riwayat_pendidikan = [
    ["tingkat" => "TK", "sekolah" => "RA. Birrul Walidain I", "tahun_mulai" => 2015, "tahun_lulus" => 2016],
    ["tingkat" => "SD", "sekolah" => "SD Negeri Kalipancur 02", "tahun_mulai" => 2016, "tahun_lulus" => 2022],
    ["tingkat" => "SMP", "sekolah" => "SMP Negeri 13 Semarang", "tahun_mulai" => 2022, "tahun_lulus" => 2025],
    ["tingkat" => "SMK", "sekolah" => "SMK Negeri 8 Semarang", "tahun_mulai" => 2025, "tahun_lulus" => 2028]
];
$kewarganegaraan = "Warga Negara Indonesia";
$no_wa = "+62-889-7636-2706";
$email = "iihhssaann.621@gmail.com";
$tahun_sekarang = date("Y");
$umur = $tahun_sekarang - $tahun_lahir;
$makanan_favorit = ["Mie instan", "Telur", "Ayam"];
$minuman_favorit = ["Kopi", "Susu", "Teh"];
$foto = "Ihsan.JPG";
$motto_hidup = "Mata manusia diciptakan untuk melihat sesuatu yang ada didepan, bukan sesuatu yang ada dibelakang";
$tahun_10_lagi = $tahun_sekarang + 10;
$umur_10_lagi = $umur + 10;
$keinginan_10_tahun = "Hai namaku $nama_panggilan, saat ini tahun $tahun_sekarang, aku adalah seorang pelajar yang berumur $umur tahun, 10 tahun lagi di tahun $tahun_10_lagi, di umur $umur_10_lagi aku adalah versi diriku yang lebih matang. Aku ingin membuat game atau aplikasi sendiri dan sukses dari hal tersebut, rencana yang akan aku tempuh belajar coding, mengembangkan skill, dan terus mencoba membuat proyek-proyek kecil.";
$jadwal_pelajaran = [
    "Senin" => ["BNG", "BNG", "INF", "INF", "KKA", "KKA", "GIM", "GIM", "GIM", "GIM"],
    "Selasa" => ["MTK", "MTK", "SNM", "SNM", "IPAS", "IPAS", "IPAS", "IPAS", "BIN", "BIN"],
    "Rabu" => ["PABP", "PABP", "PABP", "POR", "POR", "POR", "BJW", "BJW", "SJR", "SJR"],
    "Kamis" => ["BNG", "BNG", "PGD", "PGD", "PGD", "PGD", "PGD", "PGD", "PGD", "PGD"],
    "Jumat" => ["IPAS", "IPAS", "MTK", "MTK", "PPS", "PPS", "BIN", "BIN", "-", "-"]
];
$jadwal_piket = [
    "Senin" => "Fanezza, Cahaya, Aca, Azka, Rama, Nafi'u, Ridwan",
    "Selasa" => "Love, Diva, Angel, Galuh, Teo, Syaarif, Zidni",
    "Rabu" => "Ines, Nashwa, Oliv, Kirey, Marta, Khoyru, Reizo",
    "Kamis" => "Jihan, Valen, Jason, Tata, Bunga, Qais, Gavian",
    "Jumat" => "Alin, Ihsan, Virda, Windy, Nove, Ubay, Kael, Leon"
];
$page = isset($_GET['page']) ? $_GET['page'] : 'biodata';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Biodata dan Jadwal</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: #333;
            margin: 0;
            padding: 20px;
            min-height: 100vh;
        }
        .container {
            max-width: 1200px;
            margin: 0 auto;
            background: rgba(255, 255, 255, 0.9);
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
        }
        h1, h2 {
            text-align: center;
            color: #4CAF50;
        }
        .profile {
            display: flex;
            align-items: center;
            margin-bottom: 30px;
        }
        .profile img {
            border-radius: 50%;
            width: 150px;
            height: 150px;
            margin-right: 20px;
            border: 5px solid #4CAF50;
        }
        .info {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 20px;
        }
        .info div {
            background: #f9f9f9;
            padding: 15px;
            border-radius: 10px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        .list-numbered {
            list-style-type: decimal;
        }
        .list-squared {
            list-style-type: square;
        }
        .list-alpha {
            list-style-type: upper-alpha;
        }
        .skill-bar {
            background: #ddd;
            border-radius: 5px;
            height: 20px;
            margin: 5px 0;
        }
        .skill-fill {
            background: #4CAF50;
            height: 100%;
            border-radius: 5px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
        }
        table th, table td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: left;
        }
        table th {
            background: #4CAF50;
            color: white;
        }
        .highlight {
            background: yellow;
            font-weight: bold;
        }
        .motto {
            background: #333;
            color: white;
            padding: 10px;
            overflow: hidden;
            white-space: nowrap;
            position: relative;
            border-radius: 15px;
        }
        .motto span {
            display: inline-block;
            animation: scroll 10s linear infinite;
        }
        @keyframes scroll {
            0% { transform: translateX(100%); }
            100% { transform: translateX(-100%); }
        }
        .nav {
            text-align: center;
            margin-bottom: 20px;
        }
        .nav a {
            margin: 0 10px;
            padding: 10px 20px;
            background: #4CAF50;
            color: white;
            text-decoration: none;
            border-radius: 5px;
        }
        .nav a:hover {
            background: #45a049;
        }
        .icon {
            margin-right: 10px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="nav">
            <a href="?page=biodata">Biodata</a>
            <a href="?page=jadwal">Jadwal</a>
        </div>
        <?php if ($page == 'biodata'): ?>
            <h1>🚀 Biodata Saya</h1>
            <div class="profile">
                <img src="<?php echo $foto; ?>" alt="Foto Ihsan">
                <div>
                    <h2><?php echo $nama_lengkap; ?> <span class="icon">👨🏽</span></h2>
                    <p><strong>Nama Panggilan:</strong> <?php echo $nama_panggilan; ?></p>
                </div>
            </div>
            <div class="info">
                <div><span class="icon">🕌</span><strong>Agama:</strong> <?php echo $agama; ?></div>
                <div><span class="icon">🏠</span><strong>Tempat Lahir:</strong> <?php echo $tempat_lahir; ?></div>
                <div><span class="icon">🎂</span><strong>Tanggal Lahir:</strong> <?php echo $tanggal_lahir . " " . $bulan_lahir . " " . $tahun_lahir; ?></div>
                <div><span class="icon">📍</span><strong>Alamat:</strong> <?php echo $alamat; ?></div>
                <div><span class="icon">🎯</span><strong>Keinginan 10 Tahun Lagi:</strong> <?php echo $keinginan_10_tahun; ?></div>
                <div><span class="icon">🎨</span><strong>Hobi:</strong>
                    <ol class="list-numbered">
                        <?php foreach ($hobi as $h) { echo "<li>$h</li>"; } ?>
                    </ol>
                </div>
                <div><span class="icon">💪</span><strong>Skills:</strong>
                    <?php foreach ($skills as $skill): ?>
                        <p><?php echo $skill['nama']; ?>: 
                            <progress value="<?php echo intval($skill['level']); ?>" max="100" style="width: 100%; height: 20px;"></progress>
                            <span>(<?php echo intval($skill['level']); ?>%)</span>
                        </p>
                    <?php endforeach; ?>
                </div>
                <div><span class="icon">👤</span><strong>Gender:</strong> <?php echo $gender; ?></div>
                <div><span class="icon">🎓</span><strong>Riwayat Pendidikan:</strong>
                    <table>
                        <tr><th>Tingkat</th><th>Nama Sekolah</th><th>Tahun Mulai</th><th>Tahun Lulus</th></tr>
                        <?php foreach ($riwayat_pendidikan as $edu): ?>
                            <tr><td><?php echo $edu['tingkat']; ?></td><td><?php echo $edu['sekolah']; ?></td><td><?php echo $edu['tahun_mulai']; ?></td><td><?php echo $edu['tahun_lulus']; ?></td></tr>
                        <?php endforeach; ?>
                    </table>
                </div>
                <div><span class="icon">🌍</span><strong>Kewarganegaraan:</strong> <?php echo $kewarganegaraan; ?></div>
                <div><span class="icon">📱</span><strong>No WA:</strong> <?php echo $no_wa; ?></div>
                <div><span class="icon">📧</span><strong>Email:</strong> <?php echo $email; ?></div>
                <div><span class="icon">🧓</span><strong>Umur:</strong> <?php echo $umur; ?> tahun</div>
                <div><span class="icon">🍕</span><strong>Makanan Favorit:</strong>
                    <ul class="list-squared">
                        <?php foreach ($makanan_favorit as $m) { echo "<li>$m</li>"; } ?>
                    </ul>
                </div>
                <div><span class="icon">☕</span><strong>Minuman Favorit:</strong>
                    <ol class="list-alpha">
                        <?php foreach ($minuman_favorit as $m) { echo "<li>$m</li>"; } ?>
                    </ol>
                </div>
            </div>
            <div class="motto">
                <span><?php echo $motto_hidup; ?> - <?php echo $nama_panggilan; ?> 👨🏽</span>
            </div>
        <?php elseif ($page == 'jadwal'): ?>
            <h1>📅 Jadwal Pelajaran</h1>
            <table>
                <tr><th>Hari</th><th>Jam 1</th><th>Jam 2</th><th>Jam 3</th><th>Jam 4</th><th>Jam 5</th><th>Jam 6</th><th>Jam 7</th><th>Jam 8</th><th>Jam 9</th><th>Jam 10</th></tr>
                <?php foreach ($jadwal_pelajaran as $hari => $jadwal): ?>
                    <tr><td><?php echo $hari; ?></td>
                    <?php foreach ($jadwal as $jam): ?>
                        <td><?php echo $jam; ?></td>
                    <?php endforeach; ?>
                    </tr>
                <?php endforeach; ?>
            </table>
            <h2>🧹 Jadwal Piket Kelas</h2>
            <table>
                <tr><th>Hari</th><th>Nama</th></tr>
                <?php foreach ($jadwal_piket as $hari => $nama): ?>
                    <tr><td><?php echo $hari; ?></td><td class="<?php echo ($nama == 'Alin, Ihsan, Virda, Windy, Nove, Ubay, Kael, Leon') ? 'highlight' : ''; ?>"><?php echo $nama; ?></td></tr>
                <?php endforeach; ?>
            </table>
        <?php endif; ?>
    </div>
    <script>
        document.querySelector('img').addEventListener('click', function() {
            alert('Ini foto saya, Ihsan!');
        });
    </script>
</body>
</html>