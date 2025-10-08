@extends('layouts.app')

@section('title', 'update tag')

@section('content')

    <div class="container my-3">
        <div class="row ">
            <div class="col-2"></div>
            <div class="col-8">
                <h4 style="display: inline">update tag:</h4>
                <a href="{{ route('tags.index') }}" class="btn btn-primary float-end">go back</a>
            </div>
            <div class="col-2"></div>
        </div>
    </div>

    <div class="container">
        <div class="row">
            <div class="col-1"> </div>
            <div class="col-10">
                <form action="{{ route('tags.update', $tag->id) }}" method="POST">
                    @method('put')
                    @csrf

                    <div class="mb-3">
                        <label for="title" class="form-label">tag title</label>
                        <input type="text" class="form-control" name="tag_name" id="title"
                            value="{{ $tag->tag_name }}">
                        @error('tag_name')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <div class="d-grid gap-2 col-3 mx-auto">
                            <button type="submit" class="btn btn-success">Update</button>
                        </div>
                    </div>

                </form>
            </div>
            <div class="col-1"></div>
        </div>
    </div>
@endsection
