<?php

require_once "koneksi.php";
require_once "TiketReguler.php";
require_once "TiketIMAX.php";
require_once "TiketVelvet.php";

$db = new Koneksi();
$koneksi = $db->getKoneksi();

$query = "SELECT * FROM tabel_tiket ORDER BY jenis_studio ASC, id_tiket ASC";
$result = mysqli_query($koneksi, $query);

$daftarTiket = [
    "Reguler" => [],
    "IMAX" => [],
    "Velvet" => []
];

while ($data = mysqli_fetch_assoc($result)) {
    if ($data['jenis_studio'] == "Reguler") {
        $daftarTiket["Reguler"][] = new TiketReguler($data);
    } elseif ($data['jenis_studio'] == "IMAX") {
        $daftarTiket["IMAX"][] = new TiketIMAX($data);
    } elseif ($data['jenis_studio'] == "Velvet") {
        $daftarTiket["Velvet"][] = new TiketVelvet($data);
    }
}

function tampilkanSectionTiket($idSection, $judul, $deskripsi, $dataTiket) {
?>
    <section class="section-card" id="<?php echo $idSection; ?>">
        <div class="section-header">
            <div>
                <h2><?php echo $judul; ?></h2>
                <p><?php echo $deskripsi; ?></p>
            </div>

            <span class="badge-total">
                <?php echo count($dataTiket); ?> Tiket
            </span>
        </div>

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>ID Tiket</th>
                        <th>Nama Film</th>
                        <th>Jadwal Tayang</th>
                        <th>Jumlah Kursi</th>
                        <th>Harga Dasar</th>
                        <th>Fasilitas Studio</th>
                        <th>Total Harga</th>
                    </tr>
                </thead>

                <tbody>
                    <?php if (count($dataTiket) > 0) { ?>
                        <?php foreach ($dataTiket as $tiket) { ?>
                            <tr>
                                <td><?php echo $tiket->getIdTiket(); ?></td>
                                <td><?php echo $tiket->getNamaFilm(); ?></td>
                                <td><?php echo date("d-m-Y H:i", strtotime($tiket->getJadwalTayang())); ?></td>
                                <td><?php echo $tiket->getJumlahKursi(); ?></td>
                                <td>
                                    Rp <?php echo number_format($tiket->getHargaDasarTiket(), 0, ',', '.'); ?>
                                </td>
                                <td class="fasilitas">
                                    <?php 
                                        // Method polimorfik
                                        $tiket->tampilkanInfoFasilitas(); 
                                    ?>
                                </td>
                                <td class="total-harga">
                                    Rp <?php echo number_format($tiket->hitungTotalHarga(), 0, ',', '.'); ?>
                                </td>
                            </tr>
                        <?php } ?>
                    <?php } else { ?>
                        <tr>
                            <td colspan="7" class="empty-data">
                                Belum ada data tiket pada kategori ini.
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </section>
<?php
}

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Tiket Bioskop</title>

    <style>
        * {
            box-sizing: border-box;
            font-family: Arial, Helvetica, sans-serif;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            margin: 0;
            background: #f4f6f9;
            color: #1f2937;
        }

        .layout {
            display: flex;
            min-height: 100vh;
        }

        .sidebar {
            width: 260px;
            background: #0f172a;
            color: white;
            position: fixed;
            top: 0;
            left: 0;
            bottom: 0;
            padding: 24px 18px;
        }

        .brand {
            margin-bottom: 35px;
        }

        .brand h2 {
            margin: 0;
            font-size: 22px;
            color: #ffffff;
        }

        .brand p {
            margin: 6px 0 0;
            font-size: 13px;
            color: #cbd5e1;
        }

        .menu-title {
            font-size: 12px;
            color: #94a3b8;
            margin-bottom: 10px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .menu {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .menu a {
            text-decoration: none;
            color: #e5e7eb;
            padding: 12px 14px;
            border-radius: 10px;
            font-size: 15px;
            transition: 0.2s;
            display: block;
        }

        .menu a:hover {
            background: #1e293b;
            color: white;
        }

        .sidebar-info {
            margin-top: 35px;
            background: #1e293b;
            padding: 14px;
            border-radius: 12px;
            font-size: 13px;
            line-height: 1.5;
            color: #dbeafe;
        }

        .content {
            margin-left: 260px;
            width: calc(100% - 260px);
            padding: 28px;
        }

        .page-header {
            background: linear-gradient(135deg, #1e293b, #334155);
            color: white;
            padding: 28px;
            border-radius: 18px;
            margin-bottom: 24px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.12);
        }

        .page-header h1 {
            margin: 0 0 8px 0;
            font-size: 30px;
        }

        .page-header p {
            margin: 0;
            color: #dbeafe;
            line-height: 1.5;
        }

        .summary-cards {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 18px;
            margin-bottom: 25px;
        }

        .summary-card {
            background: white;
            border-radius: 16px;
            padding: 20px;
            box-shadow: 0 5px 18px rgba(0, 0, 0, 0.08);
        }

        .summary-card h3 {
            margin: 0;
            font-size: 15px;
            color: #64748b;
        }

        .summary-card h2 {
            margin: 10px 0 0;
            font-size: 28px;
            color: #0f172a;
        }

        .section-card {
            background: white;
            border-radius: 16px;
            padding: 22px;
            margin-bottom: 28px;
            box-shadow: 0 5px 18px rgba(0, 0, 0, 0.08);
            scroll-margin-top: 20px;
        }

        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 18px;
            gap: 15px;
        }

        .section-header h2 {
            margin: 0;
            font-size: 22px;
            color: #111827;
        }

        .section-header p {
            margin: 6px 0 0 0;
            color: #6b7280;
            font-size: 14px;
        }

        .badge-total {
            background: #e0f2fe;
            color: #0369a1;
            padding: 8px 14px;
            border-radius: 999px;
            font-weight: bold;
            font-size: 14px;
            white-space: nowrap;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 950px;
        }

        thead {
            background: #0f172a;
            color: white;
        }

        th, td {
            padding: 13px 14px;
            text-align: left;
            border-bottom: 1px solid #e5e7eb;
            vertical-align: top;
            font-size: 14px;
        }

        tbody tr:hover {
            background: #f8fafc;
        }

        .fasilitas {
            line-height: 1.6;
            color: #374151;
        }

        .total-harga {
            font-weight: bold;
            color: #15803d;
            white-space: nowrap;
        }

        .empty-data {
            text-align: center;
            color: #6b7280;
            padding: 20px;
        }

        .footer-note {
            text-align: center;
            color: #64748b;
            font-size: 13px;
            margin-top: 20px;
        }

        @media (max-width: 900px) {
            .layout {
                flex-direction: column;
            }

            .sidebar {
                position: relative;
                width: 100%;
                height: auto;
            }

            .content {
                margin-left: 0;
                width: 100%;
                padding: 20px;
            }

            .summary-cards {
                grid-template-columns: 1fr;
            }

            .section-header {
                flex-direction: column;
                align-items: flex-start;
            }
        }
    </style>
</head>
<body>

    <div class="layout">

        <aside class="sidebar">
            <div class="brand">
                <h2>Tiket Bioskop</h2>
                <p>Dashboard Pemesanan Tiket</p>
            </div>

            <div class="menu-title">Menu Utama</div>

            <nav class="menu">
                <a href="#dashboard">Dashboard</a>
                <a href="#reguler">Studio Reguler</a>
                <a href="#imax">Studio IMAX</a>
                <a href="#velvet">Studio Velvet</a>
            </nav>

            <div class="sidebar-info">
                Sistem ini menampilkan data tiket dari database dan menghitung total harga menggunakan konsep OOP polimorfisme.
            </div>
        </aside>

        <main class="content">

            <div class="page-header" id="dashboard">
                <h1>Daftar Tiket Bioskop</h1>
                <p>
                    Halaman ini menampilkan daftar tiket penonton berdasarkan kategori studio,
                    yaitu Studio Reguler, Studio IMAX, dan Studio Velvet.
                </p>
            </div>

            <div class="summary-cards">
                <div class="summary-card">
                    <h3>Total Tiket Reguler</h3>
                    <h2><?php echo count($daftarTiket["Reguler"]); ?></h2>
                </div>

                <div class="summary-card">
                    <h3>Total Tiket IMAX</h3>
                    <h2><?php echo count($daftarTiket["IMAX"]); ?></h2>
                </div>

                <div class="summary-card">
                    <h3>Total Tiket Velvet</h3>
                    <h2><?php echo count($daftarTiket["Velvet"]); ?></h2>
                </div>
            </div>

            <?php
                tampilkanSectionTiket(
                    "reguler",
                    "Studio Reguler",
                    "Tiket standar tanpa biaya tambahan fasilitas.",
                    $daftarTiket["Reguler"]
                );

                tampilkanSectionTiket(
                    "imax",
                    "Studio IMAX",
                    "Tiket dengan fasilitas layar lebar IMAX, audio premium, dan teknologi tambahan.",
                    $daftarTiket["IMAX"]
                );

                tampilkanSectionTiket(
                    "velvet",
                    "Studio Velvet",
                    "Tiket kelas premium dengan fasilitas kenyamanan tambahan.",
                    $daftarTiket["Velvet"]
                );
            ?>

            <div class="footer-note">
                Total harga dihitung menggunakan method <b>hitungTotalHarga()</b>
                dari masing-masing class anak.
            </div>

        </main>

    </div>

</body>
</html>