<?php

require_once "Tiket.php";

class TiketVelvet extends Tiket {
    protected $bantalSelimutPack;
    protected $layananButler;

    public function __construct($data) {
        parent::__construct($data);

        $this->setBantalSelimutPack($data['bantal_selimut_pack']);
        $this->setLayananButler($data['layanan_butler']);
    }

    public function setBantalSelimutPack($bantalSelimutPack) {
        $this->bantalSelimutPack = $bantalSelimutPack;
    }

    public function setLayananButler($layananButler) {
        $this->layananButler = $layananButler;
    }

    public function getBantalSelimutPack() {
        return $this->bantalSelimutPack;
    }

    public function getLayananButler() {
        return $this->layananButler;
    }

    // Overriding method hitungTotalHarga()
    public function hitungTotalHarga() {
        return ($this->jumlah_kursi * $this->hargaDasarTiket) * 1.50;
    }

    public function tampilkanInfoFasilitas() {
        echo "Bantal Selimut Pack: " . $this->getBantalSelimutPack() . "<br>";

        if ($this->getLayananButler() == 1) {
            echo "Layanan Butler: Tersedia<br>";
        } else {
            echo "Layanan Butler: Tidak Tersedia<br>";
        }
    }
}

?>