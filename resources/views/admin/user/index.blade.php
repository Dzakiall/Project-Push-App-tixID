@extends('templates.app')

@section('content')

    <div class="container mt-5">
        @csrf
         @if (Session::get('failed'))
            <div class="alert alert-success">{{ Session::get('failed')}}</div>

        @endif
        <div class="d-flex justify-content-end">
            <a href="{{ route('admin.users.export')}}" class="btn btn-secondary me-2">Eksport (.xlsx)</a>
            <a href="{{ route('admin.users.create')}}" class="btn btn-success">Tambah Data</a>

        </div>
        <table class="table table-responsive table-bordered mt-3">
            <tr>
                <th>#</th>
                <th>Nama</th>
                <th>Email</th>
                <th>Role</th>
                <th>Aksi</th>
            </tr>
            @foreach ( $users as $key =>$item )

            <tr>
                <td>{{ $key+1}}</td>
                <td>{{ $item-> name}}</td>
                <td>{{ $item-> email}}</td>
                <td>{{ $item-> role }}</td>


                </td>
                <td class="d-flex justify-content-center">
                    {{-- $item [id] : route ('name', $data yang dikirim) mengirim id ke /{id}--}}
                    <a href="{{ route('admin.users.edit', $item['id']) }}" class="btn btn-primary">Edit</a>

                    <form action="{{ route('admin.users.delete', $item['id'])}}" method="POST">
                        @csrf
                        @method('DELETE')
                    <button type="submit" class="btn btn-danger ms-2">Hapus</button>
                    </form>
                </td>
            </tr>

            @endforeach
        </table>
    </div>


@endsection
