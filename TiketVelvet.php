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

    // Setter
    public function setBantalSelimutPack($bantalSelimutPack) {
        $this->bantalSelimutPack = $bantalSelimutPack;
    }

    public function setLayananButler($layananButler) {
        $this->layananButler = $layananButler;
    }

    // Getter
    public function getBantalSelimutPack() {
        return $this->bantalSelimutPack;
    }

    public function getLayananButler() {
        return $this->layananButler;
    }

    // Implementasi method abstract
    public function hitungTotalHarga() {
        return $this->jumlah_kursi * $this->hargaDasarTiket;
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