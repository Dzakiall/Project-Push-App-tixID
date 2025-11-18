@extends('templates.app')

@section('content')

    <div class="w-75 d-block mx-auto mt-3 p-4">
        @if (Session::get('error'))
            <div class="alert alert-danger">{{ Session::get('error')}}</div>

        @endif

        <h5 class="text-center">Ubah Data Staff</h5>
        <form method="POST" action="{{ route ('admin.users.update', $user->id) }}">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label for="name" class="form-label">Nama Lengkap</label>
                <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror" value="{{ $user->name }}">
                @error('name')
                    <small class="text-danger">{{ $message}}</small>
                @enderror
            </div>
            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <textarea name="email" id="email" rows="5" class="form-control  @error('name') is-invalid @enderror">{{ $user->email}}</textarea>
                 @error('name')
                    <small class="text-danger">{{ $message}}</small>
                @enderror
            </div>
            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <textarea name="password" id="password" rows="5" class="form-control  @error('name') is-invalid @enderror">{{ $user->password}}</textarea>
                 @error('name')
                    <small class="text-danger">{{ $message}}</small>
                @enderror
            </div>
            <button type="submit" class="btn btn-primary">Kirim Data</button>
        </form>
    </div>

@endsection
