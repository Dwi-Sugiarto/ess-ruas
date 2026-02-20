<?php

namespace App\Http\Controllers;

use App\Exports\ExitClearancePrint;
use App\Models\Cutoffdate;
use App\Models\Financial_password;
use App\Models\Timesheet;
use App\Models\Timesheet_approval_cutoff_date;
use App\Models\Timesheet_approver;
use App\Models\User;
use App\Models\Users_detail;
use App\Models\API_key;
use App\Models\Department;
use App\Models\Setting;
use App\Models\Position;
use App\Models\Third_party_password;
use App\Models\Users_fingerprint;
use DateTime;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\Hash;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpWord\TemplateProcessor;
use Ilovepdf\Ilovepdf;
use Exception;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Validator;
use Maatwebsite\Excel\Facades\Excel;

class HrController extends Controller
{
	public function index()
    {
        // Department
        $department = Department::all() ?? collect();

        // Cutoff Date Timesheet Submission
        $Cutoffdate = Cutoffdate::all() ?? collect();

        // Position, Users & Approvers
        $users = User::all() ?? collect();
        $position = Position::all() ?? collect();
        $approvers = Timesheet_approver::all() ?? collect();

        // DEFAULT Approvers (with fallback null)
        $Default_Approve1 = Timesheet_approver::find(29); // returns null if not found
        $Default_Approve2 = Timesheet_approver::find(28);

        // Admin Approvers
        $reimburse_admin = Timesheet_approver::find(65);
        $medical_admin = Timesheet_approver::find(99);

        // Export Settings
        $setting_export_ts = Setting::find(1);
        $setting_export_reimburse = Setting::find(2);

        // CC Emails
        $cc_email = Setting::find(3);

        // User Fingerprints
        $usersFingerprint = Users_fingerprint::all() ?? collect();

        return view('hr.compliance.main', [
            'cutoffDate' => $Cutoffdate,
            'approver' => $approvers,
            'user' => $users,
            'Default1' => $Default_Approve1,
            'Default2' => $Default_Approve2,
            'usersFingerprint' => $usersFingerprint,
            'users' => $users, // This is already passed as 'user', you can remove one if not needed
            'export_ts' => $setting_export_ts,
            'export_reimburse' => $setting_export_reimburse,
            'position' => $position,
            'cc_email' => $cc_email,
            'reimburse_admin' => $reimburse_admin,
            'medical_admin' => $medical_admin,
            'department' => $department
        ]);
    }

	public function update_regulation(Request $request)
    {
        // Validate the incoming request data
        $request->validate([
            // Add your validation rules here
        ]);

        // Processing department approvers
        foreach ($request->all() as $key => $value) {
            // Check if the key starts with 'approvers' indicating it's a department approver
            if (strpos($key, 'approvers') === 0) {
                $approverId = substr($key, strlen('approvers')); // Extract the ID from the key
                // Update the Timesheet_approver record with the extracted ID
                Timesheet_approver::where('id', $approverId)->update(['approver' => $value]);
            }
        }

        if($request->Default_FA && $request->Default_PA){
            // Update default approvers
            Timesheet_approver::where('id', 29)->update(['approver' => $request->Default_FA]);
            Timesheet_approver::where('id', 28)->update(['approver' => $request->Default_PA]);
        }

        if($request->reimburse_admin && $request->medical_admin){
            // Update Reimburse & Medical Admin
            Timesheet_approver::where('id', 65)->update(['approver' => $request->reimburse_admin]);
            Timesheet_approver::where('id', 99)->update(['approver' => $request->medical_admin]);
        }

        if($request->export_ts && $request->export_reimburse && $request->email_cc){
            // Update Export TS
            Setting::where('id', 1)->update(['user_id' => $request->export_ts]);

            // Update Export Reimburse
            Setting::where('id', 2)->update(['position_id' => $request->export_reimburse]);

            // Update CC Emails
            Setting::where('id', 3)->update(['user_id' => $request->email_cc]);
        }

        return redirect()->back()->with('success', 'Compliance Edit Success');
    }

    public function update_cutoffdate(Request $request)
    {
        foreach ($request->input('cutoff_dates', []) as $key => $value) {
            $cutoffDate = CutoffDate::find($key); // Assuming $key is the ID of the CutoffDate record

            if ($cutoffDate) {
                $cutoffDate->start_date = $value['start_date'];
                $cutoffDate->closed_date = $value['closed_date'];

                if($cutoffDate->id == 5){
                    // Convert the time strings to DateTime objects
                    $startTime = DateTime::createFromFormat('H:i', $value['start_date']);
                    $closedTime = DateTime::createFromFormat('H:i', $value['closed_date']);

                    // Calculate the difference
                    $interval = $startTime->diff($closedTime);

                    // Convert the difference to seconds
                    $seconds = ($interval->h * 3600) + ($interval->i * 60) + $interval->s;

                    // Set the amount as the difference in seconds
                    $cutoffDate->amount = $seconds;
                }

                $cutoffDate->save();
            }
        }

        return redirect()->back()->with('success', 'Compliance Edit Success');
    }

