<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Finansų valdymas') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                
                {{-- Finansų suvestinė --}}
                <div class="mb-6 p-4 bg-gray-50 rounded-xl border border-gray-200 grid grid-cols-3 gap-4 text-center">
                    <div class="p-2">
                        <span class="block text-sm text-gray-500 uppercase font-semibold">Pajamos</span>
                        <span class="text-xl font-bold text-green-600">{{ number_format($totalIncome, 2) }} €</span>
                    </div>
                    <div class="p-2">
                        <span class="block text-sm text-gray-500 uppercase font-semibold">Išlaidos</span>
                        <span class="text-xl font-bold text-sm text-red-600">{{ number_format($totalExpense, 2) }} €</span>
                    </div>
                    <div class="p-2">
                        <span class="block text-sm text-gray-500 uppercase font-semibold">Likutis</span>
                        <span class="text-xl font-bold {{ $balance >= 0 ? 'text-green-600' : 'text-red-600' }}">
                            {{ number_format($balance, 2) }} €
                        </span>
                    </div>
                </div>

               <div class="flex justify-between items-center mb-4">
    <h1 class="text-2xl font-bold text-gray-800">Finansų įrašai</h1>
    <div class="flex gap-2">
        <!-- Žalias PDF mygtukas -->
        <a href="{{ route('finances.pdf') }}" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg font-medium transition flex items-center">
            Atsisiųsti PDF
        </a>
        <!-- Mėlynas mygtukas -->
        <a href="{{ route('finances.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg font-medium transition">
            + Naujas įrašas
        </a>
    </div>
</div>

                <div class="overflow-x-auto">
                    <table class="w-full mt-4 border border-gray-200 rounded-lg overflow-hidden">
                        <thead>
                            <tr class="border-b bg-gray-50 text-left text-gray-600 font-semibold text-sm">
                                <th class="p-3">Tipas</th>
                                <th class="p-3">Kategorija</th>
                                <th class="p-3">Suma</th>
                                <th class="p-3">Data</th>
                                <th class="p-3 text-center">Veiksmai</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($finances as $f)
                            <tr class="border-b hover:bg-gray-50 transition">
                                <td class="p-3 capitalize">
                                    <span class="{{ $f->type == 'income' ? 'text-green-600' : 'text-red-600' }} font-medium">
                                        {{ $f->type == 'income' ? 'Pajamos' : 'Išlaidos' }}
                                    </span>
                                </td>
                                <td class="p-3 text-gray-700">{{ $f->category->name ?? '-' }}</td>
                                <td class="p-3 font-semibold text-gray-900">{{ number_format($f->amount, 2) }} €</td>
                                <td class="p-3 text-gray-500">{{ $f->date }}</td>
                                <td class="p-3 text-center">
                                    <form action="{{ route('finances.destroy', $f) }}" method="POST" onsubmit="return confirm('Ar tikrai norite ištrinti?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="text-red-600 hover:text-red-800 font-medium hover:underline">Trinti</button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="p-8 text-center text-gray-500">
                                    Nėra jokių finansinių įrašų. Spauskite „Naujas įrašas“, kad pridėtumėte.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

            </div>
        </div>
    </div></x-app-layout>