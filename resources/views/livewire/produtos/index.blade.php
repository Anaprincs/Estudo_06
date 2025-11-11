<div>
    <div>
        <form class="d-flex" role="search">
            <input class="form-control me-2" wire:model='search' type="search" placeholder="Search" aria-label="Search" />
            <button class="btn btn-outline-success" type="submit">Search</button>
        </form>
    </div>
     <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>Gestão de Estoque</h2>
            <a class="btn btn-secondary me-2" href="{{ route('dashboard') }}">Voltar</a>
        </div>

    <div class="mt-5">
        <div class="card">
            <div class="card-body">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>id</th>
                            <th>nome</th>
                            <th>valor</th>
                            <th>quantidade</th>
                            <th>ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($produtos as $u)
                            <tr>
                                <td>{{ $u->id }}</td>
                                <td>{{ $u->name }}</td>
                                <td>{{ $u->valor }}</td>
                                <td>{{ $u->quantidade }}</td>

                                <td>
                                    <a href="{{ route('produto.edit', $u->id) }}" class="btn btn-sm btn-info">Editar</a>
                                    <button wire:click='delete({{ $u->id }})'
                                        class="btn btn-danger btn-sm">Excluir</button>
                                    <a href="{{ route('movimentacao', $u->id) }}"
                                        class="btn btn-sm btn-info">Movimentações</a>
                                        
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</div>
