<?php

namespace App\Http\Controllers;

use App\Jobs\NotifyMedicalCreation;
use App\Jobs\NotifyMedicalPaid;
use App\Jobs\NotifyMedicalRejected;
use App\Models\Emp_medical_balance;
use App\Models\Medical;
use App\Models\Medical_approval;
use App\Models\Medical_item;
use App\Models\Medical_regulation;
use App\Models\Medical_slip;
use App\Models\Medical_type;
use Illuminate\Support\Facades\File;
use App\Models\Notification_alert;
use App\Models\Position;
use App\Models\Timesheet_approver;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Validator;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpWord\TemplateProcessor;
use ZipArchive;

class MedicalReimbursementController extends Controller
{
    public function history($yearSelected = null)
    {
        $nowYear = date('Y');
        $yearsBefore = range($nowYear - 4, $nowYear);

        $currentYear = date('Y');
        if($yearSelected){
            $currentYear = $yearSelected;
        }

        $reimbursement = Medical::where('f_req_by', Auth::id())->whereYear('created_at', $currentYear)->get();
        return view('medical_reimbursement.history', compact('reimbursement', 'yearsBefore', 'yearSelected'));
    }

    public function create_request($yearSelected = null)
    {
        $existingID = Medical::whereNull('deleted_at')->orderBy('f_id', 'desc')->pluck('f_id')->first();
        $nextID = $existingID + 1;

        $validateBalance = Emp_medical_balance::where('user_id', Auth::id())->where('periode', date('Y'))->orderBy('created_at', 'desc')->first();
        if(!$validateBalance){
            Session::flash('failed',"You have no medical balance! Please ask the HR Dept & Finance Manager to assign medical balance into your ESS account!");
            return redirect('/medical-reimbursement/history');
        }

        $medicalType = Medical_type::all();

        return view('medical_reimbursement.request', compact('nextID', 'medicalType'));
    }

