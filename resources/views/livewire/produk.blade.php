<div>

    <div class="container">
        <div class="row my-2">
            <div class="col-12">
                <button wire:click="pilihMenu('lihat')" class="btn {{ $pilihanMenu=='lihat' ? 'btn-success' : 'btn-outline-success'}}">
                    Semua Produk
                </button>
                <button wire:click="pilihMenu('tambah')" class="btn {{ $pilihanMenu=='tambah' ? 'btn-success' : 'btn-outline-success'}}">
                    Tambah Produk
                </button>
                <button wire:click="pilihMenu('excel')" class="btn {{ $pilihanMenu=='excel' ? 'btn-success' : 'btn-outline-success'}}">
                    Import Produk
                </button>
                <button wire:loading class="btn btn-info">
                    Loading . . .
                </button>

            </div>
        </div>

        <div class="row">
            <div class="col-12">
                @if($pilihanMenu=='lihat')
                    <div class="card border-success">
                        <div class="card-header">
                            Semua Produk
                        </div>
                        <div class="card-body">
                            <div class="mb-3 d-flex" style="gap: 10px;">
                                <input type="text" wire:model.live="cari" class="form-control" placeholder="Cari nama atau kode produk...">
                            </div>


                            <table class="table table-bordered">
                                <thead>
                                    <th>No</th>
                                    <th>Kode</th>
                                    <th>Nama</th>
                                    <th>Harga</th>
                                    <th>Stok</th>
                                    @if(Auth::user() && Auth::user()->role == 'admin')
                                    <th>Data</th>
                                    @endif
                                </thead>
                                <tbody>
                                    @foreach ($semuaProduk as $produk)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $produk->kode }}</td>
                                        <td>{{ $produk->nama }}</td>
                                        <td>{{ $produk->harga }}</td>
                                        <td>{{ $produk->stok }}</td>
                                        @if(Auth::user() && Auth::user()->role == 'admin')
                                        <td>
                                            <button wire:click="pilihEdit({{ $produk->id }})" class="btn {{ $pilihanMenu=='edit' ? 'btn-success' : 'btn-outline-success'}}">
                                                Edit Produk
                                            </button>
                                            <button wire:click="pilihHapus({{ $produk->id }})" class="btn {{ $pilihanMenu=='hapus' ? 'btn-danger' : 'btn-outline-danger'}}">
                                                Hapus Produk
                                            </button>
                                        </td>
                                        @endif
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                @elseif($pilihanMenu=='tambah')
                    <div class="card border-success">
                        <div class="card-header">
                            Tambah Produk
                        </div>
                        <div class="card-body">
                            <form wire:submit='simpan'>
                                <label>Nama</label>
                                <input type="text" class="form-control" wire:model='nama'>
                                @error('nama')
                                <span class="text-danger">{{ $message }}</span>
                                @enderror
                            <br/>
                                <label>Kode / Barcode</label>
                                <input type="text" class="form-control" wire:model='kode'>
                                @error('kode')
                                <span class="text-danger">{{ $message }}</span>
                                @enderror
                            <br/>
                                <label>Harga</label>
                                <input type="number" class="form-control" wire:model='harga'>
                                @error('harga')
                                <span class="text-danger">{{ $message }}</span>
                                @enderror
                            <br/>
                                <label>Stok</label>
                                <input type="number" class="form-control" wire:model='stok'>
                                @error('stok')
                                <span class="text-danger">{{ $message }}</span>
                                @enderror
                            <br/>
                                <button type="submit" class="btn btn-success mt-3">SIMPAN</button>
                            </form>
                        </div>
                    </div>
                @elseif ($pilihanMenu=='edit')
                    <div class="card border-success">
                        <div class="card-header">
                            Edit Produk
                        </div>
                        <div class="card-body">
                            <form wire:submit='simpanEdit'>
                                <label>Nama</label>
                                <input type="text" class="form-control" wire:model='nama'>
                                @error('nama')
                                <span class="text-danger">{{ $message }}</span>
                                @enderror
                            <br/>
                                <label>Kode / Barcode</label>
                                <input type="text" class="form-control" wire:model='kode'>
                                @error('kode')
                                <span class="text-danger">{{ $message }}</span>
                                @enderror
                            <br/>
                                <label>Harga</label>
                                <input type="number" class="form-control" wire:model='harga'>
                                @error('harga')
                                <span class="text-danger">{{ $message }}</span>
                                @enderror
                            <br/>
                                <label>Stok</label>
                                <input type="number" class="form-control" wire:model='stok'>
                                @error('stok')
                                <span class="text-danger">{{ $message }}</span>
                                @enderror
                            <br/>
                                <button type="submit" class="btn btn-success mt-3">SIMPAN</button>
                            </form>
                        </div>
                    </div>
                @elseif ($pilihanMenu=='hapus')
                    <div class="card border-danger">
                        <div class="card-header bg-danger text-white">
                            Hapus Produk
                        </div>
                        <div class="card-body">
                            Anda yakin akan menghapus Produk ini ?
                            <p>Nama : {{ $produkTerpilih->nama }}</p>
                            <p>Kode : {{ $produkTerpilih->kode }}</p>
                            <button class="btn btn-danger" wire:click='hapus'>HAPUS</button>
                            <button class="btn btn-secondary" wire:click='batal'>BATAL</button>
                        </div>
                    </div>
                @elseif ($pilihanMenu=='excel')
                    <div class="card border-success">
                        <div class="card-header bg-success text-white">
                            Import Produk
                        </div>
                        <div class="card-body">
                            <form wire:submit='imporExcel'>
                                <input type="file" class="form-control" wire:model='fileExcel'>
                                <br/>
                                <button class="btn btn-success" type="submit">KIRIM</button>
                            </form>
                        </div>
                    </div>
                @endif
            </div>
        </div>

    </div>


</div>
