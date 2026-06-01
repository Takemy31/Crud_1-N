@extends('layouts.app')
@section('content')
<div class="container">
    <h1 class="my-4">Detalhes da Turma</h1>

    <div class="card">
        <div class="card-body">
            <p><strong>ID:</strong> {{ $turma->id }}</p>
        </div>
        <div class="card-header">
            Turma: {{ $turma->nome }}
        </div>
    </div>

    <a href="{{ route('turmas.index') }}" class="btn btn-secondary mt-3">
        <i class="bi bi-arrow-left"></i> Voltar
    </a>
</div>
@endsection