    public function submit_request(Request $request)
    {
        // Begin a database transaction
        DB::beginTransaction();

        $validator = Validator::make($request->all(), [
            'payment_method' => 'required',
            'medicalType' => 'required',
            'notes' => 'sometimes'
        ]);

        if ($validator->fails()) {
            Session::flash('failed',"Error Database has Occured! Failed to create request! You need to fill all the required fields");
            return redirect('/medical-reimbursement/create/request');
        }

        $nowYear = date('Y');

        $medicalApprover = Timesheet_approver::find(99);

        //for status
        $checkUserPost = Auth::user()->users_detail->position->id;
        $getHighPosition = Position::where('position_level', 1)->pluck('id')->toArray();

        $statusId = in_array($checkUserPost, $getHighPosition) ? 29 : 20;

        $uniqueId = hexdec(substr(uniqid(), 0, 8));

        while (Medical::where('id', $uniqueId)->exists()) {
            $uniqueId = hexdec(substr(uniqid(), 0, 8));
        }

        $existingID = Medical::whereNull('deleted_at')->orderBy('f_id', 'desc')->whereYear('created_at', $nowYear)->pluck('f_id')->first();
        if($existingID){
            $nextID = $existingID + 1;
        } else {
            $nextID = 430000000;
        }

        Medical::create([
            'id' => $uniqueId,
            'f_id' => $nextID,
            'f_req_by' => Auth::id(),
            'status_id' => $statusId,
            'f_payment_method' => $request->payment_method,
            'f_type' => $request->medicalType,
            'notes' => $request->notes
        ]);

        $receipt = $request->input('receipt');
        $description = $request->input('description');
        $expiration = $request->input('expiration');
        $amount = $request->input('amount');

        // Validate the form data
        $data = $request->validate([
            'receipt.*' => 'required|file|mimes:pdf,doc,docx,jpg,png,jpeg|max:15048',
            'description.*' => 'required',
            'expiration.*' => 'required',
        ]);

        // Count the number of items in the arrays
        $num_items = count($data['receipt']);
        $num_units = count($data['description']);

        // Initialize an array to store file names
        $uploadedFileNames = [];
        $filePathArray = [];

        if ($request->hasFile('receipt')) {
            $files = $request->file('receipt');

            foreach ($files as $file) {
                $fileExtension = $file->getClientOriginalExtension();
                $fileName = time() . '_' . uniqid() . '.' . $fileExtension;
                $upload_folder = public_path('medical_receipt/');
                $filePath = 'medical_receipt/' . $fileName;

                // Move the uploaded file to the storage folder
                $file->move($upload_folder, $fileName);

                // Add the generated file name to the array
                $uploadedFileNames[] = $fileName;
                $filePathArray[] = $filePath;
            }
        }

        // Fetch the latest medical balance for the authenticated user for the current period
        $medicalBalance = Emp_medical_balance::where('user_id', Auth::id())->where('periode', date('Y'))->orderBy('created_at', 'desc')->first();
        $medicalBalanceVal = $this->cleanNumber($medicalBalance->medical_balance);
        $medicalDeductedVal = $this->cleanNumber($medicalBalance->medical_deducted);
        if (count($uploadedFileNames) == count($description) && count($uploadedFileNames) == count($expiration) && count($uploadedFileNames) == count($amount)) {

            for ($i = 0; $i < count($uploadedFileNames); $i++) {

                $getRegulation = Medical_regulation::find(1);

                $itemId = hexdec(substr(uniqid(), 0, 8));
                while (Medical_item::where('id', $itemId)->exists()) {
                    $itemId = hexdec(substr(uniqid(), 0, 8));
                }

                $data = new Medical_item();
                $data->id = $itemId;
                $data->receipt_file = $uploadedFileNames[$i]; // Use the generated file name
                $data->file_path = $filePathArray[$i];
                $data->description = $description[$i];
                $data->receipt_expiration = $expiration[$i];
                $data->amount = $amount[$i];

                // Remove decimal points from $amount[$i]
                $amountWithoutDecimal = str_replace('.', '', $amount[$i]);

                // Calculate the requested amount by multiplying by regulation value (0.8)
                $requestedAmount = floatval($amountWithoutDecimal) * floatval($getRegulation->value);

                if($medicalBalanceVal > 0) {
                    if($requestedAmount > $medicalBalanceVal) {
                        // Case where the requested amount exceeds the remaining balance
                        $data->approved_amount = number_format($medicalBalanceVal, 0, '.', '.'); // Approve all remaining balance
                        $medicalBalanceVal = 0; // Balance is now fully depleted
                    } else {
                        // Case where the requested amount is below or equal to the remaining balance
                        $approvedAmount = number_format($requestedAmount, 0, '.', '.');
                        $data->approved_amount = $approvedAmount;

                        // Deduct the approved amount from the remaining balance
                        $medicalBalanceVal -= floatval(str_replace([',','.'], '', $approvedAmount));
                    }
                } else {
                    // No remaining balance, so the approved amount is 0
                    $data->approved_amount = 0;
                }

                $data->medical_id = $uniqueId;
                $data->save();

                // Save the medical approval details
                Medical_approval::create([
                    'status' => $statusId,
                    'RequestTo' => $medicalApprover->approver,
                    'medical_item_id' => $itemId,
                    'medical_id' => $uniqueId
                ]);
            }

            $totalApprovedAmount = 0;

            $result = Medical_item::where('medical_id', $uniqueId)->get();
            foreach ($result as $item) {
                // Remove the comma and convert the string to a float
                $approvedAmount = floatval(str_replace([',','.'], '', $item->approved_amount));

                // Add the numeric value to the totalApprovedAmount
                $totalApprovedAmount += $approvedAmount;
            }

            if (in_array($checkUserPost, $getHighPosition)) {
                Medical_approval::whereNotIn('RequestTo', [Auth::id()])->where('medical_id', $uniqueId)->delete();
                Medical_approval::whereIn('RequestTo', [Auth::id()])->where('medical_id', $uniqueId)->update(['status', 29]);

                Medical::find($uniqueId)->update(['f_granted_funds' => $totalApprovedAmount]);
            }

            // Clean and convert the total approved amount
            $totalApprovedAmountFloat = $this->cleanNumber($totalApprovedAmount);

            // Check if the balance would go negative and adjust if needed
            if ($medicalBalanceVal < $totalApprovedAmountFloat) {
                // Set balance to zero if deduction exceeds the current balance
                $medicalDeductedVal += $totalApprovedAmountFloat; // Deduct the remaining balance
                $medicalBalanceVal = 0; // Ensure the balance doesn't go below zero
            } else {
                // Deduct the approved amount
                $medicalBalanceVal -= $totalApprovedAmountFloat;
                $medicalDeductedVal += $totalApprovedAmountFloat;
            }

            $medicalBalance->medical_balance = number_format($medicalBalanceVal, 0, '.', '.');
            $medicalBalance->medical_deducted = number_format($medicalDeductedVal, 0, '.', '.');
            $medicalBalance->save();

        } else {
            // Rollback the transaction
            DB::rollBack();

            Session::flash('failed',"Error Database has Occured! Failed to create request!");
            return redirect('/medical-reimbursement/history');
        }

        try {
            $employees = User::where('id', $medicalApprover->approver)->get();
            $form = Medical::find($uniqueId);

            foreach ($employees as $employee) {
                dispatch(new NotifyMedicalCreation($employee, $form));
            }

            // Commit the transaction
            DB::commit();

            // Redirect or return success response
            Session::flash('success',"Request has been submitted! You have to give hard copies of the receipts to the finance department within 2 weeks");
            return redirect('/medical-reimbursement/view/'. $uniqueId);
        } catch (\Exception $e) {
            // Rollback the transaction
            DB::rollBack();

            // Handle exceptions (log, redirect, or return error response)
            Session::flash('failed',"Error Database has Occurred! Failed to create request!");
            return redirect('/medical-reimbursement/history');
        }
    }

