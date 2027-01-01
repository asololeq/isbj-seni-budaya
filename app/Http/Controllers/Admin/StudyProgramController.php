<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StudyProgramRequest;
use App\Models\StudyProgram;
use Illuminate\Http\Request;

class StudyProgramController extends Controller
{
    public function index(Request $request)
    {
        $this->authorize('viewAny', StudyProgram::class);

        $programs = StudyProgram::query()
            ->when($request->search, fn ($q) => $q->whereILike('name', "%{$request->search}%"))
            ->when($request->status, fn ($q) => $q->where('status', $request->status))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.study-programs.index', compact('programs'));
    }

    public function create()
    {
        $this->authorize('create', StudyProgram::class);
        return view('admin.study-programs.create');
    }

    public function store(StudyProgramRequest $request)
    {
        $this->authorize('create', StudyProgram::class);
        $data = $request->validated();
        $disk = config('filesystems.uploads_disk', 'public');

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('programs', $disk);
        }

        StudyProgram::create($data);

        return redirect()->route('admin.study-programs.index')->with('success', 'Program Studi berhasil dibuat.');
    }

    public function edit(StudyProgram $studyProgram)
    {
        $this->authorize('update', $studyProgram);
        return view('admin.study-programs.edit', compact('studyProgram'));
    }

    public function update(StudyProgramRequest $request, StudyProgram $studyProgram)
    {
        $this->authorize('update', $studyProgram);
        $data = $request->validated();
        $disk = config('filesystems.uploads_disk', 'public');

        if ($request->hasFile('image')) {
            StudyProgram::deleteStoredFile($studyProgram->image);
            $data['image'] = $request->file('image')->store('programs', $disk);
        }

        $studyProgram->update($data);

        return redirect()->route('admin.study-programs.index')->with('success', 'Program Studi berhasil diperbarui.');
    }

    public function destroy(StudyProgram $studyProgram)
    {
        $this->authorize('delete', $studyProgram);
        StudyProgram::deleteStoredFile($studyProgram->image);
        $studyProgram->delete();

        return redirect()->route('admin.study-programs.index')->with('success', 'Program Studi dihapus.');
    }
}
