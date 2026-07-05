@extends('layouts.admin')

@section('content')

<div class="container mt-4">

    <h1>Nuovo Progetto</h1>

    <form method="POST" action="{{ route('admin.projects.store') }}">
        @csrf

        <div class="mb-3">
            <label>Titolo</label>
            <input type="text" name="title" class="form-control">
        </div>

        <div class="mb-3">
            <label>Descrizione</label>
            <textarea name="description" class="form-control"></textarea>
        </div>

        <div class="mb-3">
            <label>GitHub</label>
            <input type="text" name="github_link" class="form-control">
        </div>

        <div class="mb-3">
            <label>Immagine URL</label>
            <input type="text" name="image" class="form-control">
        </div>

        <button class="btn btn-success">
            Salva
        </button>

    </form>

</div>

@endsection