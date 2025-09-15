<x-layouts.app>
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-bold text-gray-800 dark:text-gray-200">Produtos</h1>
        <a href="{{ route('produtos.create') }}"
           class="bg-green-500 hover:bg-green-600 text-white font-semibold py-2 px-4 rounded shadow">
            Novo Produto
        </a>
    </div>

    @if ($produtos->isEmpty())
        <p class="text-gray-600 dark:text-gray-300">Nenhum produto cadastrado.</p>
    @else
        <div class="overflow-x-auto">
            <table class="min-w-full bg-white dark:bg-gray-800 rounded shadow overflow-hidden">
                <thead class="bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-200">
                    <tr>
                        <th class="px-4 py-2 text-left">Nome</th>
                        <th class="px-4 py-2 text-left">Preço</th>
                        <th class="px-4 py-2 text-left">Data</th>
                        <th class="px-4 py-2 text-left">Status</th>
                        <th class="px-4 py-2 text-left">Ações</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                @foreach ($produtos as $produto)
                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-700">
                        <td class="px-4 py-2">{{ $produto->nome }}</td>
                        <td class="px-4 py-2">R$ {{ number_format($produto->preco, 2, ',', '.') }}</td>
                        <td class="px-4 py-2">{{ $produto->data_validade }}</td>
                        <td class="px-4 py-2">
                            <span class="px-2 py-1 rounded-full text-sm font-semibold 
                                {{ $produto->ativo ? 'bg-green-200 text-green-800 dark:bg-green-700 dark:text-green-200' : 'bg-red-200 text-red-800 dark:bg-red-700 dark:text-red-200' }}">
                                {{ $produto->ativo ? 'Ativo' : 'Inativo' }}
                            </span>
                        </td>
                        <td class="px-4 py-2 space-x-2">
                            <a href="{{ route('produtos.show', $produto) }}"
                               class="bg-blue-500 hover:bg-blue-600 text-white px-3 py-1 rounded shadow text-sm">Ver</a>
                            <a href="{{ route('produtos.edit', $produto) }}"
                               class="bg-yellow-400 hover:bg-yellow-500 text-gray-800 px-3 py-1 rounded shadow text-sm">Editar</a>
                            <form action="{{ route('produtos.destroy', $produto) }}" method="POST" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        onclick="return confirm('Você realmente deseja apagar esse produto?Caso queira  click em OK')"
                                        class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded shadow text-sm">
                                    Apagar
                                </button>
                            </form>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    @endif
</x-layouts.app>

