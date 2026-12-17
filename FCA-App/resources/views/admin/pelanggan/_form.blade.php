@php
    $pelanggan ??= null;
@endphp

<div class="space-y-4">
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <x-form.input
            name="nama"
            label="Nama Lengkap"
            type="text"
            :value="old('nama', $pelanggan?->nama)"
            placeholder="Masukkan nama pelanggan"
            maxlength="150"
            required
            autofocus
        />

        <x-form.input
            name="no_hp"
            label="No. HP (WhatsApp)"
            type="text"
            inputmode="tel"
            :value="old('no_hp', $pelanggan?->no_hp)"
            placeholder="08xxxxxxxxxx"
            hint="Format nomor Indonesia (contoh: 081234567890)."
            required
        />
    </div>

    <x-form.textarea
        name="alamat"
        label="Alamat"
        :value="old('alamat', $pelanggan?->alamat ?? '')"
        placeholder="Alamat lengkap pelanggan (RT/RW, dusun)"
        maxlength="500"
        rows="3"
        required
    />

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <x-form.select name="id_paket" label="Paket Internet" required>
            @if (! $pelanggan)
                <option value="" disabled @selected(! old('id_paket'))>-- Pilih Paket --</option>
            @endif
            @foreach ($pakets as $paket)
                <option value="{{ $paket->id }}" @selected(old('id_paket', $pelanggan?->id_paket) == $paket->id)>
                    {{ $paket->nama_paket }} ({{ $paket->kecepatan_mbps }} Mbps) &mdash; Rp{{ number_format($paket->tarif_standar, 0, ',', '.') }}
                </option>
            @endforeach
        </x-form.select>

        <x-form.input
            name="tarif_khusus"
            label="Tarif Khusus (Rp)"
            type="number"
            :value="old('tarif_khusus', $pelanggan?->tarif_khusus)"
            placeholder="Kosongkan jika ikut tarif standar"
            min="1000"
            hint="Opsional. Isi hanya jika pelanggan memiliki tarif khusus."
        />
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <x-form.select name="siklus_tagihan" label="Siklus Tagihan" required>
            <option value="5" @selected(old('siklus_tagihan', $pelanggan?->siklus_tagihan) == 5)>Tanggal 5</option>
            <option value="21" @selected(old('siklus_tagihan', $pelanggan?->siklus_tagihan) == 21)>Tanggal 21</option>
        </x-form.select>

        <x-form.select name="status" label="Status Berlangganan" required>
            <option value="aktif" @selected(old('status', $pelanggan?->status ?? 'aktif') === 'aktif')>Aktif</option>
            <option value="nonaktif" @selected(old('status', $pelanggan?->status) === 'nonaktif')>Nonaktif</option>
        </x-form.select>
    </div>
</div>

<div class="pt-6 mt-6 border-t border-slate-100 flex items-center justify-end gap-3">
    <x-button :href="route('admin.pelanggan.index')" variant="secondary">
        Batal
    </x-button>
    <x-button type="submit">
        Simpan
    </x-button>
</div>
