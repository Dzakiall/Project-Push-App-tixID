@extends('templates.app')

@section('content')
    <div class="container card my-5 p-4" style="margin-bottom: 10% !important">
        <div class="card-body">
            <b>{{ $schedule['cinema']['name'] }}</b>
            <br>
            {{-- mengambil tanggal hari ini : Carbon::now() --}}
            <b> {{ \Carbon\Carbon::now()->format('d M, Y') }} || {{ $hour }}</b>

            <div class="d-flex justify-content-center">
                <div class="row w-50">
                    <div class="col-4">
                        <div style="width:20px; height:20px; background: #112646"></div>
                        <p>Kursi Kosong</p>
                    </div>
                    <div class="col-4">
                        <div style="width:20px; height:20px; background: #eaeaea"></div>
                        <p>Kursi Terjual</p>
                    </div>
                    <div class="col-4">
                        <div style="width:20px; height:20px; background: #3e85ef"></div>
                        <p class="ms-2">Kursi Dipilih</p>
                    </div>
                </div>
            </div>

            @php
                //membuat array isi a-h untuk baris, 1-18 untuk nomor kursi
                $row = range('A', 'H');
                $col = range(1,18);

            @endphp

            @foreach ($row as $baris)

                <div class="d-flex justify-content-center my-1">
                    @foreach ($col as $kursi)

                    @if ($kursi == 7)

                    <div style="width: 35px"></div>

                    @endif

                    @php
                        $seat = $baris . "-" . $kursi   ;
                    @endphp
                    @if (in_array($seat, $seatsFormat))
                        <div style="background: #eaeaea; border-radius: 10px; width: 60px; height: 60px; cursor: pointer " class="p-2 mx-1 text-dark">
                        <span style="font-size: 12px; ">{{ $baris }}-{{ $kursi }}</span>
                    </div>
                    @else

                    <div style="background: #112646; border-radius: 10px; width: 60px; height: 60px; cursor: pointer " class="p-2 mx-1 text-white"  onclick="selectedSeat('{{ $schedule->price}}', '{{ $baris}}', '{{ $kursi}}', this)">
                        <span style="font-size: 12px; ">{{ $baris }}-{{ $kursi }}</span>
                    </div>
                    @endif
                    @endforeach
                </div>

            @endforeach
        </div>
    </div>

      <div class="w-100 p-2 bg-light text-center fixed-bottom" id="wrapBtn">
        <b class="text-center p-3">LAYAR BIOSKOP</b>
            <div class="row" style="border: 1px solid #d1d1d1">
                <div class="col-6 text-center" style="border: 1px solid #d1d1d1">
                    <p>Total Harga</p>
                    <h5 id="totalPrice">Rp. -</h5>
                </div>
                <div class="col-6 text-center" style="border: 1px solid #d1d1d1">
                    <p>Kursi Dipilih</p>
                    <h5 id="selectedSeats">-</h5>
                </div>
            </div>

            <input type="hidden" name="user_id" value="{{ Auth::user()->id}}"
            id="user_id">

            <input type="hidden" name="schedule_id" value="{{ $schedule->id}}"
            id="schedule_id">

            <input type="hidden" name="hour" value="{{ $hour }}"
            id="hour">

            <div style="color: black; font-weight: bold; cursor:not-allowed" class="w-100 text-center" id="btnOrder">RINGKASAN PEMESANAN</div>
      </div>
@endsection

@push('script')
      <script>
        //array data kursi yang sudah dipilih
        let seats = [];
        let totalPriceData = null;
        function selectedSeat(price, row, col, el){
            //membuat A-1 sesuai dengan row dan col yang dipilih
            let seatItem = row + "-" + col;
            //cek kursi ini apakah suda ada di array seats
            let indexSeat = seats.indexOf(seatItem);
            //jika ada akan muncul index nya jika gaada -1
            if (indexSeat == -1){
                seats.push(seatItem);
                //kasi warna biru muda ke elemant  kursi yang di pilih ke array
                el.style.background = "#3e85ef";

            } else {
                //kalau ada di array artinya klik kali ini untuk membatalkan pilihan klik kan ke 2 pada kursi
                seats.splice(indexSeat, 1);
                //kembalikan warna ke biru tua
                el.style.background ="#112646";
            }

            //menghitung total harga sesuai kursi yang dipilih
            let totalPrice = price * (seats.length);//seats.length : jumlah item array
            totalPriceData = totalPrice;
            let totalPriceEl = document.querySelector("#totalPrice");
            totalPriceEl.innerText = "Rp " + totalPrice;
            //memunculkan daftar kursi yang dipilih
            let selectedSeatsEl = document.querySelector("#selectedSeats");
            //seats.join(", ") mengubah array jadi string di pisahkan dengan tanda tertentu
            selectedSeatsEl.innerText = seats.join(", ");

            //jika seats nya lenih dari satu atau = satu aktifkan order dan tambahkan fungdi on click
        let btnOrder = document.querySelector("#btnOrder");

        if (seats.length >0){
            btnOrder.style.background = '#112646';
            btnOrder.style.color = 'white';
            btnOrder.style.cursor = 'pointer';
            btnOrder.onclick  = createTicketData;

        }else{
                btnOrder.style.background = '' ;
                btnOrder.style.color = '' ;
                btnOrder.style.cursor = '' ;
                btnOrder.onclick  = null ;
        }

        }

        function createTicketData(){
            //ajax asyngkronus javascript and xml jika mau akses sata ke srever melalui js menggunakan method ajax jika di ginaakn hanyanya melalui j query
            $.ajax({

                url: "{{ route('tickets.store') }}",//url untuk akses data
                method:"POST",//http method

                data:{//data yang dikirim diambil dari request $request

                    _token:"{{ csrf_token() }}",//csrf token
                    user_id: $("#user_id").val(),
                    schedule_id: $("#schedule_id").val(),
                    rows_of_seats: seats,
                    quantity: seats.length,
                    total_price: totalPriceData,
                    hour: $("#hour").val(),

                },

                success: function(response){
                    // console.log(response)
                    //jika berhasil menambahkan data arahkan halaman ke tiket order
                    let ticketId = response.data.id;
                    window.location.href=`/tickets/${ticketId}/order`;
                },

                error: function(message) {
                    console.log(message);
                    alert("Terjadi kesalahan ketika membuat data ticket!")
                }

            })
        }
</script>

@endpush
