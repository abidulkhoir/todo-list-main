@extends('layouts.app')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold" style="color: #093FB4;">
            <i class="fas fa-tachometer-alt me-2"></i> Dashboard
        </h2>
        <li class="nav-item">
            <a class="nav-link" href="{{ route('tasks.create') }}" style="color: #093FB4;">
                <i class="fas fa-square-plus me-1"></i> Buat Tugas
            </a>
        </li>
    </div>

    {{-- Search Bar --}}
    <form action="{{ route('tasks.index') }}" method="GET" class="mb-4">
        <div class="input-group shadow-sm">
            <input type="text" name="search" class="form-control" placeholder="Cari tugas..."
                value="{{ request('search') }}">
            <button class="btn" type="submit" style="background-color: #093FB4; color: #FFFCFB;">
                <i class="fas fa-search"></i> Cari
            </button>
        </div>
    </form>

    {{-- Pesan Status --}}
    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    {{-- Tabel Daftar Tugas --}}
    <div class="table-responsive">
        <table class="table table-bordered table-hover align-middle">
            <thead style="background-color: #FFD8D8;" class="text-dark">
                <tr>
                    <th>Judul</th>
                    <th>Deskripsi</th>
                    <th>Prioritas</th>
                    <th>Tenggat Waktu</th>
                    <th>File</th>
                    <th>Gambar</th>
                    <th>Status</th>

                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($tasks as $task)
                    <tr>
                        <td class="{{ $task->completed ? 'text-decoration-line-through text-muted' : '' }}">
                            {{ $task->title }}
                        </td>
                        <td class="{{ $task->completed ? 'text-decoration-line-through text-muted' : '' }}">
                            {{ $task->description }}
                        </td>
                        <td>
                            @php $priority = strtolower($task->priority); @endphp
                            @if ($priority === 'low')
                                <span class="badge" style="background-color: #7CB518;">Low</span>
                            @elseif ($priority === 'medium')
                                <span class="badge" style="background-color: #FFD700; color: #000;">Medium</span>
                            @elseif ($priority === 'high')
                                <span class="badge" style="background-color: #ED3500;">High</span>
                            @else
                                <span class="badge bg-secondary">N/A</span>
                            @endif
                        </td>

                        <td>{{ \Carbon\Carbon::parse($task->due_date)->format('d M Y') }}</td>
                        <td>
                            @if ($task->file)
                                @php
                                    $ext = pathinfo($task->file, PATHINFO_EXTENSION);
                                    $gambarExts = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
                                @endphp
                                @if (in_array(strtolower($ext), $gambarExts))
                                    <img src="{{ asset('uploads/' . $task->file) }}" alt="Gambar Tugas"
                                        style="max-width: 100px; height: auto;">
                                @else
                                    <a href="{{ asset('uploads/' . $task->file) }}"
                                        target="_blank">{{ $task->file }}</a>
                                @endif
                            @else
                                Tidak ada file
                            @endif
                        </td>
                        <td>
                            @if ($task->gambar)
                                <img src="{{ asset('uploads/' . $task->gambar) }}" alt="Gambar"
                                    style="max-width: 100px; height: auto;">
                            @else
                                Tidak ada gambar
                            @endif
                        </td>
                        <td class="text-center">
                            <form action="{{ route('tasks.toggleStatus', $task->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('PATCH')
                                <input type="checkbox" onchange="this.form.submit()"
                                    {{ $task->completed ? 'checked' : '' }}>
                            </form>
                        </td>
                        <td>
                            <a href="{{ route('tasks.edit', $task->id) }}" class="btn btn-sm" title="Edit Tugas"
                                style="background-color: #FFD700; color: #000;">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('tasks.destroy', $task->id) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm" title="Hapus Tugas"
                                    onclick="return confirm('Yakin ingin menghapus tugas ini?')"
                                    style="background-color: #ED3500; color: white;">
                                    <i class="fas fa-trash-alt"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center text-muted">Tidak ada tugas yang tersedia.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Tambahan efek --}}
    <style>
        .tambah-tugas-btn {
            transition: all 0.3s ease;
            border: 2px solid #093FB4;
            background-color: transparent;
            color: #093FB4;
        }

        .tambah-tugas-btn:hover {
            transform: scale(1.05);
            background-color: #093FB4;
            color: white;
        }

        .footer {
            background-color: #093FB4;
            color: #fff;
            padding: 1rem 0;
            text-align: center;
            margin-top: 40px;
        }

        html,
        body {
            height: 100%;
            background-color: #FFFCFB;
        }

        body {
            display: flex;
            flex-direction: column;
        }

        main {
            flex: 1;
        }
    </style>
@endsection
