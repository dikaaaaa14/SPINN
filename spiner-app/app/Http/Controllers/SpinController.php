<?php

namespace App\Http\Controllers;

use App\Models\Prize;
use App\Models\SpinLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SpinController extends Controller
{
    // ── SPINNER PAGE ──────────────────────────────────────────
    public function index()
    {
        $prizes = Prize::all();
        return view('spiner', compact('prizes'));
    }

    // ── SPIN ──────────────────────────────────────────────────
    public function spin()
    {
        $prizes = Prize::whereColumn('win_count', '<', 'stock')->get();
        if ($prizes->isEmpty()) {
            return response()->json(['error' => 'Semua hadiah habis!'], 400);
        }

        $pool = [];
        foreach ($prizes as $prize) {
            for ($i = 0; $i < $prize->probability; $i++) {
                $pool[] = $prize;
            }
        }

        $winner = $pool[array_rand($pool)];
        $winner->increment('win_count');
        SpinLog::create(['prize_id' => $winner->id, 'prize_name' => $winner->name]);

        return response()->json([
            'id'         => $winner->id,
            'prize'      => $winner->name,
            'image'      => $winner->image ? asset('storage/' . $winner->image) : null,
            'total_spin' => SpinLog::count(),
        ]);
    }

    // ── COUNT ─────────────────────────────────────────────────
    public function count()
    {
        return response()->json(['total' => SpinLog::count()]);
    }

    // ── RESULTS PAGE ──────────────────────────────────────────
    public function results()
    {
        $logs   = SpinLog::latest()->paginate(20);
        $prizes = Prize::all();

        $stats = ['total' => SpinLog::count(), 'prizes' => []];
        foreach ($prizes as $prize) {
            $stats['prizes'][] = [
                'name'  => $prize->name,
                'count' => SpinLog::where('prize_name', $prize->name)->count(),
                'color' => $prize->color,
            ];
        }

        return view('result', compact('logs', 'stats'));
    }

    // ── EXPORT CSV ────────────────────────────────────────────
    public function exportCsv()
    {
        $logs     = SpinLog::latest()->get();
        $filename = 'spin_results_' . now()->format('Ymd_His') . '.csv';
        $headers  = [
            'Content-Type'        => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"$filename\"",
        ];

        $callback = function () use ($logs) {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['No', 'Hadiah', 'Waktu']);
            foreach ($logs as $i => $log) {
                fputcsv($file, [$i + 1, $log->prize_name, $log->created_at->format('d/m/Y H:i:s')]);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    // ── ADMIN PAGE ────────────────────────────────────────────
    public function admin()
    {
        $prizes = Prize::orderBy('id')->get();
        return view('admin', compact('prizes'));
    }

    // ── STORE PRIZE ───────────────────────────────────────────
    public function storePrize(Request $request)
    {
        $request->validate([
            'name'        => 'required|string|max:100',
            'probability' => 'required|integer|min:1|max:100',
            'stock'       => 'required|integer|min:1',
            'color'       => 'required|string',
            'image'       => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('prizes', 'public');
        }

        Prize::create([
            'name'        => $request->name,
            'probability' => $request->probability,
            'stock'       => $request->stock,
            'win_count'   => 0,
            'color'       => $request->color,
            'image'       => $imagePath,
        ]);

        return redirect('/admin')->with('success', 'Hadiah berhasil ditambahkan!');
    }

    // ── UPDATE PRIZE ──────────────────────────────────────────
    public function updatePrize(Request $request, Prize $prize)
    {
        $request->validate([
            'name'        => 'required|string|max:100',
            'probability' => 'required|integer|min:1|max:100',
            'stock'       => 'required|integer|min:1',
            'color'       => 'required|string',
            'image'       => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $data = [
            'name'        => $request->name,
            'probability' => $request->probability,
            'stock'       => $request->stock,
            'color'       => $request->color,
        ];

        if ($request->hasFile('image')) {
            // Hapus gambar lama
            if ($prize->image) {
                Storage::disk('public')->delete($prize->image);
            }
            $data['image'] = $request->file('image')->store('prizes', 'public');
        }

        // Hapus gambar jika dicentang
        if ($request->has('remove_image') && $prize->image) {
            Storage::disk('public')->delete($prize->image);
            $data['image'] = null;
        }

        $prize->update($data);

        return redirect('/admin')->with('success', 'Hadiah berhasil diperbarui!');
    }

    // ── DELETE PRIZE ──────────────────────────────────────────
    public function deletePrize(Prize $prize)
    {
        SpinLog::where('prize_id', $prize->id)->delete();
    
        if ($prize->image) {
        Storage::disk('public')->delete($prize->image);
        }
        $prize->delete();

        return redirect('/admin')->with('success', 'Hadiah berhasil dihapus!');
    }

    // ── RESET WIN COUNT ───────────────────────────────────────
    public function resetWinCount()
    {
        Prize::query()->update(['win_count' => 0]);
        SpinLog::query()->delete();
        return redirect('/admin')->with('success', 'Data spin berhasil direset!');
    }
}