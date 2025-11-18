@extends('templates.app')

@section('content')
    <div class="container pt-5">
        <div class="d-block mx-auto">
            <div class="d-flex justify-content-center">
                <div>
                    <div class="w-75 d-block m-auto">
                        <div style="width: 150px; height: 200px">
                            <img src="{{ asset('storage/' . $movie['poster']) }}" class="w-100">
                        </div>
                    </div>
                </div>

                <div class="ms-5 mt-4">
                    <h5>{{ $movie['title'] }}</h5>
                    <table>
                        <tr>
                            <td><b class="text-secondary">Genre</b></td>
                            <td class="px-3"></td>
                            <td>{{ $movie['genre'] }}</td>
                        </tr>

                        <tr>
                            <td><b class="text-secondary">Durasi</b></td>
                            <td class="px-3"></td>
                            <td>{{ $movie['duration'] }}</td>
                        </tr>

                        <tr>
                            <td><b class="text-secondary">Sutradara</b></td>
                            <td class="px-3"></td>
                            <td>{{ $movie['director'] }}</td>
                        </tr>

                        <tr>
                            <td><b class="text-secondary">Rating Usia</b></td>
                            <td class="px-3"></td>
                            <td><span class="badge badge-danger">{{ $movie['age rating'] }}</span></td>
                        </tr>
                    </table>
                </div>
            </div>

            <div class="w-100 row mt-5">
                <div class= "col-6 pe-5">
                    <div class="d-flex flex-column justify-content-end align-items-end">
                        <div class="d-flex align-items-center">
                            <h3 class="text-warning me-2">9.2</h3>
                            <i class="fas fa-star text-warning"></i>
                            <i class="fas fa-star text-warning"></i>
                            <i class="fas fa-star text-warning"></i>
                        </div>
                        <small>4.414 Vote</small>
                    </div>
                </div>
                <div class="col-6 ps-5" style="border-left: 2px solid #c7c7c7">
                    <div class="d-flex align-items-center">
                        <div class="fas fa-heart text-danger me-2"></div>
                        <b>Masukan watch list</b>
                    </div>
                    <small>9.000 Orang</small>
                </div>

                <div class="d-flex w-100 bg-light mt-3">
                    <div class="dropdown">
                        <button class="btn btn-light dropdown-toggle" type="button" data-bs-toggle="dropdown"
                            aria-expanded="false">
                            Bioskop
                        </button>
                        <ul class="dropdown-menu">
                            @foreach ($listCinema['schedules'] as $schedule)

                            <li><a href="?search-cinema={{ $schedule['cinema']['id'] }}" class="dropdown-item">{{ $schedule['cinema']['name']}}</a></li>

                            @endforeach
                        </ul>
                    </div>
                    <div class="dropdown">
                        <button class="btn btn-light dropdown-toggle" type="button" data-bs-toggle="dropdown"
                            aria-expanded="false">
                            Sortir
                        </button>
                        @php
                            //ambil nilai tanda tanya ? di url :request()->get('nama-params')
                            if (request()->get('sort-price')) {
                                //kalau di url ada?short-price==
                                //cek jika nilai di url skrag asc, maka berikutnya jadi desc
                                if (request()->get('sort-price') == 'ASC') {
                                    $typePrice = 'DESC';
                                } else{
                                    $typePrice = 'ASC';
                                }
                            } else{
                                //kalau di url gaada ?sort-ptice= berarti baru pertama kali klik sortir, isi default menjadi asc
                                $typePrice = 'ASC';
                            }
                             //ambil nilai tanda tanya ? di url :request()->get('nama-params')
                            if (request()->get('sort-alfabet')) {
                                //kalau di url ada?short-price==
                                //cek jika nilai di url skrag asc, maka berikutnya jadi desc
                                if (request()->get('sort-alfabet') == 'ASC') {
                                    $typeAlfabet = 'DESC';
                                } else{
                                    $typeAlfabet = 'ASC';
                                }
                            } else{
                                //kalau di url gaada ?sort-ptice= berarti baru pertama kali klik sortir, isi default menjadi asc
                                $typeAlfabet = 'ASC';
                            }
                        @endphp
                        <ul class="dropdown-menu">
                            {{-- href="?" tanda tanya digunakan untuk mengirim query params melalui http method get atau a href. biasanya digunakan untuk search, short, limit--}}
                            <li><a href="?sort-price={{ $typePrice }}" class="dropdown-item">Harga</a></li>
                            <li><a href="?sort-alfabet={{ $typeAlfabet }}" class="dropdown-item">Alfabet</a></li>
                        </ul>
                    </div>
                </div>
                <div class="mb-5">
                    @foreach ($movie->schedules as $schedule)
                        <div class="w-100 my-3">
                            <div class="d-flex justify-content-between">
                                <div>
                                     <i class="fa-solid fa-building"></i> <b class="ms-2">{{ $schedule->cinema?->name }}</b>
                                      <br>
                                        <small class="ms-3">{{ $schedule->cinema?->location }}</small>
                                </div>
                                <div>
                                    <b>Rp. {{number_format($schedule['price'], 0, ',', ',')}}</b>
                                </div>
                            </div>


                            <div class="d-flex">
                                @foreach ($schedule['hours'] as $index=>$hours)
                                    <div class="btn btn-outline-secondary" style="cursor: pointer" onclick="selectedHour('{{ $schedule->id}}', '{{ $index}}', this)">{{$hours}}</div>
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                </div>
                <div class="w-100 p-2 bg-light text-center fixed-bottom" id="wrapBtn">
                    {{-- kalau button = kalau di a href (javascript:void(0)) --}}
                    <a href="javascript:void(0)" id="btnTicket" class="btn btn-primary"><i class=" fa-solid fa-ticket"></i> BELI TIKET</a>
                </div>
            @endsection

            @push('script')
                <script>
                    //menyimpan element sebelumnya yang pernah di klik
                    let elementBefore = null;
                    function selectedHour(scheduleId, hourId, el) {
                        //jika element sebelumnya ada, dan sekarang pindah ke element lain kliknya. ubah e;ement sebelumnya jadi putih lagi
                        if (elementBefore) {
                            //ubah styling css : style.properti
                            elementBefore.style.background = "";
                            elementBefore.style.color = "";
                            //property css kebab (border-color) di js jadi camel (borderColor)
                            elementBefore.style.borderColor = "";
                        }
                        //kasi warna ke element baru
                        el.style.background = "#112646";
                        el.style.color ="white";
                        el.style.borderColor ="#112646";
                        //update element sebelumnya pake elemeny baru
                        elementBefore = el;

                        let wrapBtn = document.querySelector("#wrapBtn");
                        let btnTicket = document.querySelector("#btnTicket");
                        //kasi warna biru ke div  wrap dan hilangkan warna abu
                        //warna abu dari 'bg-light' class bootsrap
                        wrapBtn.classList.remove('bg-light');
                        wrapBtn.style.background = "112646";
                        //siaplam route
                        let url ="{{ route('schedules.show-seats', ['scheduleId' => ':scheduleId', 'hoursId' => ':hourId']) }}"
                        .replace(':scheduleId', scheduleId) //ubah parameter (:) dengan value dari js

                        .replace(':hourId', hourId);
                        //isi url ke href btnTicket
                        btnTicket.href =url;
                        btnTicket.style.color ='white';
                    }
                </script>
