@extends('layouts.app')

@section('content')

<style>
    /* === Background Pink Modern Soft Gradient === */
    body {
        background: linear-gradient(135deg, #ff6fa8, #ffb3d9, #ff8fc6);
        min-height: 100vh;
        background-attachment: fixed;
    }

    /* === Card Glass Effect === */
    .card {
        border-radius: 22px;
        background: rgba(255, 255, 255, 0.82);
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
        backdrop-filter: blur(12px);
        border: 1px solid rgba(255, 255, 255, 0.4);
    }

    /* === Title Styling === */
    .page-title {
        font-weight: 800;
        font-size: 32px;
        color: #ffffff;
        text-shadow: 0 4px 10px rgba(0,0,0,0.25);
    }

    label {
        color: #444;
        font-size: 15px;
        font-weight: 600;
    }

    /* === Button Pink Neon === */
    .btn-primary {
        background: #ff4f9a;
        border: none;
        font-weight: bold;
        padding: 10px 20px;
        transition: 0.25s;
        box-shadow: 0 0 12px rgba(255, 79, 154, 0.6);
    }
    .btn-primary:hover {
        background: #ff2d84;
        transform: scale(1.05);
        box-shadow: 0 0 18px rgba(255, 45, 132, 0.9);
    }

    .btn-secondary {
        background: #e6e6e6;
        border: none;
        padding: 10px 20px;
        font-weight: bold;
        transition: 0.2s;
    }
    .btn-secondary:hover {
        background: #d4d4d4;
    }
</style>

<div class="row justify-content-center">
    <div class="col-md-8">

        <!-- Page Title -->
        <div class="mb-4 text-center">
            <h1 class="page-title">
                <i class="fas fa-plus-circle"></i> Buat Daftar Tugas Baru
            </h1>
            <p class="text-light">Atur tugas Anda dengan membuat daftar baru</p>
        </div>

        <!-- Card -->
        <div class="card">
            <div class="card-body p-4">

                <form action="{{ route('lists.store') }}" method="POST">
                    @csrf

                    <!-- Input Name -->
                    <div class="mb-4">
                        <label class="form-label">
                            <i class="fas fa-tag"></i> Nama
                        </label>
                        <input type="text" 
                               name="name" 
                               class="form-control form-control-lg" 
                               value="{{ old('name') }}"
                               placeholder="Contoh: Tugas Harian, Kuliah, Kerjaan"
                               required
                               autofocus>

                        @error('name')
                            <small class="text-danger d-block mt-2">
                                <i class="fas fa-exclamation-circle"></i> {{ $message }}
                            </small>
                        @enderror
                    </div>

                    <!-- Buttons -->
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Buat List
                        </button>
                        <a href="{{ route('lists.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Kembali
                        </a>
                    </div>

                </form>

            </div>
        </div>

    </div>
</div>

@endsection
