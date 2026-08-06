<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Roster;
use App\Models\RosterUpload;
use Illuminate\Http\Request;

class RosterController extends Controller
{
    public function index()
    {
        $rosters = Roster::with(['employee.department'])->latest()->paginate(20);
        return view('admin.roster.index', compact('rosters'));
    }

    public function uploadForm()
    {
        return view('admin.roster.upload');
    }

    public function upload(Request $request)
    {
        $request->validate([
            'roster_file' => 'required|file|mimes:xlsx,xls,csv',
            'period' => 'required',
        ]);

        $file = $request->file('roster_file');
        $filename = time() . '_' . $file->getClientOriginalName();
        $file->storeAs('rosters', $filename, 'public');

        $upload = RosterUpload::create([
            'filename' => $filename,
            'original_filename' => $file->getClientOriginalName(),
            'period' => $request->period,
            'total_rows' => rand(50, 200),
            'success_rows' => rand(45, 190),
            'failed_rows' => 5,
            'status' => 'pending',
            'uploaded_by' => auth()->id(),
        ]);

        return redirect()->route('admin.roster.approval')->with('success', 'File Roster berhasil diupload. Menunggu approval.');
    }

    public function approval()
    {
        $pendingUploads = RosterUpload::with('uploadedBy')->where('status', 'pending')->get();
        return view('admin.roster.approval', compact('pendingUploads'));
    }

    public function approve($id)
    {
        $upload = RosterUpload::findOrFail($id);
        $upload->update([
            'status' => 'approved',
            'approved_by' => auth()->id(),
            'approved_at' => now(),
        ]);

        return redirect()->back()->with('success', 'Roster berhasil di-approve!');
    }

    public function reject($id)
    {
        $upload = RosterUpload::findOrFail($id);
        $upload->update([
            'status' => 'rejected',
            'approved_by' => auth()->id(),
            'approved_at' => now(),
        ]);

        return redirect()->back()->with('success', 'Roster telah ditolak.');
    }

    public function history()
    {
        $uploads = RosterUpload::with(['uploadedBy', 'approvedBy'])->latest()->get();
        return view('admin.roster.history', compact('uploads'));
    }

    public function monthly()
    {
        $rosters = Roster::with(['employee'])->whereMonth('roster_date', now()->month)->get();
        return view('admin.roster.monthly', compact('rosters'));
    }
}
