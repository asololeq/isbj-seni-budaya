@extends('layouts.admin', [
    'title' => 'Edit Berita',
    'eyebrow' => 'Berita Kampus',
    'heading' => 'Edit Berita'
])

@section('actions')
    <a href="{{ route('admin.news.index') }}" class="px-4 py-2 border border-[#C5C6CE] text-xs font-semibold uppercase tracking-wider rounded-sm hover:bg-[#F2F4F6]">
        &larr; Kembali
    </a>
@endsection

@section('content')
<form method="POST" action="{{ route('admin.news.update', $news) }}" enctype="multipart/form-data">
    @csrf
    @method('PUT')
    @include('admin.news._form')
</form>
@endsection
