<?php

namespace App\Http\Controllers;

use App\Models\Emp_medical_balance;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;

class MedicalBalanceController extends Controller
{
    // Medical Manage
    public function index_manage(Request $request)
    {
        $query = Emp_medical_balance::query();

        // Filter by user_id
        if ($request->has('user_id') && $request->user_id !== '1') {
            $query->where('user_id', $request->user_id);
        }

        // Initialize $year variable
        $year = null;

        // Filter by year
        if ($request->has('year') && $request->year !== '') {
            $year = $request->year;
            $query->where('periode', $year);
        } else {
            // Jika tidak ada filter tahun, ambil data untuk tahun saat ini
            $year = Carbon::now()->year;
            $query->where('periode', $year);
        }

        $medBalance = $query->get();
        $user = User::all();
        $currentYear = Carbon::now()->year;
        $years = range($currentYear, $currentYear - 10);


        return view('medical_reimbursement.manage.index', ['medBalance' => $medBalance, 'user' => $user, 'years' => $years]);
    }

    public function add_balance(Request $request)
    {
        $request->validate([
            'input_user_id' => 'required',
            'input_balance' => 'required',
            'input_periode' => 'required',
        ]);

        $year = $request->input_periode;
        $ExpirationDate = $year . '-12-31';

        // Membuat entri baru dalam tabel Medicals
        $medBalance = new Emp_medical_balance();
        $medBalance->user_id = $request->input_user_id;
        $medBalance->medical_balance = $request->input_balance;
        $medBalance->initial_balance = $request->initial_balance;
        $medBalance->medical_deducted = $request->input_deducted;
        $medBalance->periode = $request->input_periode;
        $medBalance->expiration = $ExpirationDate;
        $medBalance->save();

        return redirect()->back()->with('success', 'Medical Balance Add Success.');
    }

    public function delete_balance($id)
    {
        Emp_medical_balance::where('id', $id)->delete();

        return response()->json(['message' => 'Youve Successfully Deleted Medical Balance. ']);
    }

    public function edit_balance(Request $request, $id)
    {
        $request->validate([
            'input_edit_balance' => 'required',
        ]);

        // Membuat entri baru dalam tabel Medicals
        $medBalance = Emp_medical_balance::where('id', $id)->first();
        $userName = $medBalance->user->name;

        $medBalance->medical_balance = $request->input_edit_balance;
        $medBalance->initial_balance = $request->initial_balance;
        $medBalance->medical_deducted = $request->input_edit_deducted;
        $medBalance->save();

        return redirect()->back()->with('success', "You've Successfully Edited $userName Medical Balance. ");
    }
}
