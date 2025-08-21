<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Transaksi;

class Laporan extends Component
{
    public function render()
    {
        $semuaTransaksi = Transaksi::with('pelanggan')->where('status', 'selesai')->get();
        return view('livewire.laporan')->with([
            'semuaTransaksi' => $semuaTransaksi
        ]);
    }
}
