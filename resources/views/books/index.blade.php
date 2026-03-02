@extends('layouts.app')

@section('content')
<div class="container mt-4">

    {{-- ================= HEADER ================= --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold mb-0">📚 Data Books</h2>
        <a href="{{ route('books.create') }}"
           class="btn btn-primary rounded-pill px-4 shadow-sm">
            + Tambah
        </a>
    </div>

    {{-- ================= SUCCESS MESSAGE ================= --}}
    @if(session('success'))
        <div class="alert alert-success shadow-sm">
            {{ session('success') }}
        </div>
    @endif

    {{-- ================= STATISTICS ================= --}}
    <div class="bg-light rounded-3 p-3 mb-4 shadow-sm">
        <div class="d-flex flex-wrap align-items-center gap-4">

            {{-- Total Books --}}
            <div>
                <small class="text-muted">Total Books</small><br>
                <span class="fw-bold fs-5 text-primary">
                    {{ $totalBooks }}
                </span>
            </div>

            <div class="vr"></div>

            {{-- Total Per Category --}}
            <div class="d-flex flex-wrap gap-4">
                @foreach($categories as $category)
                    <div>
                        <small class="text-muted">
                            {{ $category->nama_kategori }}
                        </small><br>
                        <span class="fw-semibold">
                            {{ $totalPerCategory[$category->id] ?? 0 }}
                        </span>
                    </div>
                @endforeach
            </div>

        </div>
    </div>

    {{-- ================= FILTER ================= --}}
    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('books.index') }}">
                <div class="row g-3 align-items-center">

                    <div class="col-md-5">
                        <input type="text"
                               name="search"
                               class="form-control rounded-pill"
                               placeholder="Cari Judul..."
                               value="{{ request('search') }}">
                    </div>

                    <div class="col-md-4">
                        <select name="category_id"
                                class="form-select rounded-pill">
                            <option value="">-- Semua Kategori --</option>

                            @foreach($categories as $category)
                                <option value="{{ $category->id }}"
                                    {{ request('category_id') == $category->id ? 'selected' : '' }}>
                                    {{ $category->nama_kategori }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-3 d-flex gap-2">
                        <button type="submit"
                                class="btn btn-primary rounded-pill w-100">
                            Filter
                        </button>

                        <a href="{{ route('books.index') }}"
                           class="btn btn-outline-secondary rounded-pill w-100">
                            Reset
                        </a>
                    </div>

                </div>
            </form>
        </div>
    </div>

    {{-- ================= TABLE ================= --}}
    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-0">

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">

                    <thead class="table-light">
                        <tr>
                            <th class="ps-4">No</th>
                            <th>Category</th>
                            <th>Judul</th>
                            <th>Penulis</th>
                            <th>Tahun</th>
                            <th>Stok</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($books as $key => $book)
                            <tr>
                                <td class="ps-4">
                                    {{ $key + 1 }}
                                </td>

                                <td>
                                    {{ $book->category->nama_kategori ?? '-' }}
                                </td>

                                <td class="fw-semibold">
                                    {{ $book->judul }}
                                </td>

                                <td>
                                    {{ $book->penulis }}
                                </td>

                                <td>
                                    {{ $book->tahun_terbit }}
                                </td>

                                <td>
                                    <span class="badge bg-info px-3 py-2">
                                        {{ $book->stok }}
                                    </span>
                                </td>

                                <td class="text-center">

                                    {{-- Edit --}}
                                    <a href="{{ route('books.edit', $book->id) }}"
                                       class="btn btn-sm btn-warning rounded-pill px-3">
                                        Edit
                                    </a>

                                    {{-- Delete --}}
                                    <form action="{{ route('books.destroy', $book->id) }}"
                                          method="POST"
                                          class="d-inline">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="btn btn-sm btn-danger rounded-pill px-3"
                                                onclick="return confirm('Yakin hapus data?')">
                                            Hapus
                                        </button>
                                    </form>

                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7"
                                    class="text-center py-4 text-muted">
                                    Tidak ada data ditemukan
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>

        </div>
    </div>

</div>
@endsection