<x-layouts.app>
    <h1 class="text-2xl font-bold mb-4">Editar Produto</h1>

    <form action="{{ route('produtos.update', $produto) }}" method="POST">
        @csrf
        @method('PUT')

        @include('produtos.form') <!-- campos do formulário -->

        <button type="submit" class="btn btn-primary mt-2">Salvar Alterações</button>
    </form>
</x-layouts.app>
