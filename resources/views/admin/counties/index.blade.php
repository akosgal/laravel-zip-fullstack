{{-- resources/views/admin/counties/index.blade.php --}}
<x-app-layout>
    {{-- Page header (Breeze slot) --}}
    <x-slot name="header">
        <div class="d-flex align-items-center justify-content-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight mb-0">Admin · Counties</h2>
            <a href="{{ route('admin.counties.create') }}" class="btn btn-primary btn-sm">
                + Add county
            </a>
        </div>
    </x-slot>

    <div class="py-3 py-md-4">
        <div class="container">
            {{-- Flash messages --}}
            @if(session('status'))
                <div class="alert alert-success">{{ session('status') }}</div>
            @endif
            @if($errors->any())
                <div class="alert alert-danger">{{ $errors->first() }}</div>
            @endif

            {{-- Results card --}}
            <div class="card shadow-sm">
                <div class="card-header d-flex align-items-center justify-content-between">
                    <strong>Counties</strong>
                    <span class="text-muted small">
                        Page {{ $counties->currentPage() }} of {{ $counties->lastPage() }}
                    </span>
                </div>

                <div class="table-responsive">
                    <table class="table table-striped align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th style="width: 90px;">ID</th>
                                <th>Name</th>
                                <th style="width: 140px;">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($counties as $co)
                                <tr>
                                    <td>{{ $co->id }}</td>
                                    <td>{{ $co->name }}</td>
                                    <td>
                                        <form action="{{ route('admin.counties.destroy', $co) }}"
                                              method="POST"
                                              class="d-inline"
                                              onsubmit="return confirm('Delete county {{ $co->name }}?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger">
                                                Delete
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="text-center text-muted py-4">
                                        No counties found.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if($counties->hasPages())
                    <div class="card-footer bg-white">
                        {{-- Bootstrap pagination --}}
                        {{ $counties->links('pagination::bootstrap-5') }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>