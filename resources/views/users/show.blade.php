@extends('layouts.app')

@section('title', 'show user')

@section('content')

    <div class="container my-3">
        <div class="row ">
            <div class="col-1"></div>
            <div class="col-10">
                <h4>Show user detail:
                    <a href="{{ route('users.index') }}" class="btn btn-success float-end">go back</a>
                </h4>
            </div>
            <div class="col-1"></div>
        </div>
    </div>

    <div class="container">
        <div class="row">
            <div class="col-1"></div>
            <div class="col-10 card my-2">
                <table class="table table-striped table-hover mt-3">
                    <thead>
                        <tr>
                            <th scope="col">#</th>
                            <th scope="col">Name</th>
                            <th scope="col">Email</th>
                            <th scope="col">Admin</th>
                            <th scope="col">Created_at</th>
                            <th scope="col">Updated_at</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <th scope="row">{{ $user->id }}</th>
                            <td>{{ $user->name }}</td>
                            <td>{{ $user->email }}</td>
                            <td>
                                @if ($user->is_admin == 0)
                                    No
                                @else
                                    Yes
                                @endif
                            </td>
                            <td>{{ $user->created_at }}</td>
                            <td>{{ $user->updated_at }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div class="col-1"></div>
        </div>
        <div class="row">
            <div class="col-4"></div>
            <div class="card col-4">
                <img src="{{ asset('/images/users/' . $user->image) }}" class="card-img-top">
            </div>
            <div class="col-4"></div>

        </div>
    </div>
@endsection