    public function add_new_approver(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'user_name' => 'sometimes',
            'department' => 'sometimes',
            'setAs' => 'required'
        ]);

        if ($validator->fails()) {
            return response()->json(['error' => $validator->errors()]);
        }

        $setAs = $request->setAs;
        $desc = "";
        if ($setAs == 1) {
            $desc = "Director Level";
        } else {
            $desc = "Reviewer"; // Or any other default description
        }
        // Create Timesheet_approver record
        Timesheet_approver::create([
            'department_id' => $request->department,
            'approver_level' => $desc,
            'approver' => $request->user_name,
            'group_id' => $request->setAs,
        ]);

        return redirect()->back()->with('success', 'Compliance Edit Success');
    }

    public function remove_approver($userId)
    {
        // List of user IDs to set values to null instead of deleting
        $retainIds = ['10', '15', '20', '25', '28', '29', '40', '45', '50', '55', '60', '65', '99'];

        // Find the timesheet approver by ID
        $approver = Timesheet_approver::find($userId);

        // Check if the timesheet approver exists
        if ($approver) {
            if (in_array($userId, $retainIds)) {
                // Set the approver's values to null
                $approver->approver = null;

                // Save the changes to the database
                $approver->save();

                // Redirect back with a success message
                return redirect()->back()->with('success', 'User\'s approver values have been successfully removed.');
            } else {
                // Delete the timesheet approver
                $approver->delete();

                // Redirect back with a success message
                return redirect()->back()->with('success', 'User has been successfully removed from the group.');
            }
        }

        // If the timesheet approver does not exist, redirect back with a failure message
        return redirect()->back()->with('failed', 'User not found or already removed from the group.');
    }

	public function exit_clear()
	{

		$user = User::with('users_detail')
			->whereHas('users_detail', function ($query) {
				$query->whereNull('resignation_date');
			})->get();

		$data = User::with('users_detail')
			->whereHas('users_detail', function ($query) {
				$query->whereNotNull('resignation_date');
			})->get();

		// $userall = User::with('users_detail')->first();
		return view('hr.exit_clearance.exit_main', ['data' => $data, 'us_List' => $user,]);
	}

	public function print($id)
	{
		$user = User::with('users_detail')->findOrFail($id);
		$templatePath = public_path('exitclearance_temp.docx');


		$positionName = $user->users_detail->position->position_name ?? '';
		$bulan = date('F');

		$daftarBulan = [
			'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
			'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
		];

		$templateProcessor = new TemplateProcessor($templatePath);
		$templateProcessor->setValue('name', $user->name);
		$templateProcessor->setValue('emp_id', $user->users_detail->employee_id);
		$templateProcessor->setValue('position', $positionName);
		$templateProcessor->setValue('no_ID', $user->users_detail->usr_id_no);
		$templateProcessor->setValue('D', date('d'));
		$templateProcessor->setValue('M', $daftarBulan[date('n') - 1]);
		$templateProcessor->setValue('Y', date('Y'));

		// Simpan file Word
		$outputPath = public_path('Exit Clearance ' . $user->name . '.docx');
		$templateProcessor->saveAs($outputPath);

		return response()->download($outputPath)->deleteFileAfterSend(true);
	}


	public function resign_emp(Request $request)
	{
		// Validasi input jika diperlukan
		$request->validate([
			'inputUser' => 'required',
			'resign_date' => 'required|date',
		]);

		// Ambil data input dari form
		$userId = $request->inputUser;
		$resignDate = $request->resign_date;

		// Cari objek Users_detail berdasarkan user_id
		$userDetail = Users_detail::where('user_id', $userId)->first();

		if ($userDetail) {
			// Update kolom status_active dan resignation_date
			$userDetail->status_active = 'nonActive';
			$userDetail->resignation_date = $resignDate;
			$userDetail->save();

			// Berhasil, lakukan redirect atau respons sesuai kebutuhan
			return redirect()->back()->with('success', 'Data berhasil disimpan.');
		} else {
			// User tidak ditemukan, lakukan redirect atau respons sesuai kebutuhan
			return redirect()->back()->with('error', 'User tidak ditemukan.');
		}
	}

	public function add_user_fingerprint(Request $request)
	{
		$request->validate([
			'user_name' => 'required',
			'f_id' => 'required',
		]);

		// Check if a record already exists for the user_id
		$validation = Users_fingerprint::where('user_id', $request->user_name)->exists();

		if (!$validation) {
			Users_fingerprint::create([
				'user_id' => $request->user_name,
				'fingerprint_id' => $request->f_id
			]);

			return response()->json(['success' => 'Fingerprint data has been added!']);
		}

		return response()->json(['error' => 'Fingerprint data already exists for this user.']);
	}

	public function delete_user_fingerprint($id)
	{
		$userFingerprint = Users_fingerprint::find($id);
		$usersName = $userFingerprint->user->name;

		if ($userFingerprint) {
			$userFingerprint->delete();
			return redirect()->back()->with('success', "$usersName Fingerprint has been successfully deleted!");
		}
		return redirect()->back()->with('error', "$usersName Fingerprint not found or already deleted!");
	}

    // public function import()
    // {
    //     // Specify the path to the file
    //     $filePath = public_path('data_lama.xlsx');

    //     // Load the spreadsheet
    //     $spreadsheet = IOFactory::load($filePath);

    //     // Get the active sheet
    //     $sheet = $spreadsheet->getActiveSheet();
    //     $rows = $sheet->toArray();

    //     foreach ($rows as $key => $row) {

    //         if ($key === 0) continue; // Skip the header row

    //         $usr_id = $row[0];
    //         $employee_id = $row[1];
    //         $name = $row[2];
    //         $email = $row[3];
    //         $usr_dob_raw = DateTime::createFromFormat('d/m/Y', $row[4]); // Assuming $usr_dob is in format d/m/Y like 13/09/1999
    //         // Convert the date to the desired format (Y-m-d)
    //         $usr_dob = $usr_dob_raw->format('Y-m-d');
    //         $usr_birth_place = $row[5];
    //         $hired_date_raw = DateTime::createFromFormat('d/m/Y', $row[6]);
    //         $hired_date = $hired_date_raw->format('Y-m-d');
    //         $usr_gender = $row[7];
    //         $usr_merital_status = $row[9];
    //         $usr_children = $row[10];
    //         $usr_npwp = $row[11];
    //         $usr_id_type = $row[12];
    //         $usr_id_no = $row[13];
    //         $usr_id_expiration_raw = DateTime::createFromFormat('d/m/Y', $row[14]);
    //         $usr_id_expiration = $usr_id_expiration_raw->format('Y-m-d');
    //         $position_id = $row[16];
    //         $department_id = $row[17];
    //         $usr_address = $row[18];
    //         $current_address = $row[19];
    //         $usr_address_city = $row[20];
    //         $usr_address_postal = $row[21];
    //         $usr_phone_home = $row[22];
    //         $usr_phone_mobile = $row[23];
    //         $usr_bank_name = $row[24];
    //         $usr_bank_branch = $row[25];
    //         $usr_bank_account = $row[26];
    //         $usr_bank_account_name = $row[27];

    //         // Check if the user exists
    //         $existingUser = User::where('id', $usr_id)->first();
    //         $existingEmail = User::where('email', $email)->first();
    //         if ($existingUser || $existingEmail) {
    //             continue; // Skip if user exists
    //         }

    //         // Begin a database transaction
    //         DB::beginTransaction();

    //         try {
    //             // Insert into users table
    //             $user = User::create([
    //                 'id' => $usr_id,
    //                 'name' => $name,
    //                 'email' => $email,
    //                 'password' => Hash::make('Predana@2024!'), // You can customize this
    //             ]);

    //             // Insert into users_details table
    //             Users_detail::create([
    //                 'employee_id' => $employee_id ?? null,
    //                 'user_id' => $user->id,
    //                 'usr_dob' => $usr_dob ?? null,
    //                 'usr_gender' => $usr_gender ?? null,
    //                 'usr_birth_place' => $usr_birth_place ?? null,
    //                 'hired_date' => $hired_date ?? null,
    //                 'employee_status' => 'Permanent',
    //                 'usr_merital_status' => $usr_merital_status ?? null,
    //                 'usr_children' => $usr_children ?? null,
    //                 'usr_npwp' => $usr_npwp ?? null,
    //                 'usr_id_type' => $usr_id_type ?? null,
    //                 'usr_id_no' => $usr_id_no ?? null,
    //                 'usr_id_expiration' => $usr_id_expiration ?? null,
    //                 'position_id' => $position_id ?? 1,
    //                 'department_id' => $department_id ?? 1,
    //                 'usr_address' => $usr_address ?? null,
    //                 'current_address' => $current_address ?? null,
    //                 'usr_address_city' => $usr_address_city ?? null,
    //                 'usr_address_postal' => $usr_address_postal ?? null,
    //                 'usr_phone_home' => $usr_phone_home ?? null,
    //                 'usr_phone_mobile' => $usr_phone_mobile ?? null,
    //                 'status_active' => 'nonActive',
    //                 'usr_bank_name' => $usr_bank_name ?? null,
    //                 'usr_bank_branch' => $usr_bank_branch ?? null,
    //                 'usr_bank_account' => $usr_bank_account ?? null,
    //                 'usr_bank_account_name' => $usr_bank_account_name ?? null,
    //             ]);

    //             // Commit the transaction
    //             DB::commit();
    //         } catch (\Exception $e) {
    //             // Rollback the transaction
    //             DB::rollBack();
    //         }
    //     }

    //     return redirect('/')->with('success', 'Users imported successfully.');
    // }
}
