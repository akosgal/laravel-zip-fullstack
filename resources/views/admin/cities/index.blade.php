{{-- resources/views/admin/cities/index.blade.php --}}
<x-app-layout>
    {{-- Page header (Breeze slot) --}}
    <x-slot name="header">
        <div class="d-flex align-items-center justify-content-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight mb-0">Admin · Cities</h2>
            <a href="{{ route('admin.cities.create') }}" class="btn btn-primary btn-sm">
                + Add city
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
                    <strong>Cities</strong>
                    <span class="text-muted small">
                        Page {{ $cities->currentPage() }} of {{ $cities->lastPage() }}
                    </span>
                </div>

                <div class="table-responsive">
                    <table class="table table-striped align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th style="width: 80px;">ID</th>
                                <th style="width: 140px;">Postal</th>
                                <th>City</th>
                                <th>County</th>
                                <th style="width: 140px;">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($cities as $c)
                                <tr>
                                    <td>{{ $c->id }}</td>
                                    <td>{{ $c->postal_code }}</td>
                                    <td>{{ $c->name }}</td>
                                    <td>{{ $c->county->name ?? '' }}</td>
                                    <td>
                                        <form action="{{ route('admin.cities.destroy', $c) }}"
                                              method="POST"
                                              class="d-inline"
                                              onsubmit="return confirm('Delete city {{ $c->name }}?');">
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
                                    <td colspan="5" class="text-center text-muted py-4">No cities found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if($cities->hasPages())
                    <div class="card-footer bg-white">
                        {{-- Bootstrap pagination --}}
                        {{ $cities->links('pagination::bootstrap-5') }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>