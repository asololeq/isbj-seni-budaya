@extends('layouts.admin', [
    'title' => 'Tambah Berita',
    'eyebrow' => 'Berita Kampus',
    'heading' => 'Tulis Berita Baru'
])

@section('actions')
    <a href="{{ route('admin.news.index') }}" class="px-4 py-2 border border-[#C5C6CE] text-xs font-semibold uppercase tracking-wider rounded-sm hover:bg-[#F2F4F6]">
        &larr; Kembali
    </a>
@endsection

@section('content')
<form method="POST" action="{{ route('admin.news.store') }}" enctype="multipart/form-data">
    @csrf
    @include('admin.news._form')
</form>
@endsection
