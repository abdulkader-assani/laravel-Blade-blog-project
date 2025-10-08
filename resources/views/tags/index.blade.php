@extends('layouts.app')

@section('title', 'Tags')


@section('content')

    <div class="container my-3">
        <div class="row ">
            <div class="col-1"></div>
            <div class="col-10">
                @session('status')
                    <div class="alert alert-success">
                        {{ session('status') }}
                    </div>
                @endsession
                <h2 class="d-inline">Tags list:</h2>
                <div class="d-inline float-end">
                    <a href="{{ route('tags.create') }}" class="btn btn-success">Add new tag</a>
                </div>
                <table class="table table-striped table-hover mt-3">
                    <thead>
                        <tr>
                            <th scope="col">#</th>
                            <th scope="col">tag title</th>
                            <th scope="col"></th>
                            <th scope="col"></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($tags as $tag)
                            <tr>
                                <th scope="row">{{ $tag->id }}</th>
                                <td>{{ $tag->tag_name }}</td>
                                <td>
                                    <a href="{{ route('tags.edit', $tag->id) }}" class="text-decoration-none">
                                        <button type="button" class="btn btn-primary my-2">Edit tag</button>
                                    </a>
                                </td>
                                <td>
                                    <form action="{{ route('tags.destroy', $tag->id) }}" method="POST">
                                        @method('DELETE')
                                        @csrf
                                        <button class="btn btn-danger my-2" type="submit"
                                            onclick="return confirm('Are you sure to delete this tag ?');">Delete
                                            tag</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <div class="container text-center">
                                <div class="row">
                                    <div class="col-2"></div>
                                    <div class="card col-8">
                                        <div class="card-header">
                                            <h3>there is no data</h3>
                                        </div>
                                    </div>
                                    <div class="col-2"></div>
                                </div>
                            </div>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="col-1"></div>
        </div>
    </div>
@endsection
