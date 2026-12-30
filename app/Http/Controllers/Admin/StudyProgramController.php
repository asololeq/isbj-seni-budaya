<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\StudyProgram;
use App\Http\Requests\StudyProgramRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class StudyProgramController extends Controller
{
    public function index(Request $request)
    {
        $this->authorize('viewAny', StudyProgram::class);
        $programs = StudyProgram::when($request->search, fn($q) => $q->where('name', 'like', "%{$request->search}%"))
            ->paginate(10);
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
        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('programs', 'public');
        }
        StudyProgram::create($data);
        return redirect()->route('admin.study-programs.index')->with('success', 'Program Studi dibuat.');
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
        if ($request->hasFile('image')) {
            if ($studyProgram->image) Storage::disk('public')->delete($studyProgram->image);
            $data['image'] = $request->file('image')->store('programs', 'public');
        }
        $studyProgram->update($data);
        return redirect()->route('admin.study-programs.index')->with('success', 'Program Studi diperbarui.');
    }

    public function destroy(StudyProgram $studyProgram)
    {
        $this->authorize('delete', $studyProgram);
        if ($studyProgram->image) Storage::disk('public')->delete($studyProgram->image);
        $studyProgram->delete();
        return redirect()->route('admin.study-programs.index')->with('success', 'Program Studi dihapus.');
    }
}
