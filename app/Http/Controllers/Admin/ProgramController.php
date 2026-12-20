<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Program;
use App\Models\StaffAudit;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ProgramController extends Controller
{
    public function index(Request $request): View
    {
        abort_unless($request->user()->isAdministrator(), 403);
        $programs = Program::orderByRaw("CASE WHEN slug = 'general' THEN 0 ELSE 1 END")->orderBy('name')->get();
        $assignments = DB::table('program_staff')->get()->groupBy('program_id');
        $approvedStaff = config('admin.allowed_emails', []);

        return view('admin.programs', compact('programs', 'assignments', 'approvedStaff'));
    }

    public function store(Request $request): RedirectResponse
    {
        abort_unless($request->user()->isAdministrator(), 403);
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'slug' => ['required', 'string', 'max:120', 'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/', Rule::unique('programs', 'slug')],
            'kind' => ['required', Rule::in(['program', 'project'])],
            'staff' => ['nullable', 'array'],
            'staff.*' => [Rule::in(config('admin.allowed_emails', []))],
        ]);
        DB::transaction(function () use ($request, $data) {
            $program = Program::create([
                'name' => $data['name'], 'slug' => $data['slug'], 'kind' => $data['kind'],
                'is_active' => true, 'contact_enabled' => $request->boolean('contact_enabled'),
                'internship_enabled' => $request->boolean('internship_enabled'),
            ]);
            $this->assign($program, $data['staff'] ?? []);
            $this->audit($request, $program, 'program_created');
        });

        return back()->with('status', 'Program created. Approved intake links are listed below.');
    }

    public function update(Request $request, Program $program): RedirectResponse
    {
        abort_unless($request->user()->isAdministrator(), 403);
        abort_if($program->slug === 'general', 409, 'General intake is always available.');
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'kind' => ['required', Rule::in(['program', 'project'])],
            'staff' => ['nullable', 'array'],
            'staff.*' => [Rule::in(config('admin.allowed_emails', []))],
        ]);
        DB::transaction(function () use ($request, $program, $data) {
            $program->update([
                'name' => $data['name'], 'kind' => $data['kind'],
                'is_active' => $request->boolean('is_active'),
                'contact_enabled' => $request->boolean('contact_enabled'),
                'internship_enabled' => $request->boolean('internship_enabled'),
            ]);
            $this->assign($program, $data['staff'] ?? []);
            $this->audit($request, $program, 'program_updated');
        });

        return back()->with('status', 'Program updated.');
    }

    private function assign(Program $program, array $emails): void
    {
        DB::table('program_staff')->where('program_id', $program->id)->delete();
        foreach (array_unique($emails) as $email) {
            DB::table('program_staff')->insert(['program_id' => $program->id, 'email' => strtolower($email)]);
        }
    }

    private function audit(Request $request, Program $program, string $event): void
    {
        StaffAudit::create([
            'user_id' => $request->user()->id, 'event' => $event,
            'entity_type' => 'program', 'entity_id' => $program->id, 'program_id' => $program->id,
        ]);
    }

    public function auditLog(Request $request): View
    {
        abort_unless($request->user()->isAdministrator(), 403);
        $audits = StaffAudit::query()->with('actor')->latest()->orderByDesc('id')->paginate(40);

        return view('admin.audit', compact('audits'));
    }
}
