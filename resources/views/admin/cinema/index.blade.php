@extends('templates.app')

@section('content')

    <div class="container mt-5">
         @if (Session::get('failed'))
            <div class="alert alert-success">{{ Session::get('failed')}}</div>

        @endif
        <div class="d-flex justify-content-end">
            <a href="{{route('admin.cinemas.export')}}" class="btn btn-secondary me-2">Export (.xlsx)</a>
            <a href="{{ route('admin.cinemas.create')}}" class="btn btn-success">Tambah Data</a>

        </div>
        <table class="table table-responsive table-bordered mt-3">
            <tr>
                <th>#</th>
                <th>Nama Bioskop</th>
                <th>Lokasi</th>
                <th>Aksi</th>
            </tr>
            @foreach ( $cinemas as $key =>$item )

            <tr>
                <td>{{ $key+1}}</td>
                <td>{{ $item['name']}}</td>
                <td>{{ $item['location']}}</td>
                <td class="d-flex justify-content-center">
                    {{-- $item [id] : route ('name', $data yang dikirim) mengirim id ke /{id}--}}
                    <a href="{{ route('admin.cinemas.edit', $item['id']) }}" class="btn btn-primary">Edit</a>

                    <form action="{{ route('admin.cinemas.delete', $item['id']) }}" method="POST">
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
