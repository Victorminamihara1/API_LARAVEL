<x-layouts.app>
    @section('title', 'Novo Produto')

    <div class="max-w-3xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
        <h1 class="text-2xl font-bold text-gray-900 dark:text-gray-100 mb-6">Novo Produto</h1>

        @if ($errors->any())
            <div class="mb-4 p-4 bg-red-100 dark:bg-red-900 text-red-700 dark:text-red-200 rounded-md">
                <ul class="list-disc list-inside space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('produtos.store') }}" method="POST" class="space-y-6 bg-white dark:bg-gray-800 p-6 rounded-md shadow-md">
            @csrf

            @include('produtos.form')

            <div class="flex space-x-3">
                <button type="submit"
                    class="px-4 py-2 bg-green-600 hover:bg-green-700 text-white rounded-md border border-green-700 shadow-lg focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500">
                    Salvar
                </button>

                <a href="{{ route('produtos.index') }}"
                    class="px-4 py-2 bg-gray-300 hover:bg-gray-400 dark:bg-gray-700 dark:hover:bg-gray-600 text-gray-900 dark:text-gray-200 rounded-md border border-gray-400 dark:border-gray-600 shadow-lg">
                    Cancelar
                </a>
            </div>
        </form>
    </div>
</x-layouts.app>
