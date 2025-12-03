<?php

namespace App\Http\Controllers;

use App\Models\Cinema;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\excel;
use App\Exports\CinemaExport;
use Yajra\DataTables\Facades\DataTables;
use App\Models\Schedule;

class CinemaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $cinemas = Cinema::all();
        return view('admin.cinema.index', compact('cinemas'));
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
            'name' => 'required|min:3',
            'location' => 'required|min:3',
        ] , [
            'name.required' => 'Nama bioskop wajib diisi',
            'name.min' => 'Nama bioskop minimal 3 karakter',
            'location.required' => 'Alamat bioskop wajib diisi',
            'location.min' => 'Alamat bioskop minimal 3 karakter',
        ]);

        $createCinema = Cinema::create([
            'name' => $request->name,
            'location' => $request->location,
        ]);

        if($createCinema){
            return redirect()->route('admin.cinemas.index')->with('success', 'Data bioskop berhasil ditambahkan');
        } else {
            return redirect()->back()->with('error', 'Data bioskop gagal ditambahkan');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Cinema $cinema)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $cinema = Cinema::find($id);
        return view('admin.cinema.edit', compact('cinema'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|min:3',
            'location' => 'required|min:3',
        ] , [
            'name.required' => 'Nama bioskop wajib diisi',
            'name.min' => 'Nama bioskop minimal 3 karakter',
            'location.required' => 'Alamat bioskop wajib diisi',
            'location.min' => 'Alamat bioskop minimal 3 karakter',
        ]);

        $updateCinema = Cinema::where('id', $id)->update([
            'name' => $request->name,
            'location' => $request->location,
        ]);

        if($updateCinema){
            return redirect()->route('admin.cinemas.index')->with('success', 'Data bioskop berhasil diupdate');
        } else {
            return redirect()->back()->with('error', 'Data bioskop gagal diupdate');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $deleteData = Cinema::where('id', $id)->delete();
        if($deleteData){
            return redirect()->route('admin.cinemas.index')->with('success', 'Data bioskop berhasil dihapus');
        } else {
            return redirect()->back()->with('error', 'Data bioskop gagal dihapus');
        }
    }
    public function export()
    {
        // nama file yang akan di unduh
        $fileName = 'data-bioskop.xlsx';
        // proses unduh
        return excel::download(new CinemaExport, $fileName);
    }

    public function trash()
    {
        $cinemaTrash = Cinema::onlyTrashed()->get();
        return view('admin.cinema.trash', compact('cinemaTrash'));
    }

    public function restore($id)
    // restore() → mengembalikan data yang sudah dihapus (menghapus nilai tanggal pada deleted_at)
    {
        $cinema = Cinema::onlyTrashed()->find($id);
        $cinema->restore();
        return redirect()->route('admin.cinemas.trash')->with('success', 'Berhasil mengembalikan data');
    }

    public function deletePermanent($id)
    // forceDelete() → menghapus data secara permanen, data dihilangkan bahkan dari databasenya
    {
        $cinema = Cinema::onlyTrashed()->find($id);
        $cinema->forceDelete();
        return redirect()->route('admin.cinemas.trash')->with('success', 'Berhasil menghapus seutuhnya');
    }

    public function datatables() {
        $cinemas = Cinema::query();
        return DataTables::of($cinemas)->addIndexColumn()->addColumn('action', function($cinema){
            $btnEdit = '<a href="' . route('admin.cinemas.edit', $cinema->id) . '" class="btn btn-info">Edit</a>';
            $btnDelete = '<form action="' . route('admin.cinemas.delete', $cinema->id) . '" method="post" style="display:inline-block">
            ' . csrf_field() . '' . method_field('DELETE') . '<button class="btn btn-danger">Hapus</button> </form>';
            return '<div class="d-flex justify-content-center align-items-center gap-2">' . $btnEdit . $btnDelete . '</div>';
        })->rawColumns(['action'])->make(true);
    }

        public function cinemaList()
    {
        $cinemas = Cinema::all();
        return view('schedule.cinemas', compact('cinemas'));
    }

        public function cinemaSchedules($cinema_id)
        {
            $schedules = Schedule::where('cinema_id', $cinema_id)->with('movie')->whereHas('movie', function($q) {
                $q->where('actived', 1);
            })->get();
            return view('schedule.cinema-schedules', compact('schedules'));

        }

}
