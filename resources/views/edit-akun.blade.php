@extends('layouts.app')

@section('content')

<div class="container">

<div class="card">

<div class="card-header">

<h4>Edit Akun</h4>

</div>

<div class="card-body">

<form action="{{ route('akun.update',$user->username) }}" method="POST">

@csrf
@method('PUT')

<div class="mb-3">

<label>Username</label>

<input type="text"

class="form-control"

value="{{ $user->username }}"

readonly>

</div>

<div class="mb-3">

<label>Password Baru</label>

<input

type="password"

name="password"

class="form-control"

required>

</div>

<div class="mb-3">

<label>Role</label>

<select

name="role"

class="form-select">

<option

value="admin"

{{ $user->role=='admin'?'selected':'' }}>

Admin

</option>

<option

value="user"

{{ $user->role=='user'?'selected':'' }}>

User

</option>

</select>

</div>

<button

class="btn btn-primary">

Simpan

</button>

<a

href="{{ route('kelola-akun') }}"

class="btn btn-secondary">

Kembali

</a>

</form>

</div>

</div>

</div>

@endsection