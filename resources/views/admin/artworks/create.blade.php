@extends('layouts.admin', [
    'title' => 'Upload Karya Seni',
    'eyebrow' => 'Galeri Karya',
    'heading' => 'Upload Karya Seni Baru'
])

@section('actions')
    <a href="{{ route('admin.artworks.index') }}" class="px-4 py-2 border border-[#C5C6CE] text-xs font-semibold uppercase tracking-wider rounded-sm hover:bg-[#F2F4F6]">&larr; Kembali</a>
@endsection

@section('content')
<form method="POST" action="{{ route('admin.artworks.store') }}" enctype="multipart/form-data">
    @csrf
    @include('admin.artworks._form')
</form>
@endsection
