@extends('templates.app')

@section('content')
    <div class="container mt-5 " style="height: 100vh">
        @if (Session::get('success'))
            <div class="alert alert-success">
                {{ Session::get('success') }},

            </div>
        @endif
<div class="d-flex justify-content-end mb-3">
            {{-- <a href="{{ route('staff.schedules.trash') }}" class="btn btn-secondary me2">Data Sampah</a> --}}
            <a href="{{ route('staff.promos.create') }}" class="btn btn-success">tambah data</a>

        </div>
        <table class="table table-responsive table-bordered">
            <tr>
                <th>#</th>
                <th>Kode Promo</th>
                <th>Total Promo</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
            @foreach ($promos as $key => $item)
                <tr>
                    <td>{{ $key + 1 }}</td>
                    <td>{{ $item['promo_code'] }}</td>
                    <td>
                        @if ($item['type'] == 'percent' )
                            <span>{{ $item['discount'] }} % </span>
                        @else
                        Rp <?=  number_format($item['discount'],0, ',', '.') ?>
                        @endif
                    </td>
                    <td>
                        @if ($item['actived'] == 1)
                            <span class="badge badge-success">Aktif</span>
                        @else
                            <span class="badge badge-danger">Non Aktif</span>
                        @endif
</td>
                    <td class="d-flex justify-items-center gap-3">
                        <a href="{{ route('staff.promos.edit', $item['id']) }}" class="btn btn-warning">edit</a>
                        <form action="{{ route('staff.promos.delete', $item['id']) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger" type="submit"
                                onclick="return confirm('yakin ingin menghapus data?')">delete</button>
                        </form>
                        @if ($item['actived'] == 1)
                            <form action="{{ route('staff.promos.export', $item['id']) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="btn btn-secondary">Non-Aktifkan Film</button>
                            </form>
                        @endif
                    </td>
                </tr>
            @endforeach
        </table>

    </div>
@endsection
