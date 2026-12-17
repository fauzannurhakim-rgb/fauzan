<?php

use App\Models\ProdukKopi;
use App\Models\VarianProduk;
use Flux\Flux;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Locked;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

new #[Title('Varian Produk')] class extends Component {
    use WithPagination;

    public string $cari = '';

    #[Locked]
    public ?int $editId = null;

    public string $id_produk = '';
    public string $jenis_varian = '';
    public string $jenis_ukuran = '';
    public string $harga = '';
    public string $stok = '0';

    public function updatedCari(): void
    {
        $this->resetPage();
    }

    #[Computed]
    public function produkList()
    {
        return ProdukKopi::orderBy('nama_produk')->get();
    }

    #[Computed]
    public function varianList()
    {
        return VarianProduk::with('produk')
            ->when($this->cari, function ($q) {
                $q->where(function ($q) {
                    $q->where('jenis_varian', 'like', "%{$this->cari}%")
                      ->orWhere('jenis_ukuran', 'like', "%{$this->cari}%");
                });
            })
            ->latest('varian_id')
            ->paginate(10);
    }

    protected function rules(): array
    {
        return [
            'id_produk'    => ['required', 'exists:produk_kopi,id_produk'],
            'jenis_varian' => ['required', 'string', 'max:100'],
            'jenis_ukuran' => ['required', 'string', 'max:50'],
            'harga'        => ['required', 'integer', 'min:0'],
            'stok'         => ['required', 'integer', 'min:0'],
        ];
    }

    public function tambah(): void
    {
        $this->resetForm();
        Flux::modal('form-varian')->show();
    }

    public function edit(int $id): void
    {
        $v = VarianProduk::findOrFail($id);

        $this->editId       = $v->varian_id;
        $this->id_produk    = (string) $v->id_produk;
        $this->jenis_varian = $v->jenis_varian;
        $this->jenis_ukuran = $v->jenis_ukuran;
        $this->harga        = (string) $v->harga;
        $this->stok         = (string) $v->stok;

        Flux::modal('form-varian')->show();
    }

    public function simpan(): void
    {
        $data = $this->validate();

        if ($this->editId) {
            VarianProduk::findOrFail($this->editId)->update($data);
        } else {
            VarianProduk::create($data);
        }

        Flux::modal('form-varian')->close();
        $this->resetForm();
    }

    public function hapus(int $id): void
    {
        VarianProduk::findOrFail($id)->delete();
    }

    protected function resetForm(): void
    {
        $this->reset(['editId', 'id_produk', 'jenis_varian', 'jenis_ukuran', 'harga']);
        $this->stok = '0';
        $this->resetValidation();
    }
}; ?>

<div class="p-6 space-y-4">
    <div class="flex items-center justify-between gap-4">
        <flux:heading size="xl">Varian Produk</flux:heading>
        <flux:button variant="primary" icon="plus" wire:click="tambah">Tambah Varian</flux:button>
    </div>

    <flux:input wire:model.live.debounce.300ms="cari" placeholder="Cari jenis varian atau ukuran..." icon="magnifying-glass" />

    <flux:table :paginate="$this->varianList">
        <flux:table.columns>
            <flux:table.column>ID</flux:table.column>
            <flux:table.column>Produk</flux:table.column>
            <flux:table.column>Jenis Varian</flux:table.column>
            <flux:table.column>Ukuran</flux:table.column>
            <flux:table.column>Harga</flux:table.column>
            <flux:table.column>Stok</flux:table.column>
            <flux:table.column>Aksi</flux:table.column>
        </flux:table.columns>

        <flux:table.rows>
            @forelse ($this->varianList as $v)
                <flux:table.row :key="$v->varian_id">
                    <flux:table.cell>{{ $v->varian_id }}</flux:table.cell>
                    <flux:table.cell>{{ $v->produk->nama_produk ?? '-' }}</flux:table.cell>
                    <flux:table.cell>{{ $v->jenis_varian }}</flux:table.cell>
                    <flux:table.cell>{{ $v->jenis_ukuran }}</flux:table.cell>
                    <flux:table.cell>Rp {{ number_format($v->harga, 0, ',', '.') }}</flux:table.cell>
                    <flux:table.cell>{{ $v->stok }}</flux:table.cell>
                    <flux:table.cell>
                        <flux:button size="sm" wire:click="edit({{ $v->varian_id }})">Edit</flux:button>
                        <flux:button size="sm" variant="danger"
                            wire:click="hapus({{ $v->varian_id }})"
                            wire:confirm="Hapus varian ini?">Hapus</flux:button>
                    </flux:table.cell>
                </flux:table.row>
            @empty
                <flux:table.row>
                    <flux:table.cell colspan="7">Belum ada data varian.</flux:table.cell>
                </flux:table.row>
            @endforelse
        </flux:table.rows>
    </flux:table>

    <flux:modal name="form-varian" class="md:w-96">
        <form wire:submit="simpan" class="space-y-4">
            <flux:heading size="lg">{{ $editId ? 'Edit Varian' : 'Tambah Varian' }}</flux:heading>

            <flux:select wire:model="id_produk" label="Produk" placeholder="Pilih produk...">
                @foreach ($this->produkList as $p)
                    <flux:select.option value="{{ $p->id_produk }}">{{ $p->nama_produk }}</flux:select.option>
                @endforeach
            </flux:select>

            <flux:input wire:model="jenis_varian" label="Jenis Varian" placeholder="Hot / Ice" />
            <flux:input wire:model="jenis_ukuran" label="Jenis Ukuran" placeholder="Regular / Large" />
            <flux:input wire:model="harga" label="Harga" type="number" min="0" />
            <flux:input wire:model="stok" label="Stok" type="number" min="0" />

            <div class="flex justify-end gap-2">
                <flux:modal.close><flux:button>Batal</flux:button></flux:modal.close>
                <flux:button type="submit" variant="primary">Simpan</flux:button>
            </div>
        </form>
    </flux:modal>
</div>