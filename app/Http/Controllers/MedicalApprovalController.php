<?php

namespace App\Http\Controllers;

use App\Models\Emp_medical_balance;
use App\Models\Medical;
use App\Models\Medical_approval;
use App\Models\Medical_item;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class MedicalApprovalController extends Controller
{
    public function approveReimburseDataFinance(Request $request, $item_id)
    {
        $validator = Validator::make($request->all(), [
            'amount' => 'sometimes',
            'notes' => 'sometimes'
        ]);

        if ($validator->fails()) {
            return response()->json(['error' => $validator->errors()]);
        }

        $item = Medical_item::find($item_id);

        $changeStatus = Medical_approval::where('medical_id', $item->medical_id)
            ->whereNotIn('RequestTo', [Auth::id()])
            ->whereIn('status', [20])
            ->count();

        $checkItemLeft = Medical_approval::where('medical_id', $item->medical_id)
            ->where('medical_item_id', $item_id)
            ->whereIn('status', [20])
            ->count();

        $grantedFunds = Medical_approval::where('medical_item_id', $item_id)
            ->whereNotNull('approved_amount')
            ->whereNotIn('approved_amount', [0])
            ->orderBy('updated_at', 'desc')
            ->first();


        $rawAmount = $request->amount;
        if (!empty($request->amount)) {
            $numericAmount = (float) preg_replace('/[^0-9]/', '', $rawAmount);
            $approved_amount = number_format($numericAmount);
        } elseif (!empty($grantedFunds) && $grantedFunds->approved_amount !== 0) {
            $approved_amount = $grantedFunds->approved_amount;
        } else {
            if($item->approved_amount){
                $approved_amount = $item->approved_amount;
            } else {
                $approved_amount = $item->amount;
            }
        }

        $item->approved_amount = $approved_amount;
        $item->edited_by_finance = TRUE;
        $item->save();

        if ($checkItemLeft == 1) {
            $item->save();
        }

        $statusToUpdate = $changeStatus ? 30 : 29;

        $totalApprovedAmount = 0;
        $reimbIds = Medical_approval::where('medical_id', $item->medical_id)->whereIn('status', [404, 403])->groupBy('medical_item_id')->pluck('medical_item_id')->toArray();
        $result = Medical_item::where('medical_id', $item->medical_id)->whereNotIn('id', $reimbIds)->get();
        foreach ($result as $item) {
            // Remove the comma and convert the string to a float
            $approvedAmount = floatval(str_replace([',','.'], '', $item->approved_amount));

            // Add the numeric value to the totalApprovedAmount
            $totalApprovedAmount += $approvedAmount;
        }

        Medical_approval::updateOrCreate(
            [
                'RequestTo' => Auth::id(),
                'medical_item_id' => $item_id,
                'medical_id' => $item->medical_id
            ],
            [
                'status' => 29,
                'approved_amount' => $approved_amount,
                'notes' => $request->notes
                // Add more activity columns as needed
            ]
        );

        $mainForm = Medical::where('id', $item->medical_id);
        $mainForm->update(['f_granted_funds' => $totalApprovedAmount, 'status_id' => $statusToUpdate]);

        $employees = User::where('id', $item->request->f_req_by)->get();

        // foreach ($employees as $employee) {
        //     dispatch(new NotifyChangesMedicalbyFinance($employee, $item));
        // }

        return redirect()->back()->with('success', 'You approved the request!');
    }

    public function rejectReimburseDataFinance(Request $request, $item_id)
    {
        $validator = Validator::make($request->all(), [
            'amount' => 'sometimes',
            'notes' => 'sometimes'
        ]);

        if ($validator->fails()) {
            return response()->json(['error' => $validator->errors()]);
        }

        // Check if all items are rejected
        $reimbItem = Medical_item::find($item_id);

        $getRequestor = Medical::where('id', $reimbItem->medical_id)->first();

        $totalApprovedAmount = 0;

        // Remove the comma and convert the string to a float
        $approvedAmount = floatval(str_replace([',','.'], '', $reimbItem->approved_amount));

        // Add the numeric value to the totalApprovedAmount
        $totalApprovedAmount += $approvedAmount;

        // Fetch the latest medical balance for the authenticated user for the current period
        $medicalBalance = Emp_medical_balance::where('user_id', $getRequestor->f_req_by)->where('periode', date('Y'))->orderBy('created_at', 'desc')->first();
        $medicalBalanceVal = $this->cleanNumber($medicalBalance->medical_balance);
        $medicalDeductedVal = $this->cleanNumber($medicalBalance->medical_deducted);

        // Clean and convert the total approved amount
        $totalApprovedAmountFloat = $this->cleanNumber($totalApprovedAmount);

        $medicalBalanceVal += $totalApprovedAmountFloat;
        $medicalDeductedVal -= $totalApprovedAmountFloat;

        $medicalBalance->medical_balance = number_format($medicalBalanceVal, 0, '.', '.');
        $medicalBalance->medical_deducted = number_format($medicalDeductedVal, 0, '.', '.');
        $medicalBalance->save();

        $item = Medical_item::find($item_id);
        $item->edited_by_finance = TRUE;
        $item->approved_amount = 0;
        $item->save();

        //Set the other to 403
        Medical_approval::where('medical_item_id', $item_id)
            ->where('medical_id', $reimbItem->medical_id)
            ->update(['status' => 403]);

        $Check = DB::table('medical_approvals')
            ->select('medical_item_id')
            ->havingRaw('COUNT(*) = SUM(CASE WHEN status = 404 THEN 0 ELSE 1 END)')
            ->groupBy('medical_item_id')
            ->pluck('medical_item_id')
            ->toArray();

        $checkRowsLeft = Medical_approval::whereIn('medical_item_id', $Check)
            ->where('medical_id', $reimbItem->medical_id)
            ->whereIn('status', [20])
            ->count();

        // Check if the formId is all or not // whereNotIn('medical_item_id', [$item->id])
        $checkRowsLefttoCompleting = Medical_approval::whereNotIn('medical_item_id', [$reimbItem->id])
            ->where('medical_id', $reimbItem->medical_id)
            ->whereIn('status', [404, 20, 403, 29])
            ->count();

        $totalApprovedAmount = 0;
        $reimbIds = Medical_approval::where('medical_id', $item->medical_id)->whereIn('status', [404, 403])->groupBy('medical_item_id')->pluck('medical_item_id')->toArray();
        $result = Medical_item::where('medical_id', $item->medical_id)->whereNotIn('id', $reimbIds)->get();
        foreach ($result as $item) {
            // Remove the comma and convert the string to a float
            $approvedAmount = floatval(str_replace([',','.'], '', $item->approved_amount));

            // Add the numeric value to the totalApprovedAmount
            $totalApprovedAmount += $approvedAmount;
        }

        // Update medical request status if all items are rejected
        if ($checkRowsLeft === 0) {
            Medical::where('id', function ($query) use ($item_id) {
                $query->select('medical_id')->from('medical_items')->where('id', $item_id);
            })->update(['status_id' => 404]);
        } elseif ($checkRowsLefttoCompleting === 0) {
            Medical::where('id', function ($query) use ($item_id) {
                $query->select('medical_id')->from('medical_items')->where('id', $item_id);
            })->update(['status_id' => 29, 'f_granted_funds' => $totalApprovedAmount]);
        }

        Medical_approval::updateOrCreate(
            [
                'RequestTo' => Auth::id(),
                'medical_item_id' => $item_id,
                'medical_id' => $item->medical_id
            ],
            [
                'status' => 404,
                'approved_amount' => 0,
                'notes' => $request->notes
                // Add more activity columns as needed
            ]
        );

        $mainForm = Medical::where('id', $item->medical_id);
        $mainForm->update(['f_granted_funds' => $totalApprovedAmount]);

        $employees = User::where('id', $item->request->f_req_by)->get();

        // foreach ($employees as $employee) {
        //     dispatch(new NotifyChangesMedicalbyFinance($employee, $item));
        // }

        return redirect()->back()->with('danger', 'You rejected the item!');
    }

    private function cleanNumber($value) {
        // Remove all non-numeric characters except dots
        $cleanedValue = preg_replace('/[^0-9]/', '', $value);

        // Convert the cleaned value to a float
        $floatValue = floatval($cleanedValue);

        return $floatValue;
    }
}
