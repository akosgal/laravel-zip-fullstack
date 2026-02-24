{{-- resources/views/cities/index.blade.php --}}
<x-app-layout>
    {{-- Page header (Breeze slot) --}}
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Cities</h2>
    </x-slot>

    {{-- Force the filters panel open on ≥ lg while keeping collapse for mobile --}}
    <style>
        @media (min-width: 992px) { /* Bootstrap lg breakpoint */
            #filtersBody.collapse {
                display: block !important;   /* always visible on desktop */
                height: auto !important;     /* avoid collapse height animation artifacts */
                visibility: visible !important;
            }
        }
    </style>

    <div class="py-3 py-md-4">
        <div class="container">
            <div class="row g-3 g-lg-4">
                {{-- LEFT: Filters + Export + Email --}}
                <div class="col-12 col-lg-4">

                    {{-- Filters (GET) --}}
                    <div class="card shadow-sm">
                        <div class="card-header d-flex align-items-center justify-content-between">
                            <strong>Filters</strong>
                            {{-- Toggle only visible on mobile/tablet --}}
                            <button id="filtersToggle"
                                    class="btn btn-sm btn-outline-secondary d-lg-none"
                                    type="button"
                                    data-bs-toggle="collapse"
                                    data-bs-target="#filtersBody"
                                    aria-expanded="false"
                                    aria-controls="filtersBody">
                                Toggle
                            </button>
                        </div>

                        {{-- Collapsed on mobile; auto-open on desktop via CSS above --}}
                        <div id="filtersBody" class="card-body collapse">
                            <form method="GET" action="{{ route('cities.index') }}" class="row gy-3">
                                <div class="col-12">
                                    <label for="county_id" class="form-label">County</label>
                                    <select id="county_id" name="county_id" class="form-select">
                                        <option value="">— All —</option>
                                        @foreach($counties as $co)
                                            <option value="{{ $co->id }}" @selected(($countyId ?? null) == $co->id)>
                                                {{ $co->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-12">
                                    <label for="letter" class="form-label">Starting letter</label>
                                    <input id="letter"
                                           type="text"
                                           name="letter"
                                           maxlength="3"
                                           value="{{ $letter }}"
                                           placeholder="e.g. A"
                                           class="form-control">
                                    <div class="form-text">
                                        Filters by city name prefix (case‑insensitive per DB collation).
                                    </div>
                                </div>

                                <div class="col-12 d-flex gap-2">
                                    <button type="submit" class="btn btn-primary">Apply</button>
                                    <a href="{{ route('cities.index') }}" class="btn btn-light border">Reset</a>
                                </div>
                            </form>
                        </div>
                    </div>

                    {{-- Export --}}
                    <div class="card shadow-sm mt-3">
                        <div class="card-header"><strong>Export</strong></div>
                        <div class="card-body">
                            <div class="d-flex flex-wrap gap-2">
                                <a href="{{ route('cities.export', ['county_id' => $countyId, 'letter' => $letter, 'format' => 'csv']) }}"
                                   class="btn btn-outline-secondary">
                                    Export CSV
                                </a>
                                <a href="{{ route('cities.export', ['county_id' => $countyId, 'letter' => $letter, 'format' => 'pdf']) }}"
                                   class="btn btn-outline-secondary">
                                    Export PDF
                                </a>
                            </div>
                        </div>
                    </div>

                    {{-- Email --}}
                    <div class="card shadow-sm mt-3">
                        <div class="card-header"><strong>Email</strong></div>
                        <div class="card-body">
                            <form method="POST" action="{{ route('cities.email') }}" class="row gy-3">
                                @csrf
                                <input type="hidden" name="county_id" value="{{ $countyId }}">
                                <input type="hidden" name="letter"    value="{{ $letter }}">

                                <div class="col-12">
                                    <label for="email" class="form-label">Recipient email</label>
                                    <input id="email"
                                           name="email"
                                           type="email"
                                           required
                                           placeholder="you@example.com"
                                           class="form-control">
                                </div>

                                <div class="col-12">
                                    <button type="submit" class="btn btn-success w-100">
                                        Send PDF
                                    </button>
                                </div>
                            </form>

                            @if(session('status'))
                                <div class="alert alert-success mt-3 mb-0">
                                    {{ session('status') }}
                                </div>
                            @endif

                            @if($errors->any())
                                <div class="alert alert-danger mt-3 mb-0">
                                    {{ $errors->first() }}
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                {{-- RIGHT: Results --}}
                <div class="col-12 col-lg-8">
                    <div class="card shadow-sm">
                        <div class="card-header d-flex align-items-center justify-content-between">
                            <strong>Results</strong>
                            <span class="text-muted small">
                                Page {{ $cities->currentPage() }} of {{ $cities->lastPage() }}
                            </span>
                        </div>

                        <div class="table-responsive">
                            <table class="table table-striped align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th style="width: 140px;">Postal code</th>
                                        <th>City</th>
                                        <th>County</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($cities as $city)
                                        <tr>
                                            <td>{{ $city->postal_code }}</td>
                                            <td>{{ $city->name }}</td>
                                            <td>{{ $city->county->name ?? '' }}</td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="3" class="text-center text-muted py-4">No results.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        @if($cities->hasPages())
                            <div class="card-footer bg-white">
                                {{-- Bootstrap pagination view --}}
                                {{ $cities->withQueryString()->links('pagination::bootstrap-5') }}
                            </div>
                        @endif
                    </div>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>