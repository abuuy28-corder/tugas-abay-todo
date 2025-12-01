@extends('layouts.app')

@section('content')

<style>
    /* ===== FILTER NAVIGATION ===== */
    .pink-pill {
        background: #ffb6d5;
        color: white;
        border-radius: 25px;
        padding: 8px 18px;
        transition: 0.3s ease;
    }
    .pink-pill:hover {
        background: #ff9cc8;
        color: #fff;
    }
    .pink-pill.active {
        background: #ff82bd !important;
        color: white !important;
        box-shadow: 0 4px 10px rgba(255,130,189,0.4);
    }

    /* ===== CARD STYLE ===== */
    .task-card {
        background: #ffeaf4;
        border: 1px solid #ffd3e8;
        border-radius: 18px;
        box-shadow: 0 4px 15px rgba(255,140,180,0.2);
    }

    .task-card-header {
        background:#ffd3e8;
        border-bottom:1px solid #ffc1df;
        border-radius: 18px 18px 0 0;
        padding: 14px 20px;
        font-weight: 600;
    }

    .task-item {
        background: #fff6fa;
        margin-bottom: 10px;
        border-radius: 14px;
        padding: 12px 15px;
        border: 1px solid #ffd8ec;
    }

    /* STATUS BADGE */
    .badge-pink {
        background:#ff82bd;
        color:white;
    }
    .badge-green {
        background:#61b36b;
        color:white;
    }

    /* BUTTONS */
    .btn-pink {
        background:#ff82bd;
        color:#fff;
        border-radius:10px;
    }
    .btn-pink:hover {
        background:#ff6cb1;
        color:#fff;
    }

    .btn-soft-pink {
        background:#ffb6d5;
        color:#fff;
        border-radius:10px;
    }
    .btn-soft-pink:hover {
        background:#ff9cc8;
        color:#fff;
    }

</style>

<div class="mb-4">
    <h1 style="font-weight:700;">
        <i class="fas fa-tasks"></i> Semua Tugas
    </h1>
    <p>Lihat dan kelola semua tugas Anda di satu tempat</p>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" 
         role="alert" 
         style="background:#d8ffd8; color:#355f3e;">
        <i class="fas fa-check-circle"></i> {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

@php
    $pendingTasks = $allTasks->where('is_done', false);
    $completedTasks = $allTasks->where('is_done', true);
@endphp

<!-- FILTER TABS -->
<ul class="nav nav-pills mb-4 gap-3">
    <li class="nav-item">
        <a href="{{ route('tasks.all', ['filter'=>'all']) }}" 
           class="pink-pill {{ request('filter','all')=='all' ? 'active' : '' }}">
           Semua Tugas
        </a>
    </li>

    <li class="nav-item">
        <a href="{{ route('tasks.all', ['filter'=>'pending']) }}" 
           class="pink-pill {{ request('filter')=='pending' ? 'active' : '' }}">
           Tertunda
        </a>
    </li>

    <li class="nav-item">
        <a href="{{ route('tasks.all', ['filter'=>'completed']) }}" 
           class="pink-pill {{ request('filter')=='completed' ? 'active' : '' }}">
           Selesai
        </a>
    </li>
</ul>

@php
    $filter = request('filter', 'all');
    $tasksToShow = $filter === 'all' ? $allTasks : ($filter === 'pending' ? $pendingTasks : $completedTasks);
@endphp

@if($tasksToShow->count() > 0)

    @foreach($tasksToShow->groupBy('todo_list_id') as $listId => $tasks)
        @php $list = $tasks->first()->list; @endphp

        <div class="task-card mb-4">
            <div class="task-card-header d-flex justify-content-between">
                <span>{{ $list->name }}</span>
                <span class="badge badge-pink">{{ $tasks->count() }} tasks</span>
            </div>

            <div class="card-body">
                @foreach($tasks as $task)
                    <div class="task-item d-flex justify-content-between align-items-center">

                        <div>
                            @if($task->is_done)
                                <del>{{ $task->name }}</del>
                                <span class="badge badge-green">Done</span>
                            @else
                                {{ $task->name }}
                            @endif
                        </div>

                        <div class="d-flex gap-2">
                            @if (!$task->is_done)
                                <form action="{{ route('tasks.done', $task->id) }}" method="POST">
                                    @csrf
                                    @method('PUT')
                                    <button class="btn btn-sm btn-pink">Selesai</button>
                                </form>
                            @endif

                            <form action="{{ route('tasks.destroy', $task->id) }}" 
                                  method="POST"
                                  onsubmit="return confirm('Yakin hapus tugas ini?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-soft-pink">Hapus</button>
                            </form>
                        </div>

                    </div>
                @endforeach
            </div>
        </div>

    @endforeach

@else
    <div class="text-center py-5">
        @if($filter=='pending')
            <h3>✨ Tidak Ada Tugas Tertunda</h3>
            <p>Good job! Semua tugas telah diselesaikan.</p>

        @elseif($filter=='completed')
            <h3>🌸 Belum Ada Tugas Selesai</h3>
            <p>Kerjakan beberapa tugas untuk melihatnya di sini!</p>

        @else
            <h3>🌷 Tidak Ada Tugas</h3>
            <p>Mulai dengan membuat daftar dan menambahkan tugas!</p>
            <a href="{{ route('lists.index') }}" class="btn btn-pink">Buka Daftar</a>
        @endif
    </div>
@endif

@endsection
