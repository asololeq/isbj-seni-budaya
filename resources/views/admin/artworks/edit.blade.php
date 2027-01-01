@extends('layouts.admin', [
    'title' => 'Edit Karya Seni',
    'heading' => 'Edit Karya Seni'
])

@section('actions')
    <a href="{{ route('admin.artworks.index') }}" class="px-4 py-2 border border-[#C5C6CE] text-sm font-medium rounded-sm hover:bg-[#F2F4F6]">&larr; Kembali</a>
@endsection

@section('content')
<form method="POST" action="{{ route('admin.artworks.update', $artwork) }}" enctype="multipart/form-data">
    @csrf
    @method('PUT')
    @include('admin.artworks._form')
</form>
@endsection
