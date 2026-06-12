<?php

require_once "Tiket.php";

class TiketIMAX extends Tiket {
    protected $kacamata3dId;
    protected $efekGerakFitur;

    public function __construct($data) {
        parent::__construct($data);

        $this->setKacamata3dId($data['kacamata_3d_id']);
        $this->setEfekGerakFitur($data['efek_gerak_fitur']);
    }

    // Setter
    public function setKacamata3dId($kacamata3dId) {
        $this->kacamata3dId = $kacamata3dId;
    }

    public function setEfekGerakFitur($efekGerakFitur) {
        $this->efekGerakFitur = $efekGerakFitur;
    }

    // Getter
    public function getKacamata3dId() {
        return $this->kacamata3dId;
    }

    public function getEfekGerakFitur() {
        return $this->efekGerakFitur;
    }

    // Implementasi method abstract
    public function hitungTotalHarga() {
        return $this->jumlah_kursi * $this->hargaDasarTiket;
    }

    public function tampilkanInfoFasilitas() {
        echo "ID Kacamata 3D: " . $this->getKacamata3dId() . "<br>";

        if ($this->getEfekGerakFitur() == 1) {
            echo "Efek Gerak Fitur: Tersedia<br>";
        } else {
            echo "Efek Gerak Fitur: Tidak Tersedia<br>";
        }
    }
}

?>