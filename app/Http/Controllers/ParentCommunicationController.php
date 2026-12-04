<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\HandlesSheets;
use App\Models\Generus;
use App\Models\Guardian;
use App\Models\ParentCommunication;
use App\Support\ListFilter;
use App\Support\Sheets\ParentCommunicationSheet;
use App\Support\StudentScope;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class ParentCommunicationController extends Controller
{
    use HandlesSheets;

    private const PERMISSION = 'manage-parent-communications';

    public function index(Request $request): View
    {
        $viewIds = StudentScope::viewIds($request->user(), self::PERMISSION);
        $manageIds = StudentScope::manageIds($request->user(), self::PERMISSION);

        return view('parent-communications.index', [
            'communications' => StudentScope::limit(
                ListFilter::equals(
                    ListFilter::search(ParentCommunication::with(['generus', 'guardian', 'teacher']), $request, ['subject', 'message', 'generus.full_name', 'guardian.full_name']),
                    $request,
                    ['saluran' => 'channel'],
                )->latest('communicated_at')->latest('id'),
                $viewIds,
            )->paginate(25)->withQueryString(),
            'generus' => StudentScope::limit(Generus::where('status', 'active')->orderBy('full_name'), $manageIds, 'id')->get(),
            'guardians' => Guardian::with('generus:id,full_name')
                ->whereHas('generus', fn ($query) => $viewIds === null ? $query : $query->whereIn('generus.id', $viewIds))
                ->orderBy('full_name')
                ->get(),
            'channels' => ParentCommunication::CHANNELS,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'generus_id' => ['required', StudentScope::existsRule($request->user(), self::PERMISSION)],
            'guardian_id' => [
                'nullable',
                Rule::exists('generus_guardian', 'guardian_id')->where('generus_id', $request->input('generus_id')),
            ],
            'channel' => ['required', Rule::in(ParentCommunication::CHANNELS)],
            'communicated_at' => ['required', 'date'],
            'subject' => ['nullable', 'string', 'max:255'],
            'message' => ['required', 'string'],
        ], [
            'guardian_id.exists' => 'Orang tua/wali yang dipilih bukan wali dari generus tersebut.',
        ]);

        ParentCommunication::create([...$validated, 'teacher_id' => $request->user()->teacher_id]);

        return redirect()->route('parent-communications.index')->with('success', 'Catatan komunikasi berhasil ditambahkan.');
    }

    public function export(Request $request): BinaryFileResponse
    {
        return $this->exportSheet(new ParentCommunicationSheet($request->user()));
    }

    public function import(Request $request): RedirectResponse
    {
        return $this->importSheet($request, new ParentCommunicationSheet($request->user()));
    }
}
