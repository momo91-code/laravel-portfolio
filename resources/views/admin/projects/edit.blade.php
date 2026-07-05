@extends('layouts.admin')

@section('content')

<div class="container mt-4">

    <h1>Modifica Progetto</h1>

    <form method="POST" action="{{ route('admin.projects.update', $project) }}">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Titolo</label>
            <input type="text" name="title" class="form-control"
                value="{{ $project->title }}">
        </div>

        <div class="mb-3">
            <label>Descrizione</label>
            <textarea name="description" class="form-control">{{ $project->description }}</textarea>
        </div>

        <div class="mb-3">
            <label>GitHub</label>
            <input type="text" name="github_link" class="form-control"
                value="{{ $project->github_link }}">
        </div>

        <div class="mb-3">
            <label>Immagine</label>
            <input type="text" name="image" class="form-control"
                value="{{ $project->image }}">
        </div>

        <button class="btn btn-primary">
            Aggiorna
        </button>

    </form>

</div>

@endsection