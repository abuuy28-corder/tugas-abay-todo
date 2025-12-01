@extends('layouts.app')

@section('content')

<style>
    /* ===== STATISTIC CARDS ===== */
    .stat-card {
        background: #ffeaf4;
        border: 1px solid #ffcee6;
        padding: 25px 10px;
        border-radius: 18px;
        box-shadow: 0 4px 15px rgba(255,120,170,0.25);
        transition: 0.3s;
    }

    .stat-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 6px 18px rgba(255,120,170,0.35);
    }

    .stat-icon {
        font-size: 32px;
        margin-bottom: 10px;
        color: #ff82bd;
    }

    .stat-number {
        font-size: 32px;
        font-weight: 700;
        color: #ff5fa6;
    }

    .stat-label {
        font-size: 15px;
        color: #7a4f63;
    }

    /* ===== TASK CARD PINK ===== */
    .task-wrapper {
        background: #ffeaf4;
        border: 1px solid #ffcee6;
        border-radius: 18px;
        box-shadow: 0 4px 12px rgba(255,130,189,0.2);
    }

    .task-header {
        background: #ffd3ea;
        padding: 14px 18px;
        border-radius: 18px 18px 0 0;
        font-weight: 700;
        color: #7a3c59;
    }

    .task-item {
        background: #fff6fa;
        border: 1px solid #ffd8ec;
        border-radius: 12px;
        padding: 12px 15px;
        margin-bottom: 10px;
    }

    /* BUTTONS */
    .btn-pink {
        background: #ff82bd;
        color: #fff;
        border-radius: 10px;
    }

    .btn-pink:hover {
        background: #ff6db1;
        color: #fff;
    }

    .btn-soft-pink {
        background: #ffc3de;
        color: #7a3c59;
        border-radius: 10px;
    }

    .btn-soft-pink:hover {
        background: #ffabcd;
        color: #7a3c59;
    }

    .status-badge {
        background: #61b36b;
        color: white;
        padding: 4px 8px;
        border-radius: 8px;
        font-size: 12px;
        font-weight: 600;
    }

</style>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 style="font-weight:700;">Daftar Tugasku</h1>
    <a href="{{ route('lists.create') }}" class="btn btn-pink">Tambahan Tugas Baru</a>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" 
         role="alert" 
         style="background:#d8ffd8; color:#355f3e;">
        <i class="fas fa-check-circle"></i> {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif



@if($lists->count() > 0)

<!-- ====== STATISTICS ====== -->
<div class="row text-center mb-4">

    <div class="col-md-4 mb-3">
        <div class="stat-card">
            <i class="fas fa-list stat-icon"></i>
            <div class="stat-number">{{ $lists->count() }}</div>
            <div class="stat-label">Total Daftar Tugas</div>
        </div>
    </div>

    <div class="col-md-4 mb-3">
        <div class="stat-card">
            <i class="fas fa-check-circle stat-icon"></i>
            <div class="stat-number">
                {{ $lists->sum(fn($list) => $list->tasks->where('is_done', true)->count()) }}
            </div>
            <div class="stat-label">Tugas Selesai</div>
        </div>
    </div>

    <div class="col-md-4 mb-3">
        <div class="stat-card">
            <i class="fas fa-clock stat-icon"></i>
            <div class="stat-number">
                {{ $lists->sum(fn($list) => $list->tasks->where('is_done', false)->count()) }}
            </div>
            <div class="stat-label">Tugas Tertunda</div>
        </div>
    </div>

</div>



<!-- ====== LOOP LISTS ====== -->
@foreach ($lists as $list)
    <div class="task-wrapper mb-4">

        <div class="task-header d-flex justify-content-between align-items-center">
            <span>{{ $list->name }}</span>

            <div>
                <a href="{{ route('lists.edit', $list->id) }}" class="btn btn-soft-pink btn-sm">Edit</a>

                <form action="{{ route('lists.destroy', $list->id) }}" 
                      method="POST" style="display:inline"
                      onsubmit="return confirm('Yakin ingin menghapus daftar ini beserta semua tugasnya?')">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-soft-pink btn-sm">Hapus</button>
                </form>
            </div>
        </div>

        <div class="card-body">

            {{-- LIST TASKS --}}
            @if ($list->tasks->count() > 0)
                @foreach ($list->tasks as $task)

                    <div class="task-item d-flex justify-content-between align-items-center">

                        <div>
                            @if ($task->is_done)
                                <del>{{ $task->name }}</del>
                                <span class="status-badge">Selesai</span>
                            @else
                                {{ $task->name }}
                            @endif
                        </div>

                        <div class="d-flex gap-2">
                            @if (!$task->is_done)
                            <form action="{{ route('tasks.done', $task->id) }}" method="POST">
                                @csrf
                                @method('PUT')
                                <button class="btn btn-pink btn-sm">Selesai</button>
                            </form>
                            @endif

                            <form action="{{ route('tasks.destroy', $task->id) }}" method="POST"
                                  onsubmit="return confirm('Hapus tugas ini?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-soft-pink btn-sm">Hapus</button>
                            </form>
                        </div>

                    </div>

                @endforeach
            @endif

            {{-- ADD NEW TASK --}}
            <form action="{{ route('tasks.store', $list->id) }}" method="POST" class="mt-3">
                @csrf

                <div class="input-group">
                    <input type="text" 
                           name="name" 
                           class="form-control" 
                           placeholder="Tambah tugas baru..." required
                           style="background:#fff6fa; border:1px solid #ffcee6;">

                    <button class="btn btn-pink" type="submit">
                        Tambahkan Tugas
                    </button>
                </div>

                @error('name')
                    <div class="text-danger mt-1">{{ $message }}</div>
                @enderror

            </form>

        </div>
    </div>
@endforeach



@else
    <div class="text-center mt-5">
        <h3>Belum Ada Daftar</h3>
        <p>Buat daftar tugas pertama Anda untuk memulai!</p>
        <a href="{{ route('lists.create') }}" class="btn btn-pink btn-lg">Buat tugas pertama kamu</a>
    </div>
@endif


@endsection