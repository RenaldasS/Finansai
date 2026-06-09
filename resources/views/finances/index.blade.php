<x-app-layout>

    {{-- Finansų suvestinė --}}
    <div class="mb-6 p-4 bg-gray-100 rounded shadow">
        <h2 class="text-xl font-bold mb-3">Finansų suvestinė</h2>

        <p><strong>Pajamos:</strong> {{ number_format($totalIncome, 2) }} €</p>
        <p><strong>Išlaidos:</strong> {{ number_format($totalExpense, 2) }} €</p>

        <p><strong>Likutis:</strong>
            <span class="{{ $balance >= 0 ? 'text-green-600' : 'text-red-600' }}">
                {{ number_format($balance, 2) }} €
            </span>
        </p>
    </div>

    <h1 class="text-2xl font-bold mb-4">Finansų įrašai</h1>

    <a href="{{ route('finances.create') }}" 
       class="bg-blue-600 text-white px-4 py-2 rounded">
        + Naujas įrašas
    </a>

    <table class="w-full mt-4 border">
        <tr class="border-b bg-gray-100">
            <th class="p-2">Tipas</th>
            <th class="p-2">Kategorija</th>
            <th class="p-2">Suma</th>
            <th class="p-2">Data</th>
            <th class="p-2">Veiksmai</th>
        </tr>

        @foreach ($finances as $f)
        <tr class="border-b">
            <td class="p-2">{{ $f->type }}</td>

            <td class="p-2">
                {{ $f->category->name ?? '-' }}
            </td>

            <td class="p-2">{{ $f->amount }} €</td>
            <td class="p-2">{{ $f->date }}</td>

            <td class="p-2">
                <form action="{{ route('finances.destroy', $f) }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button class="text-red-600 hover:underline">Trinti</button>
                </form>
            </td>
        </tr>
        @endforeach
    </table>

</x-app-layout>