    public function view_details($id)
    {
        $reimbursement = Medical::find($id);
        $f_id = $reimbursement->f_id;
        $emp = User::all();

        $reimbursement_items = Medical_item::where('medical_id', $id)->get();
        $reimbursement_approval = Medical_approval::where('medical_id', $id)->groupBy('RequestTo')->get();

        $isReceived = Medical_item::select('id')
                    ->where('medical_id', $id)
                    ->havingRaw('COUNT(*) = SUM(CASE WHEN receivable_receipt = 1 THEN 1 ELSE 0 END)')
                    ->groupBy('medical_id')
                    ->pluck('id')
                    ->toArray();

        $diffInDays = $reimbursement->created_at->diffInDays(now());

        if ($diffInDays <= 14 && empty($isReceived)) {
            Session::flash('failed', "You have to submit all hard copies of the receipts to the finance department within 2 weeks, otherwise the reimbursement will not proceed!");
        } elseif ($diffInDays > 14 && $reimbursement->status_id == 404) {
            Session::flash('failed', "Medical request has been rejected due to failure to submit the receipts on time!");
        }

        return view('medical_reimbursement.view_details', ['reimbursement' => $reimbursement,'user' => $emp, 'f_id' => $f_id, 'reimbursement_items' => $reimbursement_items]);
    }

    public function manage_view_details($id)
    {
        $reimbursement = Medical::find($id);
        $f_id = $reimbursement->f_id;

        $approverRows = Medical_approval::where('medical_id', $id)
            ->groupBy('RequestTo')
            ->select('RequestTo')
            ->get(); // Fetch the rows from the database


        $isReceived = Medical_item::select('id')
            ->where('medical_id', $id)
            ->havingRaw('COUNT(*) = SUM(CASE WHEN receivable_receipt = 1 THEN 1 ELSE 0 END)')
            ->groupBy('id')
            ->pluck('id')
            ->count();

        $approversArrayName = [];
        foreach ($approverRows as $approver) {
            $approversArrayName[] = $approver->user->name;
        }

        $emp = User::all();
        $financeManager = Timesheet_approver::find(15);

        $reimbursement_items = Medical_item::where('medical_id', $id)->get();

        return view('medical_reimbursement.review.manage_view_details', [ 'isReceived' => $isReceived,'reimbursement' => $reimbursement, 'approversArrayName' => $approversArrayName,'fm' => $financeManager, 'user' => $emp, 'f_id' => $f_id, 'reimbursement_items' => $reimbursement_items]);
    }

    public function retrieveReimburseData($id)
    {
        // Get the Timesheet records between the start and end dates
        $itemData = Medical_item::find($id);

        return response()->json($itemData);
    }

    public function retrieveMedicalBalanceData($id)
    {
        // Get the Timesheet records between the start and end dates
        $itemData = Emp_medical_balance::find($id);

        return response()->json($itemData);
    }

    public function retrieveReimburseDataApproval($id)
    {
        // Get the Timesheet records between the start and end dates
        $itemData = Medical_item::find($id);

        // Fetch granted funds
        $grantedFunds = Medical_approval::where('medical_item_id', $id)->whereNotNull('approved_amount')->orderBy('updated_at', 'desc')->first();

        // Prepare data for response
        $responseData = [
            'itemData' => $itemData,
            'grantedFunds' => $grantedFunds ? $grantedFunds->approved_amount : null
        ];

        return response()->json($responseData);
    }

    public function updateReimburseData(Request $request, $item_id)
    {
        $validator = Validator::make($request->all(), [
            'receipt' => 'sometimes',
            'description' => 'sometimes',
            'amount' => 'required'
        ]);

        if ($validator->fails()) {
            return response()->json(['error' => $validator->errors()]);
        }

        $item = Medical_item::find($item_id);
        if (!empty($request->description)) {
            $item->description = $request->description;
        }
        $item->amount = $request->amount;

        if ($request->hasFile('receipt')) {

            // Delete the file from the public folder if it exists
            if ($item->exists()) {
                $filePath = public_path($item->file_path);

                // Delete the file
                if (file_exists($filePath)) {
                    unlink($filePath);
                }
            }

            $file = $request->file('receipt');
            $receipt = $request->file('receipt');
            $fileExtension = $receipt->getClientOriginalExtension();
            $fileName = time() . '_' . uniqid() . '.' . $fileExtension;
            $filePath = 'medical_receipt/' . $fileName;
            $upload_folder = public_path('medical_receipt/');

            // Move the uploaded file to the storage folder
            $file->move($upload_folder, $fileName);

            $item->receipt_file = $fileName;
            $item->file_path = $filePath;
        }
        $item->save();

        return response()->json(['success' => 'Item updated successfully.']);
    }

    public function updateBalanceData(Request $request, $item_id)
    {
        $validator = Validator::make($request->all(), [
            'initial_balance' => 'sometimes',
            'available_balance' => 'sometimes',
            'deducted_balance' => 'sometimes'
        ]);

        if ($validator->fails()) {
            return response()->json(['error' => $validator->errors()]);
        }

        $item = Emp_medical_balance::find($item_id);
        if (!empty($request->initial_balance)) {
            $item->initial_balance = $request->initial_balance;
            $item->medical_balance = $request->available_balance;
            $item->medical_deducted = $request->deducted_balance;
            $item->save();
        }

        return response()->json(['success' => 'Item updated successfully.']);
    }

    public function confirmReceivableReceipt($id)
    {
        $item = Medical_item::find($id);
        $item->receivable_receipt = TRUE;
        $item->save();

        return response()->json(['success' => 'Item updated successfully.']);
    }

    public function previewPdf($id)
    {
        $selectedItem = Medical_item::find($id);
        $pdfPath = public_path($selectedItem->file_path);
        return response()->file($pdfPath);
    }

    public function downloadReceipt($Id)
    {
        $getFile = Medical_item::find($Id);
        $filePath = public_path($getFile->file_path);

        // Check if the file exists
        if (File::exists($filePath)) {
            return response()->download($filePath);
        }

        // File not found
        abort(404);
    }

    public function listApprover($id)
    {
        $approverList = Medical_approval::where('medical_item_id', $id)->groupBy('RequestTo')->get();

        $array = [];

        foreach ($approverList as $as) {
            switch ($as->status){
                case 404:
                    $status = '<i class="fas fa-times-circle" style="color: #ff0000;"></i> Rejected';
                    break;
                case 29:
                case 30:
                    $status = '<i class="fas fa-check-circle" style="color: #005eff;"></i> Approved';
                    break;
                case 403;
                    $status = '—';
                    break;
                default:
                    $status = '<i class="fas fa-spinner fa-spin"></i> Waiting for Approval';
                break;
            }
            $data = [
                'RequestTo' => $as->user->name,
                'status' => $status,
                'approved_amount' => $as->approved_amount,
                'notes' => $as->notes,
                'updated_at' => $as->updated_at->format('d-m-Y')
            ];
            $array[] = $data;
        }

        return response()->json($array);
    }

    public function cancel_request(Request $request, $id)
	{
        $reimbRequest = Medical::find($id);

        // Fetching IDs of users associated with the Medicals
        $approvalIds = Medical_approval::where('medical_id', $id)->pluck('RequestTo');

        // Dispatching notification jobs to users
        // User::whereIn('id', $approvalIds)->get()->each(function ($employee) use ($reimbRequest) {
        //     dispatch(new NotifyReimburseCancelRequest($employee, $reimbRequest->user->name));
        // });

        $totalApprovedAmount = 0;

        $result = Medical_item::where('medical_id', $id)->get();
        foreach ($result as $item) {
            // Remove the comma and convert the string to a float
            $approvedAmount = floatval(str_replace([',','.'], '', $item->approved_amount));

            // Add the numeric value to the totalApprovedAmount
            $totalApprovedAmount += $approvedAmount;
        }

        // Fetch the latest medical balance for the authenticated user for the current period
        $medicalBalance = Emp_medical_balance::where('user_id', Auth::id())->where('periode', date('Y'))->orderBy('created_at', 'desc')->first();
        $medicalBalanceVal = $this->cleanNumber($medicalBalance->medical_balance);
        $medicalDeductedVal = $this->cleanNumber($medicalBalance->medical_deducted);

        // Clean and convert the total approved amount
        $totalApprovedAmountFloat = $this->cleanNumber($totalApprovedAmount);

        $medicalBalanceVal += $totalApprovedAmountFloat;
        $medicalDeductedVal -= $totalApprovedAmountFloat;

        $medicalBalance->medical_balance = number_format($medicalBalanceVal, 0, '.', '.');
        $medicalBalance->medical_deducted = number_format($medicalDeductedVal, 0, '.', '.');
        $medicalBalance->save();

        if ($reimbRequest) {
            $fileReceipt = Medical_item::where("medical_id", $reimbRequest->id);

            // Delete the file from the public folder if it exists
            if ($fileReceipt->exists()) {
                $fileEntry = $fileReceipt->get();

                foreach($fileEntry as $fe){
                    $filePath = public_path($fe->file_path);

                    // Delete the file
                    if (file_exists($filePath)) {
                        unlink($filePath);
                    }
                }

                // Delete the Surat_penugasan entry
                $fileReceipt->delete();
            }

            // Delete the activity entry
            $reimbRequest->delete();
        }

        // Deleting reimbursement approvals
        Medical_approval::where('medical_id', $id)->delete();

        return response()->json(['success' => true]);
	}

    public function manage(Request $request)
    {
        $Month = date('m');
        $Year = date('Y');
        $userId = Null;

        $nowYear = date('Y');
        $yearsBefore = range($nowYear - 4, $nowYear);

        $employees = User::all();

        $validator = Validator::make($request->all(), [
            'showOpt' => 'required',
            'yearOpt' => 'required',
            'monthOpt' => 'required'
        ]);

        $month_periode = $Year . intval($Month);

        if ($validator->passes()) {
            $Year = $request->yearOpt;
            $Month = $request->monthOpt;
            $month_periode = $Year . intval($Month);
            $userId = $request->showOpt;

            if($userId == 1){
                $approvals = Medical::whereYear('created_at', $Year)
                ->whereMonth('created_at', $Month)
                ->orderBy('f_id', 'desc')
                ->get();
            } else {
                $approvals = Medical::whereYear('created_at', $Year)
                ->whereMonth('created_at', $Month)
                ->where('f_req_by', $userId)
                ->orderBy('f_id', 'desc')
                ->get();
            }
        } else {
            $approvals = Medical::whereYear('created_at', $Year)
            ->whereMonth('created_at', $Month)
            ->orderBy('f_id', 'desc')
            ->get();
        }

        $getNotification = Notification_alert::where('type', 6)->whereNull('read_stat')->first();
        if($getNotification){
            $notifyMonth = substr($getNotification->month_periode, 4);
            $notify = $getNotification->id;
        } else {
            $notifyMonth = false;
            $notify = false;
        }

        $setToRead = Notification_alert::where('type', 6)
            ->whereNull('read_stat')
            ->where('month_periode', $month_periode)
            ->get();

        if ($setToRead->count() > 0) {
            Notification_alert::where('type', 5)
                ->whereNull('read_stat')
                ->where('month_periode', $month_periode)
                ->update(['read_stat' => 1]);
        }

        return view('medical_reimbursement.review.history', compact('approvals', 'userId', 'notify', 'notifyMonth', 'yearsBefore', 'Month', 'Year', 'employees'));
    }

    public function disbursed_item($formId)
    {
        // Ensure both arrays are not empty before proceeding
        if (!empty($formId)) {
            // Update records in the Reimbursement table where id is in the $formId array
            Medical::where('id', $formId)->update(['status_id' => 2002, 'f_paid_on' => date('Y-m-d')]);

            $getForm = Medical::find($formId);

            if ($getForm) {
                $employees = User::where('id', $getForm->f_req_by)->get();

                // Send mail
                foreach ($employees as $employee) {
                    dispatch(new NotifyMedicalPaid($employee, $getForm));
                }
            }
        }

        return redirect()->back()->with('success', "Medical reimbursement has been marked to Paid! and system begin to sent notification to users");
    }

    public function disbursed_item_with_slip(Request $request, $formId)
    {
        $validator = Validator::make($request->all(), [
            'disable_slip' => 'required',
            'slip' => 'sometimes'
        ]);

        if ($validator->fails()) {
            Session::flash('failed', 'Failed to execute request! You need to select atleast one item!');
            return redirect()->back();
        }

        $validateSlip = $request->disable_slip;
        $pictureFile = $request->file('slip');

        if ($validateSlip == 1 && $pictureFile) {
            $fileExtension = $pictureFile->getClientOriginalExtension();
            $fileName = time() . '_' . uniqid() . '.' . $fileExtension;
            $upload_folder = public_path('medical_slip/');
            $filePath = 'medical_slip/' . $fileName;

            // Move the uploaded file to the storage folder
            $pictureFile->move($upload_folder, $fileName);

            // Update or create the Medical_slip record based on medical_id
            Medical_slip::updateOrCreate(
                ['medical_id' => $formId], // Condition to check
                [
                    'filename' => $fileName,
                    'filepath' => $filePath,
                    'medical_id' => $formId
                ]
            );
        }
        // Ensure both arrays are not empty before proceeding
        if (!empty($formId)) {
            // Update records in the Reimbursement table where id is in the $formId array
            Medical::where('id', $formId)->update(['status_id' => 2002, 'f_paid_on' => date('Y-m-d')]);

            $getForm = Medical::find($formId);

            if ($getForm) {
                $employees = User::where('id', $getForm->f_req_by)->get();

                // Send mail
                foreach ($employees as $employee) {
                    dispatch(new NotifyMedicalPaid($employee, $getForm));
                }
            }
        }

        return redirect()->back()->with('success', "Medical reimbursement has been marked to Paid! and system begin to sent notification to users");
    }

    public function downloadSlip($formId)
    {
        $getFile = Medical_slip::where('medical_id', $formId)->first();
        $filePath = public_path($getFile->filepath);

        // Check if the file exists
        if (File::exists($filePath)) {
            return response()->download($filePath);
        }

        // File not found
        abort(404);
    }

    public function create_order_letter($id)
    {
        date_default_timezone_set("Asia/Jakarta");
        $data = Medical::find($id);
        $financeManager = Timesheet_approver::find(15);

        $templateProcessor = new TemplateProcessor('disbursement_order_letter_med.docx');

        $numericAmount = (float) preg_replace('/[^0-9]/', '', $data->f_granted_funds);
        $grantedFunds = number_format($numericAmount);
        $templateProcessor->setValue('date_sent', htmlentities(date('j-M-Y')));
        $templateProcessor->setValue('f_type', htmlentities($data->f_type));
        $templateProcessor->setValue('requestor', htmlentities($data->user->name));
        $templateProcessor->setValue('f_id', htmlentities($data->f_id));
        $templateProcessor->setValue('granted_funds', htmlentities('IDR '. $grantedFunds));
        $templateProcessor->setValue('bank_account', htmlentities($data->user->users_detail->usr_bank_name));
        $templateProcessor->setValue('account_number', htmlentities($data->user->users_detail->usr_bank_account));
        $templateProcessor->setValue('finance_manager', htmlentities($financeManager->user->name));

        $templateProcessor->saveAs("reimbursement/Result_$data->f_id.docx");
        $dateCreated = date("Y-m-d", strtotime($data->created_at));
        ob_end_clean();

        $employees = User::where('id', $financeManager->approver)->get();

        // foreach ($employees as $employee) {
        //     dispatch(new SendDisbursementOrder($employee, $data));
        // }
        return response()->download(public_path("reimbursement/Result_$data->f_id.docx"), "Medical_Disbursement_Order_Letter_$data->f_id".'_'."$data->f_purpose_of_purchase"."_"."$dateCreated".".docx");
    }

