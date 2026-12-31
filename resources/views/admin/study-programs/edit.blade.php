@extends('layouts.admin', [
    'title' => 'Edit Program Studi',
    'eyebrow' => 'Program Studi',
    'heading' => 'Edit Program Studi'
])

@section('actions')
    <a href="{{ route('admin.study-programs.index') }}" class="px-4 py-2 border border-[#C5C6CE] text-xs font-semibold uppercase tracking-wider rounded-sm hover:bg-[#F2F4F6]">&larr; Kembali</a>
@endsection

@section('content')
<form method="POST" action="{{ route('admin.study-programs.update', $studyProgram) }}" enctype="multipart/form-data">
    @csrf
    @method('PUT')
    @include('admin.study-programs._form')
</form>
@endsection
