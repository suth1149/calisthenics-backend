<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PtApplication;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class PtApplicationController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->query('status');

        $query = PtApplication::query()->with('user');

        if (in_array($status, ['pending', 'approved', 'rejected'], true)) {
            $query->where('status', $status);
        } else {
            $status = null;
        }

        $applications = $query->latest()->paginate(10)->withQueryString();

        return view('admin.pt_applications.index', compact('applications', 'status'));
    }

    public function approve(PtApplication $ptApplication, Request $request): RedirectResponse
    {
        $data = $request->validate([
            'admin_note' => ['nullable', 'string', 'max:10000'],
        ]);

        DB::transaction(function () use ($ptApplication, $data) {
            $ptApplication->update([
                'status' => 'approved',
                'admin_note' => $data['admin_note'] ?? null,
                'reviewed_at' => now(),
            ]);

            $ptApplication->user()->update([
                'role' => 'pt',
            ]);
        });

        return back()->with('success', 'Đã duyệt đơn đăng ký PT.');
    }

    public function reject(PtApplication $ptApplication, Request $request): RedirectResponse
    {
        $data = $request->validate([
            'admin_note' => ['nullable', 'string', 'max:10000'],
        ]);

        $ptApplication->update([
            'status' => 'rejected',
            'admin_note' => $data['admin_note'] ?? null,
            'reviewed_at' => now(),
        ]);

        return back()->with('success', 'Đã từ chối đơn đăng ký PT.');
    }
}
