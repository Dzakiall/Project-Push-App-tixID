@extends('templates.app')

@section('content')

    <div class="container card my-5 p-4">
        <div class="card-body">
            <h3 class="text-center mb-4">Ringkasan Order</h3>
            <div class="d-flex">
                <div>
                    <img src="{{ asset('storage/' . $ticket['schedule'] ['movie'] ['poster'])}}" width="140">
                </div>
                <div class="ms-3">
                    <h5 class="text-warning">{{ $ticket['schedule'] ['cinema'] ['name']}}</h5>
                    <h5 class="text-warning">{{ $ticket['schedule'] ['movie'] ['title']}}</h5>
                <table>
                    <tr>
                        <td class="text-secondary"><b>Genre : </b></td>
                        <td>{{ $ticket['schedule']['movie']['genre']}}</td>
                    </tr>
                    <tr>
                        <td class="text-secondary"><b>Durasi</b></td>
                        <td>{{ $ticket['schedule']['movie']['duration']}}</td>
                    </tr>
                    <tr>
                        <td class="text-secondary"><b>Sutradara </b></td>
                        <td>{{ $ticket['schedule']['movie']['director']}}</td>
                    </tr>
                    <tr>
                        <td class="text-secondary"><b>Rating Usia</b></td>
                        <td><span class="badge badge-danger">{{ $ticket['schedule']['movie']['age_rating']}}+</span></td>
                    </tr>
                </table>
                </div>
            </div>

            <b class="text-secondary mb-4">Nomor Pesanan : {{ $ticket['id']}}</b>
            <hr>
            <b>Detail Transaksi</b>
            <table>
                <tr>
                    <td>2 Ticket</td>
                    <td style="padding: 0 30px"></td>
                    <td><b>{{ implode(', ', $ticket['rows_of_seats']) }}</b></td>
                </tr>
                <tr>
                    <td>Kursi Reguler</td>
                    <td style="padding: 0 30px"></td>
                    <td><b>{{ $ticket['schedule']['price'] }} <span class="text-secondary">x{{ $ticket['quantity'] }}</span></b></td>
                </tr>
                <tr>
                    <td>Biaya Layanan</td>
                    <td style="padding: 0 30px"></td>
                    <td><b>Rp. 4.000 <span class="text-secondary">x{{ $ticket['quantity']}}</span></b></td>
                </tr>
            </table>
            <hr>
            <p>Pilih Promo : </p>
            <select name="promo_id" id="promo_id" class="form-select">
                <option selected hidden disabled>Pilih</option>
                @foreach ($promos as $promo )
                    <option value="{{ $promo['id']}}">{{ $promo['promo_code'] }} - {{ $promo['type'] == 'percent' ? $promo['discount'] . '%' : 'Rp. ' . number_format($promo['discount'], 0, '.', '.')}}</option>
                @endforeach
            </select>
        </div>
    </div>

    <div class="fixed-bottom w-100 p-3 text-center" style="font-weight: bold; cursor: pointer; background: #112646" onclick="createBarcode('{{ $ticket['id'] }}')">BAYAR SEKARANG</div>



@endsection

@push('script')
    <script>
    function createBarcode(ticketId) {
        let promo = $("#promo_id").val();

        $.ajax({
            url: "{{ route('tickets.barcode', ['ticketId' =>':ticketId']) }}". replace(":ticketId", ticketId),
            method: 'POST',
            data: {
                _token: "{{ csrf_token() }}",
                promo_id: promo
            },
            success: function(response) {
                window.location.href = `/tickets/${ticketId}/payment`;
            },

            error:function(message){
                console.log(message);
                alert('Gagal membuat barcode pembayaran!')
            }
        })

    }
    </script>
@endpush
