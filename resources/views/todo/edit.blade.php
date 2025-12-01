@extends('layouts.app')

@section('content')

<style>
    /* === Background Pink Gradient === */
    body {
        background: linear-gradient(135deg, #ff6fa8, #ffb3d9, #ff8fc6);
        min-height: 100vh;
        background-attachment: fixed;
    }

    /* === Card Glass Effect === */
    .card {
        border-radius: 20px;
        background: rgba(255, 255, 255, 0.82);
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.18);
        backdrop-filter: blur(12px);
        border: 1px solid rgba(255, 255, 255, 0.4);
    }

    /* Title */
    h1 {
        font-weight: 800;
        color: #fff;
        text-shadow: 0 4px 10px rgba(0,0,0,0.3);
    }
    p {
        color: #f8f8f8;
        font-size: 15px;
    }

    label {
        font-weight: 600;
        color: #4a3a3a;
    }

    /* Input style */
    .form-control {
        background: #ffe7f1;
        border: 1px solid #f7bfd7;
        color: #4b2d34;
        font-weight: 500;
    }
    .form-control:focus {
        border-color: #ff4f9a;
        box-shadow: 0 0 0 0.25rem rgba(255, 79, 154, 0.35);
    }

    /* Buttons Pink */
    .btn-pink {
        background: #ff4f9a;
        color: white;
        font-weight: bold;
        border: none;
        padding: 10px 22px;
        box-shadow: 0 0 12px rgba(255, 79, 154, 0.6);
        transition: 0.25s;
    }
    .btn-pink:hover {
        background: #ff2d84;
        transform: scale(1.05);
        box-shadow: 0 0 18px rgba(255, 45, 132, 0.9);
    }

    .btn-grey {
        background: #e4d5d9;
        color: #333;
        font-weight: bold;
        padding: 10px 22px;
        border: none;
        transition: 0.2s;
    }
    .btn-grey:hover {
        background: #d2c4c8;
    }

    /* Statistics text */
    .stat-title {
        color: #4b2d34;
        font-weight: 700;
    }

    .stat-number {
        font-weight: 800;
    }
</style>

<div class="row justify-content-center">
    <div class="col-md-8">

        <!-- TITLE -->
        <div class="mb-4 text-center">
            <h1><i class="fas fa-edit"></i> Edit To-Do List</h1>
            <p>Update nama daftar tugas Anda</p>
        </div>

        <!-- Card Edit Form -->
        <div class="card mb-4">
            <div class="card-body p-4">
                <form action="{{ route('lists.update', $list->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label class="form-label">List Name</label>
                        <input type="text" 
                               name="name" 
                               class="form-control form-control-lg" 
                               value="{{ old('name', $list->name) }}"
                               required
                               autofocus>

                        @error('name')
                            <div class="text-danger mt-2">
                                <i class="fas fa-exclamation-circle"></i> {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-pink">
                            <i class="fas fa-save"></i> Update List
                        </button>
                        <a href="{{ route('lists.index') }}" class="btn btn-grey">
                            <i class="fas fa-arrow-left"></i> Back
                        </a>
                    </div>

                </form>
            </div>
        </div>

        <!-- Statistics -->
        <div class="card">
            <div class="card-body text-center">

                <h5 class="stat-title mb-3">List Statistics</h5>

                <div class="row">
                    <div class="col-4">
                        <h3 class="stat-number" style="color:#d63384;">
                            {{ $list->tasks->count() }}
                        </h3>
                        <small>Total Tasks</small>
                    </div>

                    <div class="col-4">
                        <h3 class="stat-number" style="color:#7bc67b;">
                            {{ $list->tasks->where('is_done', true)->count() }}
                        </h3>
                        <small>Completed</small>
                    </div>

                    <div class="col-4">
                        <h3 class="stat-number" style="color:#ff7b7b;">
                            {{ $list->tasks->where('is_done', false)->count() }}
                        </h3>
                        <small>Pending</small>
                    </div>
                </div>

            </div>
        </div>

    </div>
</div>

@endsection
