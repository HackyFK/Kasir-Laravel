<div>
    @if (session()->has('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

@if (session()->has('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif


    <div class="container mt-2">
    <div class="row mb-2">
        <div class="col-12">
            @if(!$transaksiAktif)
            <button class="btn btn-success" wire:click='transaksiBaru'>Transaksi Baru</button>
            @else
            <button class="btn btn-danger" wire:click='batalTransaksi'>Batalkan Transaksi</button>
            @endif
            <button class="btn btn-info" wire:loading>Loading ...</button>
        </div>
    </div>

    @if($transaksiAktif)
    <div class="row">
        <!-- Kiri: Kolom 8 -->
        <div class="col-8">
            <div class="card border-success">
                <div class="card-body">

                    <h4 class="card-title">No Invoice : {{ $transaksiAktif->kode }}</h4>
                    <input type="text" class="form-control" placeholder="No Invoice" wire:model.live='kode'>
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Kode Barang</th>
                                <th>Nama Barang</th>
                                <th>Harga</th>
                                <th>Qty</th>
                                <th>Subtotal</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($semuaProduk as $produk)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $produk->produk->kode }}</td>
                                    <td>{{ $produk->produk->nama }}</td>
                                    <td>{{ number_format($produk->produk->harga, 2, '.', ',') }}</td>
                                    <td><input type="number" class="form-control" wire:model.live='jumlahInput.{{ $produk->id }}' wire:change='updateJumlah({{ $produk->id }})'></td>
                                    <td>{{ number_format($produk->produk->harga * $produk->jumlah, 2, '.', ',') }}
                                    </td>
                                    <td>
                                        <button class="btn btn-danger" wire:click='hapusProduk({{ $produk->id }})'>HAPUS</button>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Total Biaya -->
        <div class="col-4">
            <div class="card border-success">
                <div class="card-body">
                    <h4 class="card-title">Total Biaya</h4>
                    <div class="d-flex justify-content-between">
                        <span>Rp.</span>
                        <span>{{ number_format($totalSemuaBelanja, 2, '.', ',') }}</span>
                    </div>
                </div>
            </div>

            <!-- Data Pelanggan -->
        <div class="card border-success mt-2">
            <div class="card-body">
                <h4 class="card-title">Data Pelanggan</h4>
                <input type="text" class="form-control mb-2" placeholder="Nama Pelanggan" wire:model.live='namaPelanggan'>
                <input type="text" class="form-control mb-2" placeholder="Alamat" wire:model.live='alamat'>
                <input type="text" class="form-control mb-2" placeholder="Nomor Telepon" wire:model.live='nomorTelepon'>
            </div>
        </div>

            <!-- Bayar -->
            <div class="card border-success mt-2">
                <div class="card-body">
                    <h4 class="card-title">Bayar</h4>
                    <input type="number" class="form-control" placeholder="Bayar" wire:model.live='bayar'>
                </div>
            </div>

            <!-- Kembalian -->
            <div class="card border-success mt-2">
                <div class="card-body">
                    <h4 class="card-title">Kembalian</h4>
                    <div class="d-flex justify-content-between">
                        <span>Rp.</span>
                        <span>{{ number_format($kembalian, 2, '.', ',') }}</span>
                    </div>
                </div>
            </div>
            @if ($bayar)
                @if ($kembalian < 0)
                    <div class="alert alert-danger mt-2" role="alert">
                        Uang Kurang
                    </div>
                @elseif ($kembalian >=0)
                    <button class="btn btn-success mt-2 w-100" wire:click='transaksiSelesai'>BAYAR</button>
                @endif
            @endif
        </div>
    </div>
    @endif
</div>

</div>
