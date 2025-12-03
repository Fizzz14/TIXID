<?php

namespace App\Http\Controllers;

use App\Models\Cinema;
use App\Models\Movie;
use App\Models\Schedule;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class ScheduleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $cinemas = Cinema::all();
        $movies = Movie::all();
        // Eager loading biar akses di blade aman!
        $schedules = Schedule::with('cinema', 'movie')->get();

        return view('staff.schedule.index', compact('cinemas', 'movies', 'schedules'));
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
            'price' => 'required|numeric',
            // karena hours array, validasi itemnya: 'hours.*'
            'hours' => 'required',
        ], [
            'cinema_id.required' => 'Bioskop harus dipilih',
            'movie_id.required' => 'Film harus dipilih',
            'price.required' => 'Harga harus diisi',
            'price.numeric' => 'Harga harus diisi dengan angka',
            'hours.required' => 'Jam harus diisi minimal satu data jam',
        ]);

        $schedule = Schedule::where('cinema_id', $request->cinema_id)
                            ->where('movie_id', $request->movie_id)
                            ->first();

        if ($schedule) {
            $hours = $schedule->hours;
        } else {
            $hours = [];
        }
        // Gabungkan jam lama dengan baru
        $mergeHours = array_merge($hours, $request->hours);
        // Buang duplikat jam (misal jam sama diinput berkali-kali)
        $newHours = array_values(array_unique($mergeHours));

        $createData = Schedule::updateOrCreate([
            'cinema_id' => $request->cinema_id,
            'movie_id' => $request->movie_id,
        ], [
            'price' => $request->price,
            'hours' => $newHours,
        ]);

        if ($createData) {
            return redirect()->route('staff.schedules.index')->with('success', 'Berhasil Menambahkan Data');
        } else {
            return redirect()->back()->with('error', 'Gagal Menambahkan Data!');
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
        return view('staff.schedule.edit', compact('schedule'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'cinema_id' => 'required',
            'movie_id' => 'required',
            'price' => 'required|numeric',
            'hours' => 'required',
        ], [
            'cinema_id.required' => 'Bioskop harus dipilih',
            'movie_id.required' => 'Film harus dipilih',
            'price.required' => 'Harga harus diisi',
            'price.numeric' => 'Harga harus diisi dengan angka',
            'hours.required' => 'Jam harus diisi minimal satu data jam',
        ]);

        $schedule = Schedule::find($id);

        if ($schedule) {
            // Update data schedule
            $schedule->cinema_id = $request->cinema_id;
            $schedule->movie_id = $request->movie_id;
            $schedule->price = $request->price;

            // Proses jam tayang
            $newHours = array_values(array_unique($request->hours));
            $schedule->hours = $newHours;

            $schedule->save();

            return redirect()->route('staff.schedules.index')->with('success', 'Berhasil mengupdate data jadwal');
        } else {
            return redirect()->back()->with('error', 'Data jadwal tidak ditemukan');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $schedule = Schedule::find($id);
        if ($schedule) {
            $schedule->delete();
            return redirect()->route('staff.schedules.index')->with('success', 'Berhasil menghapus data jadwal');
        } else {
            return redirect()->route('staff.schedules.index')->with('error', 'Data jadwal tidak ditemukan');
        }
    }

    /**
     * Menampilkan data "sampah" (soft deleted)
     */
    public function trash()
    {
        $scheduleTrash = Schedule::with(['cinema', 'movie'])->onlyTrashed()->get();
        return view('staff.schedule.trash', compact('scheduleTrash'));
    }

    /**
     * Restore (pulihkan) data soft deleted
     */
    public function restore($id)
    {
        $schedule = Schedule::onlyTrashed()->find($id);
        if ($schedule) {
            $schedule->restore();
            return redirect()->route('staff.schedules.trash')->with('success', 'Berhasil mengembalikan data');
        } else {
            return redirect()->route('staff.schedules.trash')->with('error', 'Data tidak ditemukan');
        }
    }

    /**
     * Hapus permanen data soft deleted
     */
    public function deletePermanent($id)
    {
        $schedule = Schedule::onlyTrashed()->find($id);
        if ($schedule) {
            $schedule->forceDelete();
            return redirect()->route('staff.schedules.trash')->with('success', 'Berhasil menghapus seutuhnya');
        } else {
            return redirect()->route('staff.schedules.trash')->with('error', 'Data tidak ditemukan');
        }
    }

    /**
     * Mengambil data untuk DataTables
     */
    public function datatables(Request $request)
    {
        if ($request->ajax()) {
            $schedules = Schedule::with(['cinema', 'movie']);

            return DataTables::of($schedules)
                ->addIndexColumn()
                ->filter(function ($instance) use ($request) {
                    if (!empty($request->get('search')['value'])) {
                        $instance->whereHas('cinema', function($q) use ($request) {
                            $q->where('name', 'like', '%' . $request->get('search')['value'] . '%');
                        })
                        ->orWhereHas('movie', function($q) use ($request) {
                            $q->where('title', 'like', '%' . $request->get('search')['value'] . '%');
                        })
                        ->orWhere('price', 'like', '%' . $request->get('search')['value'] . '%');
                    }
                })
                ->addColumn('cinema_name', function($schedule) {
                    return $schedule->cinema ? $schedule->cinema->name : '-';
                })
                ->addColumn('movie_title', function($schedule) {
                    return $schedule->movie ? $schedule->movie->title : '-';
                })
                ->addColumn('price', function($schedule) {
                    return 'Rp. ' . number_format($schedule->price ?? 0, 0, ',', '.');
                })
                ->addColumn('hours_list', function($schedule) {
                    if (!$schedule->hours || empty($schedule->hours)) {
                        return '-';
                    }

                    $hoursList = '<ul>';
                    foreach ($schedule->hours as $hour) {
                        $hoursList .= '<li>' . $hour . '</li>';
                    }
                    $hoursList .= '</ul>';

                    return $hoursList;
                })
                ->addColumn('action', function($schedule) {
                    $btnEdit = '<a href="' . route('staff.schedules.edit', $schedule->id) . '" class="btn btn-primary">Edit</a>';
                    $btnDelete = '<form action="' . route('staff.schedules.destroy', $schedule->id) . '" method="post" style="display:inline-block; margin-left: 5px;">
                        ' . csrf_field() . '' . method_field('DELETE') . '<button class="btn btn-danger" onclick="return confirm(&quot;Yakin ingin menghapus?&quot;)">Hapus</button> </form>';

                    return '<div class="d-flex">' . $btnEdit . $btnDelete . '</div>';
                })
                ->rawColumns(['hours_list', 'action'])
                ->make(true);
        }
    }
}
