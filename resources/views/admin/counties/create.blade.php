{{-- resources/views/admin/counties/create.blade.php --}}
<x-app-layout>
    {{-- Header --}}
    <x-slot name="header">
        <div class="d-flex align-items-center justify-content-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight mb-0">Admin · Add County</h2>
            <a href="{{ route('admin.counties.index') }}" class="btn btn-outline-secondary btn-sm">
                Back
            </a>
        </div>
    </x-slot>

    <div class="py-3 py-md-4">
        <div class="container">

            {{-- Global validation message (optional) --}}
            @if ($errors->any())
                <div class="alert alert-danger">
                    {{ $errors->first() }}
                </div>
            @endif

            <div class="card shadow-sm">
                <div class="card-header">
                    <strong>New County</strong>
                </div>

                <div class="card-body">
                    <form method="POST" action="{{ route('admin.counties.store') }}" class="row gy-3">
                        @csrf

                        <div class="col-12">
                            <label for="name" class="form-label">Name</label>
                            <input
                                id="name"
                                name="name"
                                type="text"
                                required
                                value="{{ old('name') }}"
                                class="form-control @error('name') is-invalid @enderror"
                                placeholder="Enter county name">
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12 d-flex gap-2">
                            <button type="submit" class="btn btn-primary">Save</button>
                            <a href="{{ route('admin.counties.index') }}" class="btn btn-light border">Cancel</a>
                        </div>
                    </form>
                </div> {{-- /.card-body --}}
            </div> {{-- /.card --}}
        </div> {{-- /.container --}}
    </div> {{-- /.py wrapper --}}
</x-app-layout>