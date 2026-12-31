@extends('layouts.admin', [
    'title' => 'Edit Pengumuman',
    'eyebrow' => 'Pengumuman Akademik',
    'heading' => 'Edit Pengumuman'
])

@section('actions')
    <a href="{{ route('admin.announcements.index') }}" class="px-4 py-2 border border-[#C5C6CE] text-xs font-semibold uppercase tracking-wider rounded-sm hover:bg-[#F2F4F6]">&larr; Kembali</a>
@endsection

@section('content')
<form method="POST" action="{{ route('admin.announcements.update', $announcement) }}" enctype="multipart/form-data">
    @csrf
    @method('PUT')
    @include('admin.announcements._form')
</form>
@endsection
