<x-app-layout>
    <x-slot name="header">
        <div style="display: flex; justify-content: space-between; align-items: center;">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Daftar Gaji Karyawan</h2>
            <a href="{{ route('gaji.create') }}"
                style="background-color: #10B981; color: white; padding: 8px 15px; border-radius: 5px; text-decoration: none; font-size: 14px;">+
                Input Gaji</a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">

                @if (session('sukses'))
                    <div
                        style="background-color: #D1E7DD; color: #0F5132; padding: 10px; border-radius: 5px; margin-bottom: 15px;">
                        {{ session('sukses') }}
                    </div>
                @endif

                <table style="width: 100%; border-collapse: collapse; margin-top: 10px;">
                    <thead>
                        <th style="padding: 10px; border-bottom: 2px solid #E5E7EB; background-color: #EEF2F6;">Gaji
                            Bersih</th>
                        <th style="padding: 10px; border-bottom: 2px solid #E5E7EB;">Aksi</th> ```
                        <tr style="background-color: #F3F4F6; text-align: left;">
                            <th style="padding: 10px; border-bottom: 2px solid #E5E7EB;">Nama Karyawan</th>
                            <th style="padding: 10px; border-bottom: 2px solid #E5E7EB;">Bulan</th>
                            <th style="padding: 10px; border-bottom: 2px solid #E5E7EB;">Gaji Pokok</th>
                            <th style="padding: 10px; border-bottom: 2px solid #E5E7EB;">Tunjangan</th>
                            <th style="padding: 10px; border-bottom: 2px solid #E5E7EB;">Potongan</th>
                            <th style="padding: 10px; border-bottom: 2px solid #E5E7EB; background-color: #EEF2F6;">Gaji
                                Bersih</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($semuaGaji as $g)
                            <tr>
                                <td style="padding: 10px; border-bottom: 1px solid #E5E7EB;">{{ $g->user->name }}</td>
                                <td style="padding: 10px; border-bottom: 1px solid #E5E7EB;">{{ $g->bulan }}</td>
                                <td style="padding: 10px; border-bottom: 1px solid #E5E7EB;">Rp
                                    {{ number_format($g->gaji_pokok, 0, ',', '.') }}</td>
                                <td style="padding: 10px; border-bottom: 1px solid #E5E7EB;">Rp
                                    {{ number_format($g->tunjangan, 0, ',', '.') }}</td>
                                <td style="padding: 10px; border-bottom: 1px solid #E5E7EB;">Rp
                                    {{ number_format($g->potongan, 0, ',', '.') }}</td>
                                <td
                                    style="padding: 10px; border-bottom: 1px solid #E5E7EB; font-weight: bold; background-color: #F9FAFB;">
                                    Rp {{ number_format($g->gaji_bersih, 0, ',', '.') }}</td>
                            </tr>
                            <td
                                style="padding: 10px; border-bottom: 1px solid #E5E7EB; font-weight: bold; background-color: #F9FAFB;">
                                Rp {{ number_format($g->gaji_bersih, 0, ',', '.') }}</td>

                            <td style="padding: 10px; border-bottom: 1px solid #E5E7EB; display: flex; gap: 10px;">
                                <a href="{{ route('gaji.edit', $g->id) }}"
                                    style="background-color: #3B82F6; color: white; padding: 5px 10px; border-radius: 3px; text-decoration: none; font-size: 12px;">Edit</a>

                                <form action="{{ route('gaji.destroy', $g->id) }}" method="POST"
                                    onsubmit="return confirm('Yakin ingin menghapus data gaji ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                        style="background-color: #EF4444; color: white; padding: 5px 10px; border-radius: 3px; border: none; font-size: 12px; cursor: pointer;">Hapus</button>
                                </form>
                            </td>
                        @empty
                            <tr>
                                <td colspan="6" style="padding: 20px; text-align: center; color: #6B7280;">Belum ada
                                    data gaji.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

            </div>
        </div>
    </div>
</x-app-layout>