    public function create_multiple_order_letter(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'formId2' => 'required'
        ]);

        if ($validator->fails()) {
            Session::flash('failed', 'Failed to execute request! You need to select atleast one item!');
            return redirect()->back();
        }

        $formIds = explode(',', $request->input('formId2'));

        // Create a unique name for the zip file
        $zipFileName = 'medical_reimbursements_' . time() . '.zip';
        $zipFilePath = storage_path('app/public/' . $zipFileName);

        date_default_timezone_set("Asia/Jakarta");
        // Initialize a new ZipArchive instance
        $zip = new ZipArchive;
        if ($zip->open($zipFilePath, ZipArchive::CREATE | ZipArchive::OVERWRITE) === true) {
            foreach ($formIds as $formId) {
                $data = Medical::find($formId);
                $financeManager = Timesheet_approver::find(15);

                $templateProcessor = new TemplateProcessor('disbursement_order_letter.docx');

                $numericAmount = (float) preg_replace('/[^0-9]/', '', $data->f_granted_funds);
                $grantedFunds = number_format($numericAmount);
                $templateProcessor->setValue('date_sent', htmlentities(date('j-M-Y')));
                $templateProcessor->setValue('f_type', htmlentities($data->f_type));
                $templateProcessor->setValue('requestor', htmlentities($data->user->name));
                $templateProcessor->setValue('f_id', htmlentities($data->f_id));
                $templateProcessor->setValue('granted_funds', htmlentities('IDR '. $grantedFunds));
                $templateProcessor->setValue('bank_account', htmlentities($data->user->users_detail->usr_bank_name));
                $templateProcessor->setValue('account_number', htmlentities($data->user->users_detail->usr_bank_account));
                $templateProcessor->setValue('finance_manager', htmlentities($financeManager->user->name));

                // Save the document
                $docPath = public_path("reimbursement/Result_$data->f_id.docx");
                $templateProcessor->saveAs($docPath);

                // Add the document to the zip
                $zip->addFile($docPath, "Result_$data->f_id.docx");

                // Optionally dispatch the job to send the disbursement order
                // $employees = User::where('id', $financeManager->approver)->get();
                // foreach ($employees as $employee) {
                //     dispatch(new SendDisbursementOrder($employee, $data));
                // }
            }
            // Close the zip file
            $zip->close();

            // Download the zip file
            return response()->download($zipFilePath, $zipFileName);
        } else {
            Session::flash('failed', 'Failed to create the zip file.');
            return redirect()->back();
        }
    }

    public function disbursed_all(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'formId' => 'required'
        ]);

        if ($validator->fails()) {
            Session::flash('failed',"Error Database has Occured! Failed to execute, you need to select atleast 1 request!");
            return redirect()->back();
        }

        //id
        $formId = explode(',', $request->input('formId'));
        $formId = array_filter($formId);

        // Ensure both arrays are not empty before proceeding
        if (!empty($formId)) {
            //loop the formId passed
            foreach($formId as $form){
                // Update records in the Reimbursement table where id is in the $formId array
                Medical::whereIn('id', $formId)->update(['status_id' => 2002, 'f_paid_on' => date('Y-m-d')]);

                $getForm = Medical::find($form);

                if ($getForm) {
                    $employees = User::where('id', $getForm->f_req_by)->get();

                    // Send mail
                    foreach ($employees as $employee) {
                        dispatch(new NotifyMedicalPaid($employee, $getForm));
                    }
                }
            }
        }

        return redirect()->back()->with('success', "Reimbursement has been marked to Paid! and system begin to sent notification to each users");
    }

    public function payment(Request $request)
    {
        $Year = date('Y');
        $stat = Null;

        $nowYear = date('Y');
        $yearsBefore = range($nowYear - 4, $nowYear);

        $validator = Validator::make($request->all(), [
            'showOpt' => 'required',
            'yearOpt' => 'required'
        ]);

        $getData = Medical_item::where('edited_by_finance', TRUE)
        ->whereYear('created_at', $Year)
        ->pluck('medical_id')->toArray();

        if ($validator->passes()) {
            $Year = $request->yearOpt;
            $stat = $request->showOpt;

            if($stat == 1){
                $approvals = Medical::whereIn('status_id', [29, 30, 2002])
                ->whereIn('id', $getData)
                ->whereYear('created_at', $Year)
                ->orderBy('f_id', 'desc')
                ->get();
            } else {
                $approvals = Medical::where('status_id', $stat)
                ->whereIn('id', $getData)
                ->whereYear('created_at', $Year)
                ->orderBy('f_id', 'desc')
                ->get();
            }
        } else {
            $approvals = Medical::whereIn('status_id', [29, 30, 2002])
            ->whereIn('id', $getData)
            ->whereYear('created_at', $Year)
            ->orderBy('f_id', 'desc')
            ->get();
        }

        return view('medical_reimbursement.payment.index', compact('approvals', 'yearsBefore', 'stat', 'Year'));
    }

    public function disbursed_view_details($id)
    {
        $reimbursement = Medical::find($id);
        $f_id = $reimbursement->f_id;

        $isReceived = Medical_item::select('id')
                    ->where('medical_id', $id)
                    ->havingRaw('COUNT(*) = SUM(CASE WHEN receivable_receipt = 1 THEN 1 ELSE 0 END)')
                    ->groupBy('medical_id')
                    ->pluck('id')
                    ->toArray();

        $diffInDays = $reimbursement->created_at->diffInDays(now());

        if ($diffInDays <= 14 && empty($isReceived)) {
            Session::flash('failed', "The Request is not reviewed yet by Medical Admin!");
        }

        $approverRows = Medical_approval::where('medical_id', $id)
            ->groupBy('RequestTo')
            ->select('RequestTo')
            ->get(); // Fetch the rows from the database


        $isReceived = Medical_item::select('id')
            ->where('medical_id', $id)
            ->havingRaw('COUNT(*) = SUM(CASE WHEN receivable_receipt = 1 THEN 1 ELSE 0 END)')
            ->groupBy('id')
            ->pluck('id')
            ->count();

        $approversArrayName = [];
        foreach ($approverRows as $approver) {
            $approversArrayName[] = $approver->user->name;
        }

        $emp = User::all();
        $financeManager = Timesheet_approver::find(15);

        $reimbIds = Medical_approval::where('medical_id', $id)->whereIn('status', [404, 20, 403])->groupBy('medical_item_id')->select('medical_item_id')->pluck('medical_item_id')->toArray();
        $reimbursement_items = Medical_item::where('medical_id', $id)->whereNotIn('id', $reimbIds)->get();

        return view('medical_reimbursement.payment.view_details', [ 'isReceived' => $isReceived,'reimbursement' => $reimbursement, 'approversArrayName' => $approversArrayName,'fm' => $financeManager, 'user' => $emp, 'f_id' => $f_id, 'reimbursement_items' => $reimbursement_items]);
    }

    public function reject_request(Request $request, $formId)
    {
        $validator = Validator::make($request->all(), [
            'notes' => 'sometimes'
        ]);

        if ($validator->fails()) {
            return response()->json(['error' => $validator->errors()]);
        }

        $mainForm = Medical::find($formId);
        $mainForm->status_id = 404;
        $mainForm->f_granted_funds = 0;
        $mainForm->save();

        $totalApprovedAmount = 0;

        $result = Medical_item::where('medical_id', $formId)->get();
        foreach ($result as $item) {
            // Remove the comma and convert the string to a float
            $approvedAmount = floatval(str_replace([',','.'], '', $item->approved_amount));

            // Add the numeric value to the totalApprovedAmount
            $totalApprovedAmount += $approvedAmount;
        }

        // Fetch the latest medical balance for the authenticated user for the current period
        $medicalBalance = Emp_medical_balance::where('user_id', $mainForm->f_req_by)->where('periode', date('Y'))->orderBy('created_at', 'desc')->first();
        $medicalBalanceVal = $this->cleanNumber($medicalBalance->medical_balance);
        $medicalDeductedVal = $this->cleanNumber($medicalBalance->medical_deducted);

        // Clean and convert the total approved amount
        $totalApprovedAmountFloat = $this->cleanNumber($totalApprovedAmount);

        $medicalBalanceVal += $totalApprovedAmountFloat;
        $medicalDeductedVal -= $totalApprovedAmountFloat;

        $medicalBalance->medical_balance = number_format($medicalBalanceVal, 0, '.', '.');
        $medicalBalance->medical_deducted = number_format($medicalDeductedVal, 0, '.', '.');
        $medicalBalance->save();

        // Find all reimbursement items associated with the formId and update them
        Medical_item::where('medical_id', $formId)
            ->update([
                'edited_by_finance' => true,
                'approved_amount' => 0
            ]);

        //Set the other to 403
        Medical_approval::where('medical_id', $formId)
            ->update(['status' => 403]);

        // Loop through each reimb_item
        foreach ($mainForm->items as $reimbItem) {
            // Create a new Reimbursement_approval record
            Medical_approval::create([
                'medical_item_id' => $reimbItem->id,
                'RequestTo' => Auth::id(),
                'status' => 404,
                'approved_amount' => 0,
                'medical_id' => $formId,
                'notes' => $request->notes
            ]);
        }

        $employee = User::find($mainForm->f_req_by);
        $formApproval = Medical_approval::where('medical_id', $formId)->where('RequestTo', Auth::id())->first();
        dispatch(new NotifyMedicalRejected($employee, $formApproval));

        return redirect()->back()->with('failed', 'You rejected the request!');
    }

    public function export($formId)
    {
        $checkUserPost = Auth::user()->users_detail->position->id;

        //Tabel Setting Export Role
        // $settingExport = Setting::where('id', 2)->first();
        // $checkSettingExport = $settingExport->position_id;
        $totalApprovedAmount = 0;

        $mainForm = Medical::find($formId);
        $approvalForm = Medical_approval::where('medical_id', $formId)
            ->whereIn('status', [404,20,403])
            ->groupBy('medical_item_id')
            ->select('medical_item_id') // Select the grouped column
            ->pluck('medical_item_id') // Pluck the grouped column
            ->toArray();


        $projectCode = 'N/a';
        $client = 'KIP';

        // Compare the hashed passwords
        if (in_array($checkUserPost, [10,9,21,22,23,8])) {
            $templatePath = public_path('template_medical_item.xlsx');
            $spreadsheet = IOFactory::load($templatePath);
            $sheet = $spreadsheet->getActiveSheet();
            // Set up the starting row and column for the data
            $startRow = 17;
            $startCol = 2;

            $result = Medical_item::where('medical_id', $formId)->whereNotIn('id', $approvalForm)->get();

            $latestReceipt = Medical_item::where('medical_id', $formId)->orderBy('receipt_expiration', 'desc')->first();
            $receiptExpiration = $latestReceipt->receipt_expiration;
            $dateAfterTwoMonths = date('Y-m-d', strtotime($receiptExpiration . ' +2 months'));

            $ts_approver = Timesheet_approver::whereIn('id', [40,45,55,60,28])->pluck('approver')->toArray();

            $no = 1;
            foreach ($result as $item) {
                // Remove the comma and convert the string to a float
                $approvedAmount = floatval(str_replace([',','.'], '', $item->approved_amount));

                // Add the numeric value to the totalApprovedAmount
                $totalApprovedAmount += $approvedAmount;
            }

            foreach ($result as $index => $row) {

                // Define the URL (you can change this to any URL or route you want)
                $attachedFileUrl = url($row->file_path);

                // Set the text for the hyperlink (e.g., 'Attachment')
                $sheet->setCellValueByColumnAndRow(1, $startRow, 'View File');

                // Add a hyperlink to the specific cell (e.g., cell in $startCol and $startRow)
                $sheet->getCellByColumnAndRow(1, $startRow)
                    ->getHyperlink()
                    ->setUrl($attachedFileUrl);
                $sheet->getCellByColumnAndRow(1, $startRow)
                    ->getHyperlink()
                    ->setTooltip('Click to download attachment');

                // Apply formatting to make the text underlined and blue
                $style = [
                    'font' => ['color' => ['rgb' => '0000FF'], 'underline' => true],
                ];

                $sheet->getStyleByColumnAndRow(1, $startRow)->applyFromArray($style);
                $sheet->setCellValueByColumnAndRow($startCol + 3, 7, $latestReceipt->receipt_expiration);
                $sheet->setCellValueByColumnAndRow($startCol + 3, 8, $dateAfterTwoMonths);

                $sheet->setCellValueByColumnAndRow(3, 4, $row->request->user->name);
                $sheet->setCellValueByColumnAndRow(3, 5, $row->request->user->users_detail->employee_id);

                $uniqueApprovers = array_unique($mainForm->approval->pluck('RequestTo')->toArray());
                $commaDelimitedApprovers = implode(', ', $uniqueApprovers);
                $commaDelimitedApprovers = ucwords($commaDelimitedApprovers);
                $sheet->setCellValueByColumnAndRow(3, 7, $commaDelimitedApprovers);
                $sheet->setCellValueByColumnAndRow(3, 8, $row->request->user->users_detail->department->department_name);
                $sheet->setCellValueByColumnAndRow(3, 10, $row->request->f_type);
                $sheet->setCellValueByColumnAndRow($startCol + 1, 11, $projectCode);
                $sheet->setCellValueByColumnAndRow($startCol + 1, 12, $client);
                $sheet->setCellValueByColumnAndRow(3, 14, $row->request->f_id);

                $sheet->setCellValueByColumnAndRow($startCol, $startRow, $row->description);
                $sheet->setCellValueByColumnAndRow($startCol + 2, $startRow, str_replace([',','.'], '', $row->amount));
                $sheet->setCellValueByColumnAndRow($startCol + 3, $startRow, str_replace([',','.'], '', $row->approved_amount));

                $sheet->setCellValueByColumnAndRow($startCol + 3, 30, $totalApprovedAmount);
                $sheet->setCellValueByColumnAndRow($startCol + 3, 32, str_replace([',','.'], '', $mainForm->f_granted_funds));
                if($mainForm->status_id == 29){
                    $status = "All Approved";
                } else {
                    $status = "Paid";
                }
                $sheet->setCellValueByColumnAndRow($startCol + 3, 34, $mainForm->user->users_detail->usr_bank_name . " : " . $mainForm->user->users_detail->usr_bank_account);
                $sheet->setCellValueByColumnAndRow($startCol + 3, 37, $status);
                $sheet->setCellValueByColumnAndRow($startCol + 3, 40, $mainForm->f_paid_on);
                // $sheet->setCellValueByColumnAndRow(1, 40, $mainForm->f_sign_prior_approver);
                // $sheet->setCellValueByColumnAndRow(1, 37, $mainForm->f_sign_employee);

                $startRow++;
                $no++; // Set the firstRow flag to false after the first row for each user
            }

            $writer = IOFactory::createWriter($spreadsheet, 'Xlsx');
            $writer->save(storage_path('app/public/output.xlsx'));
            // Download the file
            $filePath = storage_path('app/public/output.xlsx');

            $headers = [
                'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            ];
            $fileName = $mainForm->f_id . '_' . $mainForm->f_type . '_' . $mainForm->user->id;
            return response()->download($filePath, "$fileName.xlsx", $headers);
        } else {
            abort(403, 'Unauthorized');
        }
    }

    private function cleanNumber($value) {
        // Remove all non-numeric characters except dots
        $cleanedValue = preg_replace('/[^0-9]/', '', $value);

        // Convert the cleaned value to a float
        $floatValue = floatval($cleanedValue);

        return $floatValue;
    }

}
