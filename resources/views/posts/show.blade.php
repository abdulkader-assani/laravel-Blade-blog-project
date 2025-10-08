@extends('layouts.app')

@section('title', 'show post')

@section('content')

    <div class="container my-3">
        <div class="row ">
            @session('status')
                <div class="alert alert-success">
                    {{ session('status') }}
                </div>
            @endsession
            <div class="col-12">
                <h4>Show post detail:
                    <a href="{{ route('posts.index') }}" class="btn btn-success float-end">go back</a>
                </h4>
            </div>
        </div>
    </div>

    <div class="container">
        <div class="row">
            <div class="col-12 card my-2">
                {{-- -------------------- post header -------------------- --}}
                <div class="card-header">
                    <div class="d-inline-block">
                        <img class="card-img" src="{{ asset('images/users/' . $post->user->image) }}"
                            style="height: 100px; width: 100px;">
                    </div>
                    <div class="d-inline-block ml-5">
                        <h3 class="card-title">{{ $post->user->name }}</h3>
                        <p>add at:{{ $post->created_at }}</p>
                    </div>
                    <div class="d-inline-block float-end">
                        @can('delete', $post)
                            <form action="{{ route('posts.destroy', $post->id) }}" method="POST"
                                class="d-inline float-end mx-1">
                                @method('DELETE')
                                @csrf
                                <button class="btn btn-danger my-2" type="submit"
                                    onclick="return confirm('Are you sure to delete this post ?');">Delete post</button>
                            </form>
                        @endcan
                        @can('update', $post)
                            <a href="{{ route('posts.edit', $post->id) }}" class="text-decoration-none float-end">
                                <button type="button" class="btn btn-primary my-2 ">Edit post</button>
                            </a>
                        @endcan
                    </div>
                </div>
                {{-- -------------------- post body -------------------- --}}
                <div class="row">

                    <div class="col-6">
                        <div class="card-body">
                            <h4 class="card-title">{{ $post->title }}</h4>
                            <h6 class="card-title">{{ $post->category->title }}</h6>
                            <div class="card-body">
                                <p class="card-text">{{ $post->content }}</p>
                            </div>
                            <div class="card-body">
                                @foreach ($post->tags as $tag)
                                    <p class="d-inline mx-1 fw-bold text-primary">{{ $tag->tag_name }}</p>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    <div class="col-6">
                        <div class="card-body ">
                            <div class="container">
                                <div class="row">
                                    <div>
                                        <img src=" {{ asset('/images/posts/cover/' . $post->cover) }}" class="card-img">
                                    </div>
                                    @foreach ($post->images as $image)
                                        <div class="col-4 mt-3">
                                            <img src=" {{ asset('/images/posts/images/' . $image->image) }}"
                                                class="card-img">
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                    {{-- -------------------- create comment -------------------- --}}
                    <div>
                        <form action="{{ route('comments.store') }}" method="post" class="d-flex">
                            @csrf
                            @method('post')
                            <input type="hidden" name="post_id" value="{{ $post->id }}">
                            <div class="d-inline-flex mb-3 col-11">
                                <input type="text" class="form-control" name="content" placeholder="Add your comment">
                                @error('content')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                            <div class="d-inline-flex mb-3">
                                <div class="d-grid gap-2 col-3 mx-auto">
                                    <button type="submit" class="btn btn-secondary">Add</button>
                                </div>
                            </div>
                        </form>
                    </div>

                </div>
            </div>
        </div>
        {{-- -------------------- show comments -------------------- --}}
        @session('status_del')
            <div class="alert alert-success">
                {{ session('status_del') }}
            </div>
        @endsession

        <div class="row">
            <div class="col-12 card my-2">
                <h2 class=" m-3">Comments:</h2>
                <div class="border my-3">
                    @forelse ($post->comments as $comment)
                        <div class=" mb-3">
                            <div class="card-header">
                                <img src="{{ asset('images/users/' . $comment->user->image) }}" class="card-img d-inline"
                                    style="height: 50px; width: 50px;">
                                <h4 class="card-title d-inline">{{ $comment->user->name }}</h4>
                            </div>
                            <div class="card-body">
                                <p class="card-text">{{ $comment->content }}</p>
                            </div>

                            <div class="card-body">
                                @can('update', $comment)
                                    <p class="d-inline-flex gap-1">
                                        <button class="btn btn-primary" type="button" data-bs-toggle="collapse"
                                            data-bs-target="#{{ $comment->id }}" aria-expanded="false"
                                            aria-controls="collapseExample">
                                            Edit
                                        </button>
                                    </p>
                                    <form action="{{ route('comments.destroy', $comment->id) }}" method="POST"
                                        class="d-inline mx-1">
                                        @method('DELETE')
                                        @csrf
                                        <input type="hidden" name="post_id" value="{{ $post->id }}">
                                        <button class="btn btn-danger my-2" type="submit"
                                            onclick="return confirm('Are you sure to delete this post ?');">Delete
                                        </button>
                                    </form>
                                @endcan
                                <div class="collapse" id="{{ $comment->id }}">
                                    <form action="{{ route('comments.update', $comment->id) }}" method="post">
                                        @csrf
                                        @method('put')
                                        <input type="hidden" name="post_id" value="{{ $post->id }}">
                                        <div class="d-inline-flex mb-3 col-11">
                                            <input type="text" class="form-control" name="content"
                                                placeholder="Edit your comment">
                                            @error('content')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                        <div class="d-inline-flex mb-3">
                                            <div class="d-grid gap-2 col-3 mx-auto">
                                                <button type="submit" class="btn btn-secondary">Edit</button>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="container text-center">
                            <div class="row">
                                <div class=" my-3">
                                    <h3>No comments yet</h3>
                                </div>
                            </div>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
        {{-- ---------------------------End Comments Show------------------------------ --}}

    </div>
@endsection
