<?php

class Pegawai {
    private $nip;
    private $nama;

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

    public function hitungGaji() {
        return 0;
    }
}

class PegawaiTetap extends Pegawai {
    public function hitungGaji() {
        return 6000000;
    }
}

class PegawaiKontrak extends Pegawai {
    public function hitungGaji() {
        return 4000000;
    }
}

final class LaporanPegawai {
    public function tampilkan(Pegawai $pegawai) {
        $jenis = ($pegawai instanceof PegawaiTetap) ? "Tetap" : "Kontrak";
        
        echo "<tr>";
        echo "<td>" . $pegawai->getNip() . "</td>";
        echo "<td>" . $pegawai->getNama() . "</td>";
        echo "<td>" . $jenis . "</td>";
        echo "<td>Rp" . number_format($pegawai->hitungGaji(), 0, ',', '.') . "</td>";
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

<table border="1" cellpadding="8" cellspacing="0">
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
            $laporan->tampilkan($pgw);
        }
        ?>
    </tbody>
</table>