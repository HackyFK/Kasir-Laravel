<?php

namespace App\Livewire;

use App\Models\DetailTransaksi;
use App\Models\Produk;
use App\Models\Transaksi as ModelsTransaksi;
use Livewire\Component;
use App\Models\Pelanggan;


class Transaksi extends Component
{
    public $kode, $total, $kembalian, $totalSemuaBelanja;
    public $bayar = 0;
    public $transaksiAktif;
    public $jumlahInput = [];
    public $namaPelanggan, $alamat, $nomorTelepon; //pelanggan
    public $pelangganId = null;
    public $pelanggans;
    public $riwayatPembelian = [];


public function mount()
{
    $this->pelanggans = Pelanggan::all();
}

public function updatedPelangganId($value)
{
    $pelanggan = Pelanggan::find($value);

    if ($pelanggan) {
        $this->namaPelanggan = $pelanggan->namaPelanggan;
        $this->alamat = $pelanggan->alamat ?? null;
        $this->nomorTelepon = $pelanggan->nomor_telepon ?? null;
    }
}

    public function updateJumlah($id)
{
    $detail = DetailTransaksi::find($id);
    if (!$detail) return;

    $produk = Produk::find($detail->produk_id);
    if (!$produk) return;

    $jumlahBaru = $this->jumlahInput[$id];
    $selisih = $jumlahBaru - $detail->jumlah;

    // Jika bertambah, cek stok
    if ($selisih > 0 && $produk->stok < $selisih) {
        session()->flash('error', 'Stok tidak mencukupi!');
        $this->jumlahInput[$id] = $detail->jumlah; // kembalikan jumlah semula
        return;
    }

    // Update stok
    $produk->stok -= $selisih;
    $produk->save();

    // Update jumlah di detail
    $detail->jumlah = $jumlahBaru;
    $detail->save();
}


    public function transaksiBaru()
    {
        $this->reset();
        $this->transaksiAktif = new ModelsTransaksi();
        $this->transaksiAktif->kode = 'INV/' . date('YmdHis');
        $this->transaksiAktif->total = 0;
        $this->transaksiAktif->status = 'pending';
        $this->transaksiAktif->save();
    }
    public function hapusProduk($id){
        $detail= DetailTransaksi::find($id);
        if($detail){
            $produk = Produk::find($detail->produk_id);
            $produk->stok += $detail->jumlah;
            $produk->save();
        }
        $detail->delete();
    }

    public function transaksiSelesai()
{

    // Validasi data pelanggan
    // $this->validate([
    //     'namaPelanggan' => 'required|string|max:255',
    // ]);

    $nama = $this->namaPelanggan ?: 'Pelanggan Tanpa Nama';


    // Simpan data pelanggan
    $pelanggan = Pelanggan::create([
        'namaPelanggan' => $nama,
        'alamat' => $this->alamat,
        'nomor_telepon' => $this->nomorTelepon,
    ]);

    // Simpan transaksi
    $this->transaksiAktif->total = $this->totalSemuaBelanja;
    $this->transaksiAktif->status = 'selesai';
    $this->transaksiAktif->pelanggan_id = $pelanggan->id;
    $this->transaksiAktif->save();

    $namaPelanggan = $pelanggan->namaPelanggan ?: 'Pelanggan Tanpa Nama';
    session()->flash('success', 'Transaksi berhasil. Nama : ' . $namaPelanggan);


    $this->reset();
}
    public function batalTransaksi()
    {
        if($this->transaksiAktif){
            $detailTransaksi = DetailTransaksi::where('transaksi_id', $this->transaksiAktif->id)->get();
            foreach ($detailTransaksi as $detail) {
                $produk = Produk::find($detail->produk_id);
                $produk->stok += $detail->jumlah;
                $produk->save();
                $detail->delete();
            }
            $this->transaksiAktif->delete();
        }
        $this->reset();
    }
    public function updatedKode(){
        $produk = Produk::where('kode', $this->kode)->first();
        if($produk && $produk->stok > 0){
            $detail = DetailTransaksi::firstOrNew([
                'transaksi_id' => $this->transaksiAktif->id,
                'produk_id' => $produk->id,
            ], [
                'jumlah' => 0,
            ]);
            $detail->jumlah += 1;
            $detail->save();
            $produk->stok -= 1;
            $produk->save();
            $this->reset('kode');
        }
    }
    public function updatedBayar()
    {
        if($this->bayar > 0){
            $this->kembalian = $this->bayar - $this->totalSemuaBelanja;
        }
    }
    public function render()
    {
        if ($this->transaksiAktif) {
            $semuaProduk = DetailTransaksi::where('transaksi_id', $this->transaksiAktif->id)->get();

            // Inisialisasi jumlahInput hanya jika belum ada
            foreach ($semuaProduk as $produk) {
                if (!isset($this->jumlahInput[$produk->id])) {
                    $this->jumlahInput[$produk->id] = $produk->jumlah;
                }
            }

            $this->totalSemuaBelanja = $semuaProduk->sum(function ($detail) {
                return $detail->produk->harga * $detail->jumlah;
            });
        } else {
            $semuaProduk = [];
        }

        return view('livewire.transaksi')->with([
            'semuaProduk' => $semuaProduk
        ]);
    }

}
