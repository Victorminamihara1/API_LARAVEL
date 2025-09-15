<x-layouts.app>
    <div class="max-w-3xl mx-auto bg-white dark:bg-gray-800 rounded-lg shadow p-6 mt-6">
        <h1 class="text-3xl font-bold mb-4 text-gray-800 dark:text-gray-200">{{ $produto->nome }}</h1>

        <div class="space-y-2 text-gray-700 dark:text-gray-300">
            <p><span class="font-semibold">Descrição:</span> {{ $produto->descricao }}</p>
            <p><span class="font-semibold">Preço:</span> R$ {{ number_format($produto->preco, 2, ',', '.') }}</p>
            <p><span class="font-semibold">Data de Validade:</span> {{ $produto->data_validade }}</p>
            <p>
                <span class="font-semibold">Status:</span>
                <span class="px-2 py-1 rounded-full text-sm font-semibold
                    {{ $produto->ativo ? 'bg-green-200 text-green-800 dark:bg-green-700 dark:text-green-200' : 'bg-red-200 text-red-800 dark:bg-red-700 dark:text-red-200' }}">
                    {{ $produto->ativo ? 'Ativo' : 'Inativo' }}
                </span>
            </p>
        </div>

        <div class="mt-6">
            <a href="{{ route('produtos.index') }}"
               class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded shadow">
               Voltar
            </a>
        </div>
    </div>
</x-layouts.app>
