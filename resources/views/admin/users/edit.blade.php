@extends('layouts.admin', [
    'title' => 'Edit Pengguna',
    'eyebrow' => 'Manajemen Pengguna',
    'heading' => 'Edit Akun Pengguna'
])

@section('actions')
    <a href="{{ route('admin.users.index') }}" class="px-4 py-2 border border-[#C5C6CE] text-xs font-semibold uppercase tracking-wider rounded-sm hover:bg-[#F2F4F6]">&larr; Kembali</a>
@endsection

@section('content')
<form method="POST" action="{{ route('admin.users.update', $user) }}">
    @csrf
    @method('PUT')
    @include('admin.users._form')
</form>
@endsection
