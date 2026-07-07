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

        <div class="mb-3">
            <label>Tipo progetto:</label>
            <select name="type_id" class="form-control">
                <option value="">-</option>
                @foreach ($types as $type)
                <option value="{{ $type->id }}">
                    {{ $type->name }}
                </option>
                @endforeach
            </select>
        </div>
        <div class="form-control mb-3 d-flex flex-wrap">
            @foreach($technologies as $technology)
            <div class="technology me-2">
                <input type="checkbox" name="technologies[]" value="{{$technology->id}}" id="technology-{{ $technology->id }}">
                <label for="technology-{{$technology->id}}">{{ $technology->name }}</label>

            </div>
            @endforeach
        </div>
</div>





<button class="btn btn-success">
    Salva
</button>

</form>

</div>

@endsection