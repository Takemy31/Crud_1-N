@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="my-4">Lista de Turmas</h1>

   
        <a href="{{ route('turmas.create') }}" class="btn btn-success mb-3">
            <i class="bi bi-plus"></i> Adicionar Turma
        </a>
        </div>

    <table class="table table-striped">
        <thead>
            <tr>
                <th>#</th>
                <th>Nome</th>
                <th>Ações</th>
            </tr>
        </thead>
        <tbody>
            @forelse($turmas as $turma)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $turma->nome }}</td>
                    <td>
                        <!-- Botão de Visualizar -->
                        <a href="{{ route('turmas.show', $turma) }}" class="btn btn-info btn-sm">
                            <i class="bi bi-eye"></i> Visualizar
                        </a>

                        <!-- Botão de Editar -->
                        <a href="{{ route('turmas.edit', $turma) }}" class="btn btn-primary btn-sm">
                            <i class="bi bi-pencil"></i> Editar
                        </a>

                        <!-- Botão de Excluir -->
                        <form action="{{ route('turmas.destroy', $turma) }}" method="POST" style="display: inline;">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger btn-sm" onclick="return confirm('Deseja excluir esta turma?')">
                                <i class="bi bi-trash"></i> Excluir
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="3">Nenhuma turma encontrada.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection

