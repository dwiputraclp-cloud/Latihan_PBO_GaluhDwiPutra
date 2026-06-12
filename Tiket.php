<?php

abstract class Tiket {
    protected $id_tiket;
    protected $nama_film;
    protected $jadwal_tayang;
    protected $jumlah_kursi;
    protected $hargaDasarTiket;

    public function __construct($data) {
        $this->setIdTiket($data['id_tiket']);
        $this->setNamaFilm($data['nama_film']);
        $this->setJadwalTayang($data['jadwal_tayang']);
        $this->setJumlahKursi($data['jumlah_kursi']);
        $this->setHargaDasarTiket($data['harga_dasar_tiket']);
    }

    // Method abstract
    abstract public function hitungTotalHarga();

    abstract public function tampilkanInfoFasilitas();

    // Setter
    public function setIdTiket($id_tiket) {
        $this->id_tiket = $id_tiket;
    }

    public function setNamaFilm($nama_film) {
        $this->nama_film = $nama_film;
    }

    public function setJadwalTayang($jadwal_tayang) {
        $this->jadwal_tayang = $jadwal_tayang;
    }

    public function setJumlahKursi($jumlah_kursi) {
        $this->jumlah_kursi = $jumlah_kursi;
    }

    public function setHargaDasarTiket($hargaDasarTiket) {
        $this->hargaDasarTiket = $hargaDasarTiket;
    }

    // Getter
    public function getIdTiket() {
        return $this->id_tiket;
    }

    public function getNamaFilm() {
        return $this->nama_film;
    }

    public function getJadwalTayang() {
        return $this->jadwal_tayang;
    }

    public function getJumlahKursi() {
        return $this->jumlah_kursi;
    }

    public function getHargaDasarTiket() {
        return $this->hargaDasarTiket;
    }

    public function tampilkanInfoTiket() {
        echo "ID Tiket: " . $this->getIdTiket() . "<br>";
        echo "Nama Film: " . $this->getNamaFilm() . "<br>";
        echo "Jadwal Tayang: " . $this->getJadwalTayang() . "<br>";
        echo "Jumlah Kursi: " . $this->getJumlahKursi() . "<br>";
        echo "Harga Dasar Tiket: Rp " . number_format($this->getHargaDasarTiket(), 0, ',', '.') . "<br>";
    }
}

?>