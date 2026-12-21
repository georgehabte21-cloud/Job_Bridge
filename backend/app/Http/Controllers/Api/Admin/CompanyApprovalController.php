<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Jobs\SendNotificationEmail;
use App\Models\Company;
use App\Notifications\CompanyApprovalNotification;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;
use Illuminate\Validation\ValidationException;

class CompanyApprovalController extends Controller
{
    public function index(): JsonResponse
    {
        $applications = Company::query()
            ->with(['user:id,name,email'])
            ->where('approval_status', 'pending')
            ->orderBy('created_at')
            ->paginate(15);

        return response()->json($applications);
    }

    public function approve(Company $company): JsonResponse
    {
        [$company, $owner, $notification] = DB::transaction(
            function () use ($company) {
                $lockedCompany = Company::whereKey($company->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($lockedCompany->approval_status !== 'pending') {
                    throw ValidationException::withMessages([
                        'company' => 'Only pending applications can be approved.',
                    ]);
                }

                $lockedCompany->update([
                    'approval_status' => 'approved',
                    'reviewed_by' => auth()->id(),
                    'reviewed_at' => now(),
                    'rejection_reason' => null,
                ]);

                $owner = $lockedCompany->user;

                $notification = null;

                if ($owner) {
                    $notification = new CompanyApprovalNotification(
                        companyId: $lockedCompany->id,
                        companyName: $lockedCompany->name,
                        status: 'approved'
                    );

                    // Save the in-app notification inside this transaction.
                    Notification::sendNow(
                        $owner,
                        $notification,
                        ['database']
                    );
                }

                return [
                    $lockedCompany->fresh(),
                    $owner,
                    $notification,
                ];
            }
        );

        // Queue the email only after the transaction has committed.
        if ($owner && $notification) {
            SendNotificationEmail::dispatch(
                $owner,
                $notification
            );
        }

        return response()->json([
            'message' => 'Company application approved successfully.',
            'company' => $company,
        ]);
    }

    public function reject(Request $request, Company $company): JsonResponse
    {
        $data = $request->validate([
            'rejection_reason' => [
                'required',
                'string',
                'min:5',
                'max:2000',
            ],
        ]);

        [$company, $owner, $notification] = DB::transaction(
            function () use ($company, $data) {
                $lockedCompany = Company::whereKey($company->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($lockedCompany->approval_status !== 'pending') {
                    throw ValidationException::withMessages([
                        'company' => 'Only pending applications can be rejected.',
                    ]);
                }

                $lockedCompany->update([
                    'approval_status' => 'rejected',
                    'reviewed_by' => auth()->id(),
                    'reviewed_at' => now(),
                    'rejection_reason' => $data['rejection_reason'],
                ]);

                $owner = $lockedCompany->user;

                $notification = null;

                if ($owner) {
                    $notification = new CompanyApprovalNotification(
                        companyId: $lockedCompany->id,
                        companyName: $lockedCompany->name,
                        status: 'rejected',
                        rejectionReason: $data['rejection_reason']
                    );

                    // Save the in-app notification inside this transaction.
                    Notification::sendNow(
                        $owner,
                        $notification,
                        ['database']
                    );
                }

                return [
                    $lockedCompany->fresh(),
                    $owner,
                    $notification,
                ];
            }
        );

        // Queue the email after the transaction commits.
        if ($owner && $notification) {
            SendNotificationEmail::dispatch(
                $owner,
                $notification
            );
        }

        return response()->json([
            'message' => 'Company application rejected.',
            'company' => $company,
        ]);
    }
}
