<x-app-layout>
    <h1 class="text-2xl font-bold mb-4">Redaguoti kategoriją</h1>

    <form action="{{ route('categories.update', $category->id) }}" 
          method="POST" class="max-w-lg">
        @csrf
        @method('PUT')

        <div class="mb-4">
            <label class="block mb-1">Pavadinimas</label>
            <input type="text" name="name" 
                   value="{{ $category->name }}"
                   class="w-full border p-2 rounded" required>
        </div>

        <div class="mb-4">
            <label class="block mb-1">Tipas</label>
            <select name="type" class="w-full border p-2 rounded" required>
                <option value="income" {{ $category->type == 'income' ? 'selected' : '' }}>
                    Pajamos
                </option>
                <option value="expense" {{ $category->type == 'expense' ? 'selected' : '' }}>
                    Išlaidos
                </option>
            </select>
        </div>

        <button class="bg-green-600 text-white px-4 py-2 rounded">
            Atnaujinti
        </button>

        <a href="{{ route('categories.index') }}" 
           class="ml-2 text-gray-600 hover:underline">
            Atgal
        </a>
    </form>
</x-app-layout>
