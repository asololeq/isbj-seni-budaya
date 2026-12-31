@extends('layouts.admin', [
    'title' => 'Edit Agenda Pameran',
    'eyebrow' => 'Agenda Pameran',
    'heading' => 'Edit Agenda Pameran'
])

@section('actions')
    <a href="{{ route('admin.exhibitions.index') }}" class="px-4 py-2 border border-[#C5C6CE] text-xs font-semibold uppercase tracking-wider rounded-sm hover:bg-[#F2F4F6]">&larr; Kembali</a>
@endsection

@section('content')
<form method="POST" action="{{ route('admin.exhibitions.update', $exhibition) }}" enctype="multipart/form-data">
    @csrf
    @method('PUT')
    @include('admin.exhibitions._form')
</form>
@endsection
