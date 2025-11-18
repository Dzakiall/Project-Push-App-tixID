@extends('templates.app')

@section('content')
        <div class="container my-5">
            <div class="d-flex justify-content-end">
                <a href="{{ route('staff.schedules.index') }}" class="btn btn-secondary">Kembali</a>
            </div>
            <h3 class="my-3">Data Sampah Jadwal Tayangan</h3>
            <table class="table table-bordered">
                <tr>
                    <th>#</th>
                    <th>Nama Bioskop</th>
                    <th>Judul Film</th>
                    <th>Aksi</th>
                </tr>
                @foreach ($scheduleTrash as $key =>$item)
                <tr>
                    <td>{{ $key+1 }}</td>
                    <td>{{ $item['cinema']['name'] }}</td>
                    <td>{{ $item['movie']['title'] }}</td>
                    <td class="d-flex align-items-center">
                        <form action="{{ route('staff.schedules.restore', $item->id)}}" method="POST">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="btn btn-seccess">Kembalikan</button>
                        </form>
                        <form class="ms-2" action="{{ route('staff.schedules.forceDelete', $item->id)}}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">Hapus Permanen</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </table>
        </div>


@endsection
