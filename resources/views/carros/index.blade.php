@extends('layouts.app')

@section('content')

<div class="card custom-card-table">
    <div class="card-header">
        <h3 class="card-title">Lista de Carros</h3>
         <a href="{{ route('carros.create') }}" class="btn btn-novo shadow-sm">
            <i class="fas fa-plus-circle me-2"></i> Novo Carro
        </a>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>Marca</th>
                        <th>Modelo</th>
                        <th>Ano</th>
                        <th>Cor</th>
                        <th>Placa</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($carros as $carro)
                    <tr>
                        <td>{{ $carro->marca }}</td>
                        <td>{{ $carro->modelo }}</td>
                        <td>{{ $carro->ano }}</td>
                        <td>{{ $carro->cor }}</td>
                        <td>{{ $carro->placa }}</td>
                        <td class="text-center">
                            <span class="badge {{ $carro->status == 'Disponível' ? 'bg-success' : 'bg-danger' }}">{{ $carro->status }}</span>
                        </td>
                        <td class="text-center">
                            <a href="{{ route('carros.edit', $carro->id) }}" class="btn btn-sm btn-primary">Editar</a>
                            <form action="{{ route('carros.destroy', $carro->id) }}" method="POST" style="display: inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Tem certeza que deseja excluir este carro?')">Excluir</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
