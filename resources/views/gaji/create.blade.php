<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Input Gaji Baru</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">

                <form action="{{ route('gaji.store') }}" method="POST">
                    @csrf

                    <div style="margin-bottom: 15px;">
                        <label style="display:block; font-weight:bold;">Pilih Karyawan:</label>
                        <select name="user_id" required style="width: 100%; border-radius: 5px; border: 1px solid #ccc;">
                            @foreach ($karyawan as $k)
                                <option value="{{ $k->id }}">{{ $k->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div style="margin-bottom: 15px;">
                        <label style="display:block; font-weight:bold;">Bulan & Tahun:</label>
                        <input type="text" name="bulan" placeholder="Contoh: Mei 2026" required
                            style="width: 100%; border-radius: 5px; border: 1px solid #ccc;">
                    </div>

                    <div style="margin-bottom: 15px;">
                        <label style="display:block; font-weight:bold;">Gaji Pokok (Rp):</label>
                        <input type="number" name="gaji_pokok" required
                            style="width: 100%; border-radius: 5px; border: 1px solid #ccc;">
                    </div>

                    <div style="margin-bottom: 15px;">
                        <label style="display:block; font-weight:bold;">Tunjangan (Rp):</label>
                        <input type="number" name="tunjangan" value="0" required
                            style="width: 100%; border-radius: 5px; border: 1px solid #ccc;">
                    </div>

                    <div style="margin-bottom: 15px;">
                        <label style="display:block; font-weight:bold;">Potongan (Rp):</label>
                        <input type="number" name="potongan" value="0" required
                            style="width: 100%; border-radius: 5px; border: 1px solid #ccc;">
                    </div>

                    <button type="submit"
                        style="background-color: #4F46E5; color: white; padding: 10px 20px; border-radius: 5px; border: none; cursor: pointer;">
                        Hitung & Simpan Gaji
                    </button>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>
