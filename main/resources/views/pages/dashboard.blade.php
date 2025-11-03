@extends('layouts.app')
@section('title','Dashboard')

@section('content')
  <div class="p-3">
    <h4 class="mb-2">Halo, {{ session('admin_name') ?? 'User' }}!</h4>
    <p class="text-secondary">Ini halaman dashboard contoh.</p>
    <form method="POST" action="{{ route('logout') }}">@csrf
      <button class="btn btn-outline-danger">
        <i class="bi bi-box-arrow-right"></i> Logout
      </button>
    </form>
  </div>
@endsection
