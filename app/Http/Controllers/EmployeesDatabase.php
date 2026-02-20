<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use App\Exports\MasterDataExport;
use App\Models\Employees_resume;
use App\Models\Users_detail;

class EmployeesDatabase extends Controller
{
    public function index(Request $request)
    {
        $status = $request->query('status');
        $positionIds = $request->query('position_id') ? explode(',', $request->query('position_id')) : [];

        // Start building the query
        $query = Users_detail::query();

        if (!empty($positionIds)) {
            $query->whereIn('position_id', $positionIds);
        }

        if ($status) {
            if ($status === 'Active') {
                $query->where('status_active', 'Active');
            } elseif ($status === 'nonActive') {
                $query->where('status_active', 'nonActive');
            }
        }

        $listUserIds = $query->pluck('user_id')->toArray();

        $users = User::whereIn('id', $listUserIds)
        ->has('resume')
        ->get();

        return view('management.database.employees', ['users' => $users]);
    }

    public function cv_preview($id)
    {
        $getResume = User::find($id);
        return view('management.database.preview', ['getResume' => $getResume]);
    }

    public function exportData()
    {
        // Ambil data dari tabel user
        $users = User::with('users_detail.department','users_detail.position')->get();

        // Ambil data dari tabel users_detail
        $usersDetail = Users_detail::all();

        return (new MasterDataExport($users, $usersDetail))->toResponse(request());
    }
}
