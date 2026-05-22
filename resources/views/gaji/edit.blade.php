<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Edit Data Gaji</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">

                <form action="{{ route('gaji.update', $gaji->id) }}" method="POST">
                    @csrf
                    @method('PUT') {{-- Wajib ada untuk proses update --}}

                    <div style="margin-bottom: 15px;">
                        <label style="display:block; font-weight:bold;">Pilih Karyawan:</label>
                        <select name="user_id" required style="width: 100%; border-radius: 5px; border: 1px solid #ccc;">
                            @foreach ($karyawan as $k)
                                <option value="{{ $k->id }}" {{ $gaji->user_id == $k->id ? 'selected' : '' }}>
                                    {{ $k->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div style="margin-bottom: 15px;">
                        <label style="display:block; font-weight:bold;">Bulan & Tahun:</label>
                        <input type="text" name="bulan" value="{{ $gaji->bulan }}" required
                            style="width: 100%; border-radius: 5px; border: 1px solid #ccc;">
                    </div>

                    <div style="margin-bottom: 15px;">
                        <label style="display:block; font-weight:bold;">Gaji Pokok (Rp):</label>
                        <input type="number" name="gaji_pokok" value="{{ $gaji->gaji_pokok }}" required
                            style="width: 100%; border-radius: 5px; border: 1px solid #ccc;">
                    </div>

                    <div style="margin-bottom: 15px;">
                        <label style="display:block; font-weight:bold;">Tunjangan (Rp):</label>
                        <input type="number" name="tunjangan" value="{{ $gaji->tunjangan }}" required
                            style="width: 100%; border-radius: 5px; border: 1px solid #ccc;">
                    </div>

                    <div style="margin-bottom: 15px;">
                        <label style="display:block; font-weight:bold;">Potongan (Rp):</label>
                        <input type="number" name="potongan" value="{{ $gaji->potongan }}" required
                            style="width: 100%; border-radius: 5px; border: 1px solid #ccc;">
                    </div>

                    <button type="submit"
                        style="background-color: #4F46E5; color: white; padding: 10px 20px; border-radius: 5px; border: none; cursor: pointer;">
                        Perbarui & Hitung Ulang
                    </button>
                    <a href="{{ route('gaji.index') }}"
                        style="margin-left: 10px; color: #6B7280; text-decoration: underline;">Batal</a>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>
