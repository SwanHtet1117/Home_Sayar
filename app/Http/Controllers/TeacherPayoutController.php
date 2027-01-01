<?php

namespace App\Http\Controllers;

use App\Models\TeacherPayout;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class TeacherPayoutController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        abort_unless(
            $user->canAccessRoleFeature('teacher'),
            403,
            'Only approved teacher accounts can view payout history.'
        );

        $payouts = TeacherPayout::query()
            ->where('teacher_user_id', $user->id)
            ->latest('payment_date')
            ->latest('created_at')
            ->paginate(15);

        return view('teacher.payouts.history', compact('payouts'));
    }

    public function downloadReceipt(Request $request, TeacherPayout $teacherPayout): StreamedResponse
    {
        $user = $request->user();
        abort_unless(
            $user->canAccessRoleFeature('teacher'),
            403,
            'Only approved teacher accounts can view payout receipts.'
        );
        abort_unless((string) $teacherPayout->teacher_user_id === (string) $user->id, 404);

        $path = $teacherPayout->receipt_path;
        abort_unless(is_string($path) && str_starts_with($path, 'teacher-payout-receipts/'), 404);

        $storage = Storage::disk('local');
        abort_unless($storage->exists($path), 404);
        abort_unless(is_string($storage->mimeType($path)), 404);

        return $storage->response(
            $path,
            basename($path),
            ['X-Content-Type-Options' => 'nosniff'],
            'inline',
        );
    }
}
