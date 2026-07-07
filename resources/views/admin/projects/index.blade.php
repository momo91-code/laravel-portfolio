@extends('layouts.admin')

@section('content')

<div class="container bg-light">

	<h1 class="mb-3">I miei progetti</h1>

	<a href="{{ route('admin.projects.create') }}" class="btn btn-success mb-4">
		Nuovo progetto
	</a>
	<div class="row row-cols-4 gap-20 justify-content-center bg-light">

		@foreach ($projects as $project)

		<div class="card">
			<img class="card-img-top" src="{{ $project->image }}" alt="Card image cap">
			<div class="card-body">
				<h5 class="card-title">titol:{{ $project->title }}</h5>
				<p class="card-text">description:{{ $project->description, 50 }}</p>
				<p class="text-muted">
					{{ $project->type->name ?? 'nessun tipo' }}
				</p>
				<a href="{{ $project->github_link }}" name="vedi progetto" class="btn btn-dark">link</a>
				<a href="{{ route('admin.projects.show', $project) }}" name="vedi progetto" class="btn btn-dark">visualizza</a>
			</div>
		</div>


		@endforeach
	</div>
</div>


@endsection