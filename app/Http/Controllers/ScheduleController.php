<?php

namespace App\Http\Controllers;
use App\Models\Cinema;
use App\Models\Movie;
use App\Models\Schedule;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\SoftDeletes;

class ScheduleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $cinemas = Cinema::all();
        $movies = Movie::all();

        //with(): mengambil data detail dari relas, tidak hanya idnya
        //isi sidalam with diambil dari nama fungsi di model
        $schedules =Schedule::with(['cinema', 'movie'])->get();
        return view('staff.promo.schedule.index', compact('cinemas', 'movies', 'schedules'));

    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'cinema_id' => 'required',
            'movie_id' => 'required',
            'price' =>  'required|numeric',
            //validasi item array(.) validasi index ke berapa pun(*)
            'hours.*' => 'required|date_format:H:i'
        ], [
            'cinema_id.required' => 'Bioskop harus dipilih',
            'movie_id.required' => 'Film harus dipilih',
            'price.required' => 'Harga harus diisi',
            'price.numeric' => 'Harga harus diisi dengan angka',
            'hours.*.required' => 'Jam tayang harus diisi minimal satu data',
            'hours.*.date_format' => 'Jam tayang harus diisi dengan jam:menit'
        ]);

        //pengecekan data berdasara=jab cinema_id dan movie_id lalu di ambil hours nya
        //value['hours] hanya perlu mengambul data hours tidak perlu data lain
        $hours = Schedule::where('cinema_id', $request->cinema_id)->where('movie_id', $request->movie_id)->value('hours');

        $hoursBefore = $hours ?? [];
        //jika data belum ada $hours akan NULL adar tetap array gunakan tenary
        //jika $hours ada isinya ambil kalau null buat array kosong
        //gabungkan hours sebelumna denagan yag beru ditambahkan

        $mergeHours = array_merge($hoursBefore, $request->hours);
        //hilangkan jam yang duplikat , gunakan array ini untuk database

        $newHours = array_unique($mergeHours);

        //updateOrCreate() : jika cinema_id dan movie_id uda ada du schedule (update data price dan hours ) kalau gaaada create semua
        $createData = Schedule::updateOrCreate([
            'cinema_id' => $request->cinema_id,
            'movie_id' => $request->movie_id,

        ],[
            'price' => $request->price,
            'hours' => $newHours,
        ]);

        if ($createData) {
            return redirect()->route('staff.schedules.index')->with('success', 'Berhasil menambahkan data!');
        } else {
            return redirect()->back()->with('error', 'Gagal lagi coba lagi');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Schedule $schedule)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $schedule = Schedule::where('id', $id)->with(['cinema', 'movie'])->first();
        return view('staff.promo.schedule.edit', compact('schedule'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Schedule $schedule)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
        {
            $schedule = Schedule::findOrFail($id);
            $schedule->delete();

            return redirect()->route('staff.schedules.index')->with('success', 'Jadwal berhasil dipindahkan ke sampah!');
        }


    public function trash()
    {
        $scheduleTrash = Schedule::with(['cinema', 'movie'])->onlyTrashed()->get();
        return view('staff.promo.schedule.trash', compact('scheduleTrash'));
    }

    public function restore($id)
    {
        $schedule = Schedule::onlyTrashed()->findOrFail($id);
        $schedule->restore();

        return redirect()->route('staff.schedules.trash')->with('success', 'Jadwal Berhasil Dikembalikan!');
    }

    public function forceDelete($id)
    {
        $schedule = Schedule::onlyTrashed()->findOrFail($id);
        $schedule->forceDelete();

        return redirect()->route('staff.schedules.trash')->with('success', 'Jadwal berhasil Dihapus Permanen!');
    }
}

