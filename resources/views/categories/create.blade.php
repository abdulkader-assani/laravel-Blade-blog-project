@extends('layouts.app')

@section('title', 'add post')

@section('content')
    <div class="container my-3">
        <div class="row ">
            <div class="col-2"></div>
            <div class="col-8">
                <h4 style="display: inline">Create new category:</h4>
                <a href="{{ route('categories.index') }}" class="btn btn-primary float-end">go back</a>
            </div>
            <div class="col-2"></div>
        </div>
    </div>

    <div class="container">
        <div class="row">
            <div class="col-2"> </div>
            <div class="col-8">
                <form action="{{ route('categories.store') }}" method="POST" enctype="multipart/form-data">
                    @method('post')
                    @csrf

                    <div class="mb-3">
                        <label for="title" class="form-label">Category title</label>
                        <input type="text" class="form-control" name="title" id="title">
                        @error('title')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="input-group mb-3">
                        <input type="file" class="form-control" name="image" id="img">
                        <label class="input-group-text" for="img">Category photo</label>
                        @error('image')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <div class="d-grid gap-2 col-3 mx-auto">
                            <button type="submit" class="btn btn-success">Create</button>
                        </div>
                    </div>
                </form>
            </div>
            <div class="col-2"></div>
        </div>
    </div>
@endsection
