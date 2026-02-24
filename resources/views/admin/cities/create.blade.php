{{-- resources/views/admin/cities/create.blade.php --}}
<x-app-layout>
    {{-- Header --}}
    <x-slot name="header">
        <div class="d-flex align-items-center justify-content-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight mb-0">Admin · Add City</h2>
            <a href="{{ route('admin.cities.index') }}" class="btn btn-outline-secondary btn-sm">
                Back
            </a>
        </div>
    </x-slot>

    <div class="py-3 py-md-4">
        <div class="container">

            {{-- Global validation summary (optional) --}}
            @if ($errors->any())
                <div class="alert alert-danger">
                    {{ $errors->first() }}
                </div>
            @endif

            <div class="card shadow-sm">
                <div class="card-header">
                    <strong>New City</strong>
                </div>

                <div class="card-body">
                    <form method="POST" action="{{ route('admin.cities.store') }}" class="row g-3">
                        @csrf

                        {{-- Postal code --}}
                        <div class="col-12 col-md-4">
                            <label for="postal_code" class="form-label">Postal code</label>
                            <input
                                id="postal_code"
                                name="postal_code"
                                type="text"
                                maxlength="10"
                                required
                                value="{{ old('postal_code') }}"
                                class="form-control @error('postal_code') is-invalid @enderror">
                            @error('postal_code')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- City name --}}
                        <div class="col-12 col-md-4">
                            <label for="name" class="form-label">City name</label>
                            <input
                                id="name"
                                name="name"
                                type="text"
                                required
                                value="{{ old('name') }}"
                                class="form-control @error('name') is-invalid @enderror">
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- County --}}
                        <div class="col-12 col-md-4">
                            <label for="county_id" class="form-label">County</label>
                            <select
                                id="county_id"
                                name="county_id"
                                required
                                class="form-select @error('county_id') is-invalid @enderror">
                                @foreach(\App\Models\County::orderBy('name')->get() as $co)
                                    <option value="{{ $co->id }}" @selected(old('county_id') == $co->id)>
                                        {{ $co->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('county_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12 d-flex gap-2">
                            <button type="submit" class="btn btn-primary">Save</button>
                            <a href="{{ route('admin.cities.index') }}" class="btn btn-light border">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>