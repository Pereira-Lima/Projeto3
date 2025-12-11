<div class="mb-3">
    <label class="form-label">Nome</label>
    <input type="text" name="nome" value="{{ old('nome', $cliente->nome ?? '') }}" class="form-control" required>
</div>

<div class="mb-3">
    <label class="form-label">CPF/CNPJ</label>
    <input type="text" name="cpf_cnpj" value="{{ old('cpf_cnpj', $cliente->cpf_cnpj ?? '') }}" class="form-control">
</div>

<div class="mb-3">
    <label class="form-label">Email</label>
    <input type="email" name="email" value="{{ old('email', $cliente->email ?? '') }}" class="form-control">
</div>

<div class="mb-3">
    <label class="form-label">Telefone</label>
    <input type="text" name="telefone" value="{{ old('telefone', $cliente->telefone ?? '') }}" class="form-control">
</div>

<div class="mb-3">
    <label class="form-label">Endereço</label>
    <textarea name="endereco" class="form-control">{{ old('endereco', $cliente->endereco ?? '') }}</textarea>
</div>
