<?php

require_once "Tiket.php";

class TiketReguler extends Tiket {
    protected $tipeAudio;
    protected $lokasiBaris;

    public function __construct($data) {
        parent::__construct($data);

        $this->setTipeAudio($data['tipe_audio']);
        $this->setLokasiBaris($data['lokasi_baris']);
    }

    public function setTipeAudio($tipeAudio) {
        $this->tipeAudio = $tipeAudio;
    }

    public function setLokasiBaris($lokasiBaris) {
        $this->lokasiBaris = $lokasiBaris;
    }

    public function getTipeAudio() {
        return $this->tipeAudio;
    }

    public function getLokasiBaris() {
        return $this->lokasiBaris;
    }

    // Overriding method hitungTotalHarga()
    public function hitungTotalHarga() {
        return $this->jumlah_kursi * $this->hargaDasarTiket;
    }

    public function tampilkanInfoFasilitas() {
        echo "Tipe Audio: " . $this->getTipeAudio() . "<br>";
        echo "Lokasi Baris: " . $this->getLokasiBaris() . "<br>";
    }
}

?>