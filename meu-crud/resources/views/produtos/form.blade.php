<!-- produtos/form.blade.php -->

<div class="space-y-4">
    <!-- Nome -->
    <div>
        <label for="nome" class="block text-sm font-medium text-gray-700 dark:text-gray-200">Nome</label>
        <input type="text" name="nome" id="nome" value="{{ old('nome', $produto->nome ?? '') }}"
            class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200 shadow-sm focus:border-indigo-500 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
    </div>

    <!-- Descrição -->
    <div>
        <label for="descricao" class="block text-sm font-medium text-gray-700 dark:text-gray-200">Descrição</label>
        <textarea name="descricao" id="descricao" rows="4"
            class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200 shadow-sm focus:border-indigo-500 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">{{ old('descricao', $produto->descricao ?? '') }}</textarea>
    </div>

    <!-- Preço -->
    <div>
        <label for="preco" class="block text-sm font-medium text-gray-700 dark:text-gray-200">Preço</label>
        <input type="number" name="preco" id="preco" step="0.01" value="{{ old('preco', $produto->preco ?? '') }}"
            class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200 shadow-sm focus:border-indigo-500 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
    </div>

    <!-- Data de Validade -->
    <div>
        <label for="data_validade" class="block text-sm font-medium text-gray-700 dark:text-gray-200">Data de Validade</label>
        <input type="date" name="data_validade" id="data_validade" value="{{ old('data_validade', $produto->data_validade ?? '') }}"
            class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200 shadow-sm focus:border-indigo-500 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
    </div>

    <!-- Ativo -->
    <div class="flex items-center space-x-2">
        <input type="checkbox" name="ativo" id="ativo" {{ old('ativo', $produto->ativo ?? false) ? 'checked' : '' }}
            class="rounded border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200 shadow-sm focus:ring-indigo-500">
        <label for="ativo" class="text-sm font-medium text-gray-700 dark:text-gray-200">Ativo</label>
    </div>
</div>
