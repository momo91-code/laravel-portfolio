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

        <div>
            <select name="type_id" class="form-control">
                @foreach ($types as $type)
                <option value="{{ $type->id }}" @selected($project->type_id == $type->id)>
                    {{ $type->name }}
                </option>
                @endforeach
            </select>
        </div>

        <div class="form-control mb-3 d-flex flex-wrap">
            @foreach ($technologies as $technology)
            <div class="technology me-2">
                <input type="checkbox" name="technologies[]" value="{{ $technology->id }}" id="technology-{{ $technology->id }}" {{ $project->technologies->contains($technology->id) ? 'checked' : "" }}>
                <label for="technology-{{ $technology->id }}">{{ $technology->name }}</label>
            </div>
            @endforeach
        </div>

        <button class="btn btn-primary mt-4">
            Aggiorna
        </button>

    </form>

</div>

@endsection