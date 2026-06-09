<x-app-layout>
    <h1 class="text-2xl font-bold mb-4">Redaguoti finansų įrašą</h1>

    <form action="{{ route('finances.update', $finance->id) }}" method="POST" class="max-w-lg">
        @csrf
        @method('PUT')

        <div class="mb-4">
            <label class="block mb-1">Tipas</label>
            <select name="type" class="w-full border p-2 rounded" required>
                <option value="income" {{ $finance->type == 'income' ? 'selected' : '' }}>Pajamos</option>
                <option value="expense" {{ $finance->type == 'expense' ? 'selected' : '' }}>Išlaidos</option>
            </select>
        </div>

        <div class="mb-4">
            <label class="block mb-1">Kategorija</label>
            <select name="category_id" class="w-full border p-2 rounded" required>
                @foreach($categories as $c)
                    <option value="{{ $c->id }}" 
                        {{ $finance->category_id == $c->id ? 'selected' : '' }}>
                        {{ $c->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-4">
            <label class="block mb-1">Suma (€)</label>
            <input type="number" step="0.01" name="amount" 
                   value="{{ $finance->amount }}"
                   class="w-full border p-2 rounded" required>
        </div>

        <div class="mb-4">
            <label class="block mb-1">Data</label>
            <input type="date" name="date" 
                   value="{{ $finance->date }}"
                   class="w-full border p-2 rounded" required>
        </div>

        <div class="mb-4">
            <label class="block mb-1">Pastaba (nebūtina)</label>
            <textarea name="note" class="w-full border p-2 rounded">{{ $finance->note }}</textarea>
        </div>

        <button class="bg-green-600 text-white px-4 py-2 rounded">
            Atnaujinti
        </button>

        <a href="{{ route('finances.index') }}" 
           class="ml-2 text-gray-600 hover:underline">
            Atgal
        </a>
    </form>
</x-app-layout>

