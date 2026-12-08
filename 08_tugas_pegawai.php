<?php

class Pegawai {
    private $nip;
    private $nama;
    protected $gajiPokok = 6000000;

    public function __construct($nip, $nama) {
        $this->nip = $nip;
        $this->nama = $nama;
    }

    final public function getNip() {
        return $this->nip;
    }

    public function getNama() {
        return $this->nama;
    }

    public function setNama($nama) {
        $this->nama = $nama;
    }

    public function getJenis() {
        return "Pegawai";
    }

    public function hitungGaji() {
        return $this->gajiPokok;
    }
}

class PegawaiTetap extends Pegawai {
    public function getJenis() {
        return "Tetap";
    }

    public function hitungGaji() {
        return $this->gajiPokok; // Rp6.000.000
    }
}

class PegawaiKontrak extends Pegawai {
    public function getJenis() {
        return "Kontrak";
    }

    public function hitungGaji() {
        return $this->gajiPokok - 2000000; // Rp4.000.000
    }
}

final class LaporanPegawai {
    public function tampilkanBaris(Pegawai $pgw) {
        $badgeClass = ($pgw->getJenis() === 'Tetap') ? 'badge-tetap' : 'badge-kontrak';
        echo "<tr>";
        echo "<td><strong>" . htmlspecialchars($pgw->getNip()) . "</strong></td>";
        echo "<td>" . htmlspecialchars($pgw->getNama()) . "</td>";
        echo "<td><span class='badge {$badgeClass}'>" . htmlspecialchars($pgw->getJenis()) . "</span></td>";
        echo "<td class='gaji'>Rp " . number_format($pgw->hitungGaji(), 0, ',', '.') . "</td>";
        echo "</tr>";
    }
}

$data = [
    new PegawaiTetap("P001", "Andi"),
    new PegawaiKontrak("P002", "Siti"),
    new PegawaiTetap("P003", "Budi")
];

$laporan = new LaporanPegawai();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Data Pegawai</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f7f9fa;
            color: #222;
            max-width: 850px;
            margin: 45px auto;
            padding: 0 16px;
        }
        .card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            padding: 24px 28px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.04);
        }
        h1 {
            margin: 0 0 6px 0;
            font-size: 24px;
            color: #111;
        }
        p.subtitle {
            margin: 0 0 20px 0;
            font-size: 14px;
            color: #555;
        }
        table {
            border-collapse: collapse;
            width: 100%;
            font-size: 15px;
        }
        th, td {
            border: 1px solid #dde6e5;
            padding: 12px 14px;
            text-align: left;
        }
        th {
            background-color: #d8f1ef;
            color: #133c39;
            font-weight: bold;
        }
        tbody tr:hover {
            background-color: #f3faf9;
        }
        .badge {
            display: inline-block;
            padding: 4px 10px;
            border-radius: 12px;
            font-size: 13px;
            font-weight: bold;
        }
        .badge-tetap {
            background-color: #e0f2fe;
            color: #0369a1;
        }
        .badge-kontrak {
            background-color: #fef3c7;
            color: #b45309;
        }
        .gaji {
            font-weight: bold;
            color: #1e293b;
        }
    </style>
</head>
<body>
    <div class="card">
        <h1>Laporan Data Pegawai</h1>
        <p class="subtitle">Implementasi Final Class, Final Method, Encapsulation &amp; Polymorphism (PHP 8+)</p>
        <table>
            <thead>
                <tr>
                    <th>NIP</th>
                    <th>Nama</th>
                    <th>Jenis</th>
                    <th>Gaji</th>
                </tr>
            </thead>
            <tbody>
                <?php
                foreach ($data as $pgw) {
                    $laporan->tampilkanBaris($pgw);
                }
                ?>
            </tbody>
        </table>
    </div>
</body>
</html> 