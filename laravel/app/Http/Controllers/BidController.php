<?php

namespace App\Http\Controllers;

use App\Models\Bid;
use App\Models\Project;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class BidController extends Controller
{
    public function store(Request $request, Project $project): RedirectResponse
    {
        if (Auth::user()->role !== 'developer') {
            return back()->with('error', 'Hanya akun Developer yang dapat mengajukan penawaran.');
        }

        if ($project->status !== 'open') {
            return back()->with('error', 'Proyek ini sudah ditutup untuk penawaran.');
        }

        $alreadyBid = $project->bids()->where('developer_id', Auth::id())->exists();
        if ($alreadyBid) {
            return back()->with('error', 'Anda sudah mengajukan penawaran pada proyek ini.');
        }

        $validated = $request->validate([
            'amount' => ['required', 'numeric', 'min:10000'],
            'estimated_days' => ['required', 'integer', 'min:1', 'max:365'],
            'proposal' => ['required', 'string', 'min:10'],
        ]);

        $project->bids()->create([
            'developer_id' => Auth::id(),
            'amount' => $validated['amount'],
            'estimated_days' => $validated['estimated_days'],
            'proposal' => $validated['proposal'],
            'status' => 'pending',
        ]);

        return back()->with('success', 'Penawaran (Bid) berhasil dikirim!');
    }

    public function accept(Bid $bid): RedirectResponse
    {
        $project = $bid->project;

        if (Auth::id() !== $project->client_id && Auth::user()->role !== 'admin') {
            abort(403, 'Hanya pemilik proyek yang dapat memilih pemenang.');
        }

        DB::transaction(function () use ($project, $bid) {
            $project->bids()->where('id', '!=', $bid->id)->update(['status' => 'rejected']);
            $bid->update(['status' => 'accepted']);
            $project->update(['status' => 'in_progress']);
        });

        return back()->with('success', "Penawaran dari {$bid->developer->name} dipilih sebagai pemenang!");
    }

    public function destroy(Bid $bid): RedirectResponse
    {
        if (Auth::id() !== $bid->developer_id && Auth::user()->role !== 'admin') {
            abort(403, 'Anda tidak berhak membatalkan penawaran ini.');
        }

        if ($bid->status === 'accepted') {
            return back()->with('error', 'Penawaran yang sudah diterima tidak dapat dibatalkan.');
        }

        $bid->delete();

        return back()->with('success', 'Penawaran berhasil dibatalkan.');
    }
}