@extends('templates.app')

@section('content')
<div class="container mt-5">
    @if (Session::get('failed'))
        <div class="alert alert-success">{{ Session::get('failed') }}</div>
    @endif

    <div class="d-flex justify-content-end">
        <a href=" {{ route('admin.movies.export') }}" class="btn btn-secondary me-2">Export (.xlsx)</a>
        <a href="{{ route('admin.movies.create') }}" class="btn btn-success">Tambah Data</a>
    </div>

    <h5 class="mt-3">Data film</h5>

    <table class="table table-bordered" id="movieTable">
        <thead>
            <tr>
                <th>#</th>
                <th>Poster</th>
                <th>Judul film</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
    </table>

    <!-- Modal Detail -->
    <div class="modal fade" id="modalDetail" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="exampleModalLabel">Detail Film</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body" id="modalDetailBody"></div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('script')
<script>
$(function () {
    $('#movieTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: "{{ route('admin.movies.datatables') }}",
        columns: [
            { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
            { data: 'imgPoster', name: 'imgposter', orderable: true, searchable: false },
            { data: 'title', name: 'title', orderable: true, searchable: true },
            { data: 'activedBadge', name: 'activedBadge', orderable: true, searchable: false },
            { data: 'buttons', name: 'buttons', orderable: true, searchable: false }
        ]
    });
});

function showModal(item) {
    let image = "{{ asset('storage') }}/" + item.poster;
    let content = `
        <img src="${image}" width="120" class="d-block mx-auto my-2">
        <ul class="list-unstyled mt-3">
            <li><strong>Judul:</strong> ${item.title}</li>
            <li><strong>Durasi:</strong> ${item.duration} menit</li>
            <li><strong>Genre:</strong> ${item.genre}</li>
            <li><strong>Sutradara:</strong> ${item.director}</li>
            <li><strong>Usia Minimal:</strong> <span class="badge bg-danger">${item.age_rating}+</span></li>
            <li><strong>Sinopsis:</strong> ${item.description}</li>
        </ul>
    `;
    document.querySelector("#modalDetailBody").innerHTML = content;
    new bootstrap.Modal(document.querySelector("#modalDetail")).show();
}
</script>
@endpush
