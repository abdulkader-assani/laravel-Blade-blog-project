@extends('layouts.app')

@section('title', 'update post')

@section('content')
    <div class="container my-3">
        <div class="row ">
            <div class="col-2"></div>
            <div class="col-8">
                <h4 style="display: inline">update post:</h4>
                <a href="{{ route('posts.index') }}" class="btn btn-primary float-end">go back</a>
            </div>
            <div class="col-2"></div>
        </div>
    </div>

    <div class="container">
        <div class="row">
            <div class="col-1"> </div>
            <div class="col-8">
                <form action="{{ route('posts.update', $post->id) }}" method="POST" enctype="multipart/form-data">
                    @method('PUT')
                    @csrf

                    <div class="mb-3">
                        <label for="title" class="form-label">Post title</label>
                        <input type="text" class="form-control" name="title" id="title"
                            value="{{ $post->title }}">
                        @error('title')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="category" class="form-label">Post category:</label>
                        <select class="form-select" aria-label="Default select example" name="category" id="category">
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}"
                                    {{ $category->id == $post->category_id ? 'selected' : '' }}>{{ $category->title }}
                                </option>
                            @endforeach
                        </select>
                        @error('title')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="category" class="form-label">Post tag:</label>
                        <select multiple class="form-select" aria-label="Default select example" name="tags[]"
                            id="category">
                            @foreach ($tags as $tag)
                                <option value="{{ $tag->id }}">{{ $tag->tag_name }}</option>
                            @endforeach
                        </select>
                        @error('title')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label">Post content</label>
                        <textarea class="form-control" name="content" id="description" rows="3">{{ $post->content }}</textarea>
                        @error('content')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="input-group mb-3">
                        <input type="file" class="form-control" name="cover" id="cover">
                        <label class="input-group-text" for="cover">Upload main photo</label>
                        @error('cover')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="input-group mb-3">
                        <input type="file" class="form-control" name="images[]" multiple id="img">
                        <label class="input-group-text" for="img">Upload additional photos</label>
                    </div>

                    <div class="mb-3">
                        <div class="d-grid gap-2 col-3 mx-auto">
                            <button type="submit" class="btn btn-success">update</button>
                        </div>
                    </div>
                </form>
            </div>
            {{-- ------------------------------------ show previos images ------------------------------------ --}}
            <div class="col-2">
                <div class="row">
                    <div class="mb-3">
                        <p class="">Post photo:</p>
                        <div class="card">
                            <img src="{{ asset('/images/posts/cover/' . $post->cover) }}" class="card-img">
                        </div>
                    </div>
                    <div class="mb-3">
                        <p class="">Additional photos:</p>
                        @foreach ($post->images as $image)
                            <div class="card mb-2">
                                <img src=" {{ asset('/images/posts/images/' . $image->image) }}" class="card-img">
                                <form action="/deleteimage/{{ $image->id }}" method="post">
                                    <button class="btn text-danger">Remove</button>
                                    @csrf
                                    @method('delete')
                                </form>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
            <div class="col-1"></div>
        </div>
    </div>
@endsection
