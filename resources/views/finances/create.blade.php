<x-app-layout>
    <h1 class="text-2xl font-bold mb-4">Naujas finansų įrašas</h1>

    <form action="{{ route('finances.store') }}" method="POST" class="max-w-lg">
        @csrf

        <div class="mb-4">
            <label class="block mb-1">Tipas</label>
            <select name="type" class="w-full border p-2 rounded" required>
                <option value="income">Pajamos</option>
                <option value="expense">Išlaidos</option>
            </select>
        </div>

        <div class="mb-4">
            <label class="block mb-1">Kategorija</label>
            <select name="category_id" class="w-full border p-2 rounded" required>
                @foreach($categories as $c)
                    <option value="{{ $c->id }}">{{ $c->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-4">
            <label class="block mb-1">Suma (€)</label>
            <input type="number" step="0.01" name="amount" 
                   class="w-full border p-2 rounded" required>
        </div>

        <div class="mb-4">
            <label class="block mb-1">Data</label>
            <input type="date" name="date" 
                   class="w-full border p-2 rounded" required>
        </div>

        <div class="mb-4">
            <label class="block mb-1">Pastaba (nebūtina)</label>
            <textarea name="note" class="w-full border p-2 rounded"></textarea>
        </div>

        <button class="bg-green-600 text-white px-4 py-2 rounded">
            Išsaugoti
        </button>

        <a href="{{ route('finances.index') }}" 
           class="ml-2 text-gray-600 hover:underline">
            Atgal
        </a>
    </form>
</x-app-layout>

