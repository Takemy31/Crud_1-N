@extends('layouts.app')
@section('content')
<div class="container">
    <h1 class="my-4">Detalhes do Aluno</h1>

    <div class="card">
        <div class="card-header">
            Aluno: {{ $aluno->nome }}
        </div>
        <div class="card-body">
            <p><strong>ID:</strong> {{ $aluno->id }}</p>
            <p><strong>Idade:</strong> {{ $aluno->idade }}</p>
            <p><strong>Turma:</strong> {{ $aluno->turma->nome }}</p>
        </div>
    </div>

    <a href="{{ route('alunos.index') }}" class="btn btn-secondary mt-3">
        <i class="bi bi-arrow-left"></i> Voltar
    </a>
</div>
@endsection
