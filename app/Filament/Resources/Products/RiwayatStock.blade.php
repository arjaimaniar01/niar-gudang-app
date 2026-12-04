<div class="space-y-4">

    <div class="rounded-xl bg-gray-50 dark:bg-gray-800 p-4">
        <div class="text-sm text-gray-500">
            Stok Saat Ini
        </div>

        <div class="text-2xl font-bold">
            {{ number_format($stok) }}
        </div>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">

            <thead>
                <tr class="border-b">
                    <th class="p-2">Tanggal</th>
                    <th class="p-2">Kode</th>
                    <th class="p-2">Tipe</th>
                    <th class="p-2">Masuk</th>
                    <th class="p-2">Keluar</th>
                    <th class="p-2">Sisa Stok</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($riwayat as $item)
                    <tr class="border-b">
                        <td class="p-2">
                            {{ \Carbon\Carbon::parse($item->created_at)->format('d/m/Y') }}
                        </td>

                        <td class="p-2">
                            {{ $item->kode_transaksi }}
                        </td>

                        <td class="p-2">
                            {{ $item->tipe }}
                        </td>

                        <td class="p-2 text-green-600">
                            {{ $item->jumlah ?: '-' }}
                        </td>

                        <td class="p-2 text-red-600">
                            {{ $item->jumlah_keluar ?: '-' }}
                        </td>

                        <td class="p-2 font-semibold">
                            {{ number_format($item->stok_akhir) }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="p-4 text-center">
                            Belum ada riwayat transaksi.
                        </td>
                    </tr>
                @endforelse
            </tbody>

        </table>
    </div>
