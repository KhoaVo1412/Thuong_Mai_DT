<?php

namespace App\Http\Controllers;

use App\Models\Duty;
use App\Models\Farm;
use App\Models\HumanCheckin;
use App\Models\ImportData;
use App\Models\VehicleCheckin;
use Illuminate\Http\Request;

class DashBoardController extends Controller
{
    public function dashboard(Request $req)
    {
        // $allpersons = ImportData::count();
        // $persons = ImportData::where('tt_nv', 1)->count();
        // $personOff = ImportData::where('tt_nv', 0)->count();
        // $duty = Duty::where('duty_status', '=', 'Hoạt động')->count();
        // $department = Farm::where('farm_status', '=', 'Hoạt động')->count();
        // $humancheckin = HumanCheckin::where('action_type', 'update')->count();
        // $vehiclecheckin = VehicleCheckin::count();
        // dd($allpersons);
        return view('admin.dashboard');
        // return view('admin.dashboard', [
        //     'allpersons' => $allpersons,
        //     'persons' => $persons,
        //     'personOff' => $personOff,
        //     'duty' => $duty,
        //     'department' => $department,
        //     'humancheckin' => $humancheckin,
        //     'vehiclecheckin' => $vehiclecheckin,
        // ]);
    }
}
