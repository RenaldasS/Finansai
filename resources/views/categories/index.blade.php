<x-app-layout>
    <h1 class="text-2xl font-bold mb-4">Kategorijos</h1>

    <a href="{{ route('categories.create') }}" 
       class="bg-blue-600 text-white px-4 py-2 rounded">
        + Nauja kategorija
    </a>

    <table class="w-full mt-4 border">
        <tr class="border-b bg-gray-100">
            <th class="p-2">Pavadinimas</th>
            <th class="p-2">Tipas</th>
            <th class="p-2">Veiksmai</th>
        </tr>

        @foreach ($categories as $c)
        <tr class="border-b">
            <td class="p-2">{{ $c->name }}</td>

            <td class="p-2">
                @if($c->type == 'income')
                    Pajamos
                @else
                    Išlaidos
                @endif
            </td>

            <td class="p-2 flex gap-4">

                <a href="{{ route('categories.edit', $c->id) }}" 
                   class="text-yellow-600 hover:underline">
                    Redaguoti
                </a>

                <form action="{{ route('categories.destroy', $c->id) }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button class="text-red-600 hover:underline"
                        onclick="return confirm('Ar tikrai ištrinti?')">
                        Trinti
                    </button>
                </form>

            </td>
        </tr>
        @endforeach
    </table>
</x-app-layout>
