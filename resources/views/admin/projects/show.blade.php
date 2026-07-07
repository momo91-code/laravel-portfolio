@extends('layouts.admin')

@section('content')

<div class="container mt-4 bg-light">
    <img src="{{ $project->image }}">
    <h1>{{ $project->title }}</h1>

    <p>{{ $project->description }}</p>

    @isset(($project->type->id))
    <p><strong>Tipo:</strong> {{ $project->type->name }}</p>
    @else
    <p><strong>Tipo:</strong> not defined </p>
    @endisset
    @if(count($project->technologies)>0)
    @foreach($project->technologies as $tech)
    <span class="badge" style="background-color: {{$tech->color}}"> {{ $tech->name }} </span>

    @endforeach
    @endif

    <p>
        <strong>GitHub:</strong>
        <a href="{{ $project->github_link }}" target="_blank">
            Link
        </a>
    </p>

    <div class="row mb-2 mt-2">
        <div class="col-auto">
            <a href="{{ route('admin.projects.edit', $project) }}" class="btn btn-warning">
                Modifica
            </a>
        </div>
        <div class="col-auto">
            <form action="{{ route('admin.projects.destroy', $project) }}" method="POST">
                @csrf
                @method('DELETE')

                <button onclick="return confirm('Sei sicuro?')" class="btn btn-danger">
                    Elimina
                </button>
        </div>
    </div>
    </form>
    <a href="{{ route('admin.projects.index') }}" class="btn btn-dark">
        Torna indietro
    </a>


</div>

@endsection