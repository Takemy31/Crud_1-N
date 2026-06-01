@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="my-4">Lista de Alunos</h1>

    <a href="{{ route('alunos.create') }}" class="btn btn-success mb-3">
        <i class="bi bi-plus"></i> Adicionar Aluno
    </a>

    <table class="table table-striped">
        <thead>
            <tr>
                <th>#</th>
                <th>Nome</th>
                <th>Idade</th>
                <th>Turma</th>
                <th>Ações</th>
            </tr>
        </thead>
        <tbody>
            @forelse($alunos as $aluno)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $aluno->nome }}</td>
                    <td>{{ $aluno->idade }}</td>
                    <td>{{ $aluno->turma->nome ?? 'Nenhuma' }}</td>
                    <td>
                        <a href="{{ route('alunos.show', $aluno) }}" class="btn btn-info btn-sm">
                            Visualizar
                        </a>

                        <a href="{{ route('alunos.edit', $aluno) }}" class="btn btn-primary btn-sm">
                            Editar
                        </a>

                        <form action="{{ route('alunos.destroy', $aluno) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger btn-sm"
                                onclick="return confirm('Deseja excluir este aluno?')">
                                Excluir
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5">Nenhum aluno encontrado.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection