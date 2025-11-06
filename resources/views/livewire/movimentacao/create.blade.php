<div>
    <div class="container">
        <select wire:model='tipo' class="form-select" aria-label="Default select example">
            <option selected>Tipo</option>
            <option value="1">Saida</option>
            <option value="2">Entrada</option>
        </select>
        <div class="mb-3">
            <label for="quantidade" class="form-label">Quantidade</label>
            <input type="email" wire:model='quantidade' class="form-control" id="quantidade"
                placeholder="name@example.com">
            <div class="form-floating mb-3">
                <input type="date" readonly class="form-control-plaintext" id="data_movimentacao"
                    value="name@example.com">
                <label for="data_movimentacao">Data</label>
            </div>

            <div class="form-floating mb-3">
                <input type="date" readonly class="form-control-plaintext" id="data_movimentacao"
                    value="name@example.com">
                <label for="data_movimentacao">Data</label>
            </div>
            <button type="submit" class="btn btn-primary">Submit</button>
        </div>
    </div>
</div>
