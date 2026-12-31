@extends('layouts.admin', [
    'title' => 'Tambah Program Studi',
    'eyebrow' => 'Program Studi',
    'heading' => 'Tambah Program Studi Baru'
])

@section('actions')
    <a href="{{ route('admin.study-programs.index') }}" class="px-4 py-2 border border-[#C5C6CE] text-xs font-semibold uppercase tracking-wider rounded-sm hover:bg-[#F2F4F6]">&larr; Kembali</a>
@endsection

@section('content')
<form method="POST" action="{{ route('admin.study-programs.store') }}" enctype="multipart/form-data">
    @csrf
    @include('admin.study-programs._form')
</form>
@endsection
