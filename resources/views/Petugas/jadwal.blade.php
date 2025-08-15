@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto py-10 px-6">
    {{-- Card Utama --}}
    <div class="bg-white shadow-2xl rounded-3xl overflow-hidden border border-gray-300 transform hover:scale-[1.01] transition duration-300 ease-in-out">
        
        {{-- Header Card --}}
        <div class="bg-gradient-to-r from-green-700 to-green-900 px-8 py-6 flex justify-between items-center shadow-lg">
            <h3 class="text-3xl font-extrabold text-white flex items-center gap-4 tracking-wide">
                <i class="bi bi-calendar-week text-4xl"></i> Jadwal Pengelolaan Sampah
            </h3>
            <span class="bg-white text-green-800 text-lg font-bold px-5 py-2 rounded-full shadow-md">
                {{ now()->format('d M Y') }}
            </span>
        </div>

        {{-- Body Card --}}
        <div class="p-8 bg-gradient-to-b from-green-50 to-white">
            @if($jadwal->count())
                <div class="overflow-x-auto rounded-xl shadow-lg border border-gray-300">
                    <table class="w-full text-center border-collapse text-lg">
                        <thead>
                            <tr class="bg-gradient-to-r from-emerald-600 to-green-700 text-white uppercase tracking-wider">
                                <th class="px-6 py-4">No</th>
                                <th class="px-6 py-4"><i class="bi bi-person-badge"></i> Petugas</th>
                                <th class="px-6 py-4"><i class="bi bi-calendar-event"></i> Tanggal</th>
                                <th class="px-6 py-4"><i class="bi bi-geo-alt"></i> Lokasi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 bg-white text-gray-800">
                            @foreach($jadwal as $index => $item)
                                <tr class="hover:bg-green-100 hover:scale-[1.01] transition duration-200 ease-in-out text-lg">
                                    <td class="px-6 py-4 font-bold">{{ $index + 1 }}</td>
                                    <td class="px-6 py-4 font-semibold">{{ $item->petugas->nama ?? '-' }}</td>
                                    <td class="px-6 py-4">
                                        {{ \Carbon\Carbon::parse($item->tanggal)->format('d M Y') }}
                                    </td>
                                    <td class="px-6 py-4 font-bold text-green-700">
                                        {{ $item->lokasi }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="bg-yellow-100 border-l-6 border-yellow-500 text-yellow-900 p-6 text-xl rounded-lg flex items-center gap-4 shadow-md">
                    <i class="bi bi-exclamation-triangle-fill text-yellow-600 text-3xl"></i> 
                    Tidak ada jadwal tersedia
                </div>
            @endif

            {{-- Tombol Kembali --}}
            <div class="mt-6">
                <a href="{{ url()->previous() }}" 
                   class="inline-flex items-center px-6 py-3 bg-gray-600 text-white text-lg font-semibold rounded-xl shadow-lg hover:bg-gray-800 hover:scale-[1.02] transition duration-300 ease-in-out">
                    <i class="bi bi-arrow-left-circle-fill mr-2 text-2xl"></i> Kembali
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
