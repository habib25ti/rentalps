<?php

namespace App\Livewire;

use App\Livewire\Concerns\ChecksRole;
use App\Models\Playstation;
use App\Models\Transaksi;
use Database\Seeders\PlaystationSeeder;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithoutUrlPagination;
use Livewire\WithPagination;

class PlaystationComponent extends Component
{
    use WithPagination, WithoutUrlPagination, WithFileUploads, ChecksRole;
    protected $paginationTheme = 'bootstrap';
    public $addPage, $editPage = false;
    public $Type, $no_seri, $foto, $harga_sewa, $id, $fasilitas, $daftar_game;
    public function render()
    {
        if ($this->isKasir()) {
            $data['playstation'] = Playstation::paginate(10);
            $data['terisiSekarang'] = [];
        } else {
            // Pelanggan melihat semua unit; unit yang sedang dipakai tetap tampil
            // dengan status tidak tersedia dan tombol booking dinonaktifkan.
            $sekarang = now()->startOfMinute();
            $data['playstation'] = Playstation::orderBy('Type')->orderBy('no_seri')->paginate(9);
            $data['terisiSekarang'] = Transaksi::tumpang($sekarang, $sekarang->copy()->addMinute())
                ->pluck('playstation_id')
                ->all();
        }
        // Tipe berasal dari data default seeder, bukan input bebas kasir.
        $data['types'] = PlaystationSeeder::types();

        return view('livewire.playstation-component', $data);
    }
    /** Pelanggan: minta komponen booking membuka modal untuk unit ini. */
    public function bukaBooking($id): void
    {
        if (! $this->isPelanggan()) {
            return;
        }

        $this->dispatch('buka-booking', id: (int) $id);
    }

    public function create()
    {
        $this->hanyaKasir();
        $this->addPage = true;
    }
    public function store()
    {
        $this->hanyaKasir();
        // $this->reset();
        $this->validate([
            'Type' => ['required', Rule::in(PlaystationSeeder::types())],
            'no_seri' => 'required',
            'foto' => 'required|image',
            'harga_sewa' => 'required|integer|min:0',
            'fasilitas' => 'nullable|max:255',
            'daftar_game' => 'nullable|max:500',
        ], [
            'Type.required' => 'Type Tidak Boleh Kosong!',
            'Type.in' => 'Type Tidak Tersedia!',
            'no_seri.required' => 'Serial Number Tidak Boleh Kosong!',
            'harga_sewa.required' => 'Harga per Jam Tidak Boleh Kosong!',
            'harga_sewa.integer' => 'Harga per Jam harus berupa angka!',
            'harga_sewa.min' => 'Harga per Jam tidak boleh negatif!',
            'foto.required' => 'Foto Tidak Boleh Kosong!',
            'foto.image' => 'Foto harus sesuai format'
        ]);

        $this->foto->storeAs('public/playstation', $this->foto->hashName());
        Playstation::create([
            'user_id' => auth()->user()->id,
            'Type' => $this->Type,
            'no_seri' => $this->no_seri,
            'foto' => $this->foto->hashName(),
            'harga_sewa' => $this->harga_sewa,
            'fasilitas' => $this->fasilitas,
            'daftar_game' => $this->daftar_game,
        ]);
        $this->dispatch('lihat-playstation');
        session()->flash('success', 'Data Berhasil Di Simpan');
        $this->reset();
    }
    public function edit($id)
    {
        $this->hanyaKasir();
        $this->reset();
        $this->editPage = true;
        $this->id = $id;
        $playstation = Playstation::find($id);
        $this->Type = $playstation->Type;
        $this->no_seri = $playstation->no_seri;
        $this->harga_sewa = $playstation->harga_sewa;
        $this->fasilitas = $playstation->fasilitas;
        $this->daftar_game = $playstation->daftar_game;
    }
    public function update()
    {
        $this->hanyaKasir();

        // Kasir hanya mengubah harga sewa dan fasilitas; tipe/serial/game/foto
        // dari data default tidak boleh diubah lewat form ini.
        $this->validate([
            'harga_sewa' => 'required|integer|min:0',
            'fasilitas' => 'nullable|max:255',
        ], [
            'harga_sewa.required' => 'Harga per Jam Tidak Boleh Kosong!',
            'harga_sewa.integer' => 'Harga per Jam harus berupa angka!',
            'harga_sewa.min' => 'Harga per Jam tidak boleh negatif!',
        ]);

        $playstation = Playstation::findOrFail($this->id);
        $playstation->update([
            'harga_sewa' => $this->harga_sewa,
            'fasilitas' => $this->fasilitas,
        ]);

        session()->flash('success', 'Berhasil Data diubah');
        $this->reset();
    }
    public function destroy($id)
    {
        $this->hanyaKasir();
        $playstation = Playstation::findOrFail($id);

        if ($playstation->foto) {
            $path = 'playstation/' . $playstation->foto;
            if (Storage::disk('public')->exists($path)) {
                Storage::disk('public')->delete($path);
            }
        }

        $playstation->delete();
        session()->flash('success', 'Berhasil Dihapus');
        $this->reset();
    }
}
