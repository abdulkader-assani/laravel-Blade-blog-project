@extends('layouts.app')

@section('title', 'Categories')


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
                <h2 class="d-inline">Categories list:</h2>
                <div class="d-inline float-end">
                    <a href="{{ route('categories.create') }}" class="btn btn-success">Add new category</a>
                </div>

                <table class="table table-striped table-hover mt-3">
                    <thead>
                        <tr>
                            <th scope="col">#</th>
                            <th scope="col">Category title</th>
                            <th scope="col">Category photo</th>
                            <th scope="col"></th>
                            <th scope="col"></th>
                            <th scope="col"></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($categories as $category)
                            <tr>
                                <th scope="row">{{ $category->id }}</th>
                                <td>{{ $category->title }}</td>
                                <td><img src="{{ asset('/images/categories/' . $category->image) }}" class="img-thumbnail"
                                        style="width: 100px"></td>
                                <td>
                                    <a href="{{ route('categories.edit', $category->id) }}" class="text-decoration-none">
                                        <button type="button" class="btn btn-primary my-2">Edit category</button>
                                    </a>
                                </td>
                                <td>
                                    <form action="{{ route('categories.destroy', $category->id) }}" method="POST">
                                        @method('DELETE')
                                        @csrf
                                        <button class="btn btn-danger my-2" type="submit"
                                            onclick="return confirm('Are you sure to delete this category ?');">Delete
                                            category</button>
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
