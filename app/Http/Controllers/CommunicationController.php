<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\HandlesSheets;
use App\Models\Communication;
use App\Models\Training;
use App\Support\ListFilter;
use App\Support\Sheets\CommunicationSheet;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class CommunicationController extends Controller
{
    use HandlesSheets;

    public function index(Request $request): View
    {
        $query = Communication::with('training')->latest();
        ListFilter::search($query, $request, ['subject', 'message']);
        ListFilter::equals($query, $request, ['saluran' => 'channel', 'status_pesan' => 'status', 'pelatihan' => 'training_id']);

        return view('communications.index', [
            'communications' => $query->paginate(25)->withQueryString(),
            'trainings' => Training::latest()->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'training_id' => ['nullable', 'exists:trainings,id'],
            'channel' => ['required', 'string', 'max:50'],
            'subject' => ['required', 'string', 'max:255'],
            'message' => ['required', 'string'],
            'status' => ['required', 'string', 'max:50'],
        ]);

        Communication::create($validated);

        return redirect()->route('communications.index')->with('success', 'Pesan komunikasi berhasil dikirim.');
    }

    public function export(): BinaryFileResponse
    {
        return $this->exportSheet(new CommunicationSheet);
    }

    public function import(Request $request): RedirectResponse
    {
        return $this->importSheet($request, new CommunicationSheet);
    }
}
