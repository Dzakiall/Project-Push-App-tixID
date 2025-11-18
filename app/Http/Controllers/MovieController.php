<?php
namespace App\Http\Controllers;

use App\Models\Movie;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\MovieExport;
use Yajra\DataTables\Facades\DataTables;

class MovieController extends Controller
{

    public function home()
    {
        // format pencarian data : where('colum', 'operator
        // operator yang digunakan : < kurang dari | > lebi', 'value')
        // jika operator ==/= operator bisa TIDAK DITULISh dari |<> tidak sama dengan
        // format mengurutkan data : orderBy('column', 'DESC/ASC') -> DESC z-a/9-0, ASC a-z/0-9
        // get() : mengambil seluruh data HASIL FILTER / hanya bisa mengambil data yang sudah di filter
        // all() : mengambil seluruh data
        // first() : mengambil satu data dari hasil filternya
        // limit(value) : mengambil data dengan jumlah tertentu
        $movies = Movie::where('actived', 1)->orderBy('created_at', 'DESC')->limit(4)->get();
        return view('home', compact('movies'));
    }

    public function homeAllMovie(Request $request)
    {

        //ambil data dari inout name="search_movie"
        $title = $request->search_movie;
        //kalau search_movie ngga kosong, cari data

        if ($title !=""){

            //operator like: mencrau data yang mirip/mengandung kata tertentu
            //% digunakan untuk mengaktifkan like
            //%kata : mencari kata belakang
            //kata%: mencari kata depan
            //%kata%: mencari kata depan, tengah dan belakang

            $movies = Movie::where('title', 'LIKE', '%'.$title.'%')->where('actived, 1')->orderBy('created_at', 'DESC')->get();

        } else{
            $movies = Movie::where('actived', 1)->orderBy('created_at', 'DESC')->get();
        }

        return view('movies', compact('movies'));
    }

    public function movieSchedules($movie_id, Request $request)
    {
        $sortPrice = $request['sort-price'];
        if ($sortPrice) {
            $movie = Movie::where('id', $movie_id)->with(['schedules'=> function($q) use($sortPrice){
                $q->orderBy('price', $sortPrice);
                }, 'schedules.cinema'])->first();
        } else{
             // mengambil relasi didalam relasi
        // relasi cinema ada di schedule -> schedules.cinema (.)
        $movie = Movie::where('id', $movie_id)->with(['schedules', 'schedules.cinema'])->first();

        // dd($movie);
        }

        // $searchCinema = $request['search-cinema'];
        // if ($searchCinema) {
        //     //whereHas ('namerelasu) mengambil data utama hanya jika memiliki relasi uni
        //     //whereHas('namerelasi, function($q){}) : mengambil data utama hanya jika memiliki relasi
        //     //ini dan data pada relasiya memiliki kriteria tertentu
        //     $movie = Movie::where('id', $movie_id)->with(['schedules', 'schedules.cinema'])->whereHas
        //     ('schedules', function($q) use($searchCinema){
        //         //ambil data movie yang memiliki data schedules dan data schedules bagian cinema_id nya sesuai dengan $searchCinema
        //         //'cinema_id yang dimaksud disini cinema id yang dimiliku model schedules karena $q mewakilkan schedules
        //         $q->where('cinema_id', $searchCinema);
        //     })->first();
        // }
        $sortAlfabet = $request['sort-alfabet'];
        if ($sortAlfabet == 'ASC') {
            //ambil collection : hasil dari gt, first, all
            //$movie->schedules mengacu ke data relasi schedules
            //sortBy :  mengeurutkan collection ASC, orderby : mengurutkan query elequment
            $movie->schedules = $movie->schedules->sortBy(function($schedule) {
                return $schedule->cinema->name;//mengurutkan berdasarkan name dari relasi cinema, dat yg di kembalikan yang sudah diurutkan ASC dari name di cinema
            })->values();
        } elseif ($sortAlfabet == 'DESC') {
            //kalau sortAlfabet bukan ASC berarti DESC gunakan sortByDesc untuk mengurutkan seacara desc
            $movie->schedules = $movie->schedules->sortByDesc(function($schedule){
                return $schedule->cinema->name;
            })->values();//ambil ulang data dari collevtions
        }

          $searchCinema = $request['search-cinema'];
        if ($searchCinema) {
            //filter collection
            $movie->schedules = $movie->schedules->where('cinema_id', $searchCinema)->values();
        }
        //list untuk dropdown bioskop, data murni yang tidak terfilter/sort apapun
        $listCinema = Movie::where('id', $movie_id)->with(['schedules', 'schedules.cinema'])->first();

        return view('schedule.detail-film', compact('movie', 'listCinema'));



       return view('schedule.detail-film', compact('movie'));
    }

    public function index()
    {
        $movies = Movie::all();
        return view('admin.movie.index', compact('movies'));
    }

    public function create()
    {
        return view('admin.movie.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'duration' => 'required',
            'genre' => 'required',
            'director' => 'required',
            'age_rating' => 'required|numeric',
            'poster' => 'required|mimes:jpeg,jpg,png,svg,webp',
            'description' => 'required|min:15'
        ], [
            'title.required' => 'Judul film wajib diisi!',
            'genre.required' => 'Genre film wajib diisi!',
            'director.required' => 'Director film wajib diisi!',
            'age_rating.required' => 'Minimal usia wajib diisi!',
            'age_rating.numeric' => 'Minimal usia wajib diisi dengan angka',
            'poster.required' => 'Poster film wajib diisi!',
            'poster.mimes' => 'File hanya boleh bertipe JPG/JPEG/PNG/SVG/WEBP',
            'description.required' => 'Sinopsis film wajib diisi'
        ]);

        $poster = $request->file('poster');
        $namaPoster = Str::random(5) . "-poster." . $poster->getClientOriginalExtension();
        $path = $poster->storeAs('movies', $namaPoster, 'public');

        $createMovies = Movie::create([
            'title' => $request->title,
            'genre' => $request->genre,
            'duration' => $request->duration,
            'description' => $request->description,
            'director' => $request->director,
            'age_rating' => $request->age_rating,
            'poster' => $path,
            'actived' => 1,
        ]);

        if ($createMovies) {
            return redirect()->route('admin.movies.index')->with('success', 'Data film berhasil ditambahkan');
        } else {
            return redirect()->back()->with('error', 'Gagal! silahkan coba lagi');
        }
    }

    public function show(Movie $movie)
    {
        //
    }

    public function edit($id)
    {
        $movie = Movie::findOrFail($id);
        return view('admin.movies.edit', compact('movie'));
    }

    public function destroy($id)
    {

        $deleteData = Movie::where('id', $id)->delete();
        if($deleteData) {
            return redirect()->route('admin.movies.index')->with('success', 'Berhasil menghapus Data!');
        } else {
            return redirect()->back()->with('failed', 'Gagal! Silahkan coba lagi');
        }

    }


    public function update(Request $request, $id)
    {
        $request->validate([
            'title' => 'required',
            'duration' => 'required',
            'genre' => 'required',
            'director' => 'required',
            'age_rating' => 'required|numeric',
            'poster' => 'mimes:jpeg,jpg,png,svg,webp',
            'description' => 'required|min:15'
        ], [
            'title.required' => 'Judul film wajib diisi!',
            'genre.required' => 'Genre film wajib diisi!',
            'director.required' => 'Director film wajib diisi!',
            'age_rating.required' => 'Minimal usia wajib diisi!',
            'age_rating.numeric' => 'Minimal usia wajib diisi dengan angka',
            'poster.mimes' => 'File hanya boleh bertipe JPG/JPEG/PNG/SVG/WEBP',
            'description.required' => 'Sinopsis film wajib diisi'
        ]);

        $movie = Movie::findOrFail($id);

        if ($request->hasFile('poster')) {
            if ($movie->poster && Storage::disk('public')->exists($movie->poster)) {
                Storage::disk('public')->delete($movie->poster);
            }
            $poster = $request->file('poster');
            $namaPoster = Str::random(5) . "-poster." . $poster->getClientOriginalExtension();
            $path = $poster->storeAs('movies', $namaPoster, 'public');
            $movie->poster = $path;
        }

        $movie->title = $request->title;
        $movie->genre = $request->genre;
        $movie->duration = $request->duration;
        $movie->description = $request->description;
        $movie->director = $request->director;
        $movie->age_rating = $request->age_rating;
        $movie->actived = 1;

        if ($movie->save()) {
            return redirect()->route('admin.movies.index')->with('success', 'Data film berhasil diubah');
        } else {
            return redirect()->back()->with('error', 'Gagal! silahkan coba lagi');
        }
    }
    public function patch($id){

        $movies = Movie::findOrFail($id);
        if($movies->actived == 1){
            $movies->actived = 0;
            $movie = $movies->save();

            if($movie){
                return redirect()->route('admin.movies.index')->with('success', 'Film berhasil dinonaktifkan');
            }else{
                return redirect()->back()->with('error', 'Gagal! silahkan coba lagi');
            }
        }else{
            $movies->actived = 1;
            $movie = $movies->save();

            if($movie){
                return redirect()->route('admin.movies.index')->with('success', 'Film berhasil diaktifkan');
            }else{
                return redirect()->back()->with('error', 'Gagal! silahkan coba lagi');
            }
        }

    }
    public function dataForDatatables()
    {
        //siapkan query elequeement dari model Movie
        $movies = Movie::query();
        //data tables::ofmovoes menyapkan daya untuk datatables data diambil dati $movies
        return DataTables::of($movies)
        ->addIndexColumn()//Memberikan nonor 123 dst di column tabe
        //addColumn(); menambahkan data selain dari table movies digunakan untuk button aksi dan darta yang perlu di manipulasi
        ->addColumn('imgPoster', function($data) {
            $urlImage = asset('storage') . "/" . $data['poster'];
            //menambahkan data baru bernama imgPoster debgab hasil tag img yang link nya udah nyambung ke storage "' untuk konten ke variable
            return '<img src="'. $urlImage .'" style="width:150px;">';
        })
        ->addColumn('activedBadge', function($data){
            //membuat data activedData yang akan mengembalikan badge warna sesuai setatus
            if ($data->actived == 1){
                return '<span class="badge badge-success">Aktif</span>';
            } else {
                return '<span class="badge badge-secondary">Non Aktif</span>';
            }
        })
        ->addColumn('buttons', function($data){
            $btnDetail = ' <button onclick="showModal('. $data .') class="btn btn-secondary">Detail</button>';
            $btnEdit = ' <a href="' . route('admin.movies.edit', $data['id']) .'" class="btn btn-primary">Edit</a>';
            $btnDelete = '<form class="me-2" action="'. route('admin.movies.delete', $data['id']) .'" method="post">'.  csrf_field('DELETE') . method_field('DELETE') .  '<button type="submit" class="btn btn-danger ms-2">Hapus</button> </form>';
             $btnNonaktif = '';
            if ($data->actived == 1) {
                $btnNonaktif = '
                    <form action="' . route('admin.movies.patch', $data->id) . '" method="POST" style="display:inline-block;">
                        ' . csrf_field() . '
                        ' . method_field('PATCH') . '
                        <button type="submit" class="btn btn-dark mb-2">Nonaktifkan</button>
                    </form>
                ';
            }

            // gabungkan semua tombol dalam div biar rapi
            return '<div class="d-flex justify-content-center">' .
                $btnDetail . $btnEdit . $btnDelete . $btnNonaktif .
            '</div>';
        })
        ->rawColumns(['imgPoster', 'activedBadge', 'buttons'])
        ->make(true);


    }

    public function exportExcel()
    {
        $fileName = 'data-film.xlsx';
        return Excel::download(new MovieExport, $fileName);
    }

    public function dataChart()
    {
        $movieActive = Movie::where('actived', 1)->count();
        $movieNonActive = Movie::where('actived', 0)->count();

        $labels = ['Film Aktif', 'Film Non-Aktif'];
        $data = [$movieActive, $movieNonActive];

        return response()->json([
            'labels' => $labels,
            'data' => $data
        ]);
    }

}

?>
