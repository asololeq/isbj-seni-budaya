@extends('layouts.admin', [
    'title' => 'Tambah Fasilitas',
    'heading' => 'Tambah Fasilitas Baru'
])

@section('actions')
    <a href="{{ route('admin.facilities.index') }}" class="px-4 py-2 border border-[#C5C6CE] text-sm font-medium rounded-sm hover:bg-[#F2F4F6]">&larr; Kembali</a>
@endsection

@section('content')
<form method="POST" action="{{ route('admin.facilities.store') }}" enctype="multipart/form-data">
    @csrf
    @include('admin.facilities._form')
</form>
@endsection
