{{-- resources/views/admin/freelancer/show_bootstrap.blade.php --}}
@extends('admin.layouts.app')

@section('title')
    {{ $obj->first_name }} {{ $obj->last_name }}
@endsection

@section('content')
    @include('admin.app.nav')

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <div class="container-fluid bg-light py-4">
        <div class="container">
            {{-- Header card --}}
            <div class="card mb-4 shadow-sm">
                <div class="card-body d-flex align-items-center gap-3">
                    {{-- Avatar --}}
                    <div>
                        @if($obj->avatar)
                            <a href="{{ asset('storage/' . $obj->avatar) }}" data-fancybox="gallery" data-caption="{{ $obj->first_name }} #1">
                                <img src="{{ asset('storage/' . $obj->avatar) }}" alt="Avatar" class="rounded-circle" style="width:96px;height:96px;object-fit:cover;">
                            </a>
                        @else
                            <div class="rounded-circle bg-secondary d-flex justify-content-center align-items-center" style="width:96px;height:96px;">
                                <i class="bi-person-fill text-white" style="font-size:2.25rem;"></i>
                            </div>
                        @endif
                    </div>

                    {{-- Name + meta --}}
                    <div class="flex-grow-1">
                        <h2 class="mb-1">{{ $obj->first_name }} {{ $obj->last_name }}</h2>
                        <div class="text-muted">
                            <i class="bi-geo-alt-fill"></i> {{ $obj->location->name ?? '—' }} &nbsp; / &nbsp;
                            <i class="bi-person-fill"></i> {{ $obj->username ?? '—' }}
                        </div>
                    </div>

                    {{-- Action --}}
                    <div class="text-end">
                        <a href="{{ route('auth.profiles.create', $obj->id) }}" class="btn btn-primary">New Profile</a>
                    </div>
                </div>
            </div>

            <div class="row g-4">
                {{-- Left panel --}}
                <div class="col-lg-4">
                    <div class="card shadow-sm mb-4">
                        <div class="card-body text-center">
                            {{-- Earnings / jobs / rating --}}
                            <div class="d-flex justify-content-between">
                                <div>
                                    <div class="fw-bold">
                                        @if($obj->total_earnings >= 1000 && $obj->total_earnings < 1000000)
                                            ${{ round($obj->total_earnings / 1000) }}K+
                                        @elseif($obj->total_earnings >= 1000000)
                                            ${{ round($obj->total_earnings / 1000000) }}M+
                                        @else
                                            ${{ $obj->total_earnings }}
                                        @endif
                                    </div>
                                    <div class="text-muted small">Total earnings</div>
                                </div>

                                <div>
                                    <div class="fw-bold"><i class="bi-collection-fill"></i> {{ $obj->total_jobs }}</div>
                                    <div class="text-muted small">Total jobs</div>
                                </div>

                                <div>
                                    <div class="fw-bold"><i class="bi-star-fill text-warning"></i> {{ $obj->rating }}</div>
                                    <div class="text-muted small">Rating</div>
                                </div>
                            </div>
                        </div>

                        <div class="card-body border-top">
                            <h5 class="fw-bold">Verifications</h5>
                            <div class="mb-3">
                                Verified:
                                @if($obj->verified)
                                    <i class="bi-check-circle-fill text-success"></i>
                                @else
                                    <i class="bi-x-circle-fill text-danger"></i>
                                @endif
                            </div>

                            <div class="mb-2">
                                <div class="fw-semibold">Created at</div>
                                <div class="text-muted small">{{ $obj->created_at->format('d.m.Y H:i') }}</div>
                            </div>

                            <div>
                                <div class="fw-semibold">Updated at</div>
                                <div class="text-muted small">{{ $obj->updated_at->format('d.m.Y H:i') }}</div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Right panel --}}
                <div class="col-lg-8">
                    <div class="card shadow-sm mb-4">
                        <div class="card-body">
                            {{-- Skills --}}
                            <h5 class="fw-bold">Skills</h5>
                            <div class="mb-3">
                                @if($obj->freelancerSkills && $obj->freelancerSkills->count())
                                    @foreach($obj->freelancerSkills as $skill)
                                        <span class="badge bg-secondary me-1 mb-1">{{ $skill->name }}</span>
                                    @endforeach
                                @else
                                    <div class="text-muted small">No skills</div>
                                @endif
                            </div>

                            {{-- More / Tabs area (simple buttons) --}}
                            <h5 class="fw-bold mt-4">More</h5>
                            <div class="mb-3 d-flex flex-wrap gap-2">
                                <button id="tabWorks" class="btn btn-outline-primary">Works ({{ $obj->works_count ?? 0 }})</button>
                                <button id="tabProfiles" class="btn btn-outline-secondary">Profiles ({{ $obj->profiles_count ?? 0 }})</button>

                                <div class="dropdown">
                                    <button class="btn btn-outline-dark dropdown-toggle" type="button" id="proposalsMenu" data-bs-toggle="dropdown" aria-expanded="false">
                                        Proposals
                                    </button>
                                    <ul class="dropdown-menu" aria-labelledby="proposalsMenu">
                                        <li class="dropdown-item" id="tabProposalsAll">All Proposals ({{ $obj->proposals_count ?? 0 }})</li>
                                        @foreach($obj->profiles as $profile)
                                            <li class="dropdown-item" id="tabProposalsProfile{{ $profile->id }}">
                                                Profile {{ $profile->id }} ({{ $profile->proposals_count }})
                                            </li>
                                        @endforeach
                                    </ul>
                                </div>

                                <div class="dropdown">
                                    <button class="btn btn-outline-dark dropdown-toggle" type="button" id="reviewsMenu" data-bs-toggle="dropdown" aria-expanded="false">
                                        Reviews
                                    </button>
                                    <ul class="dropdown-menu" aria-labelledby="reviewsMenu">
                                        <li class="dropdown-item" id="tabMyReviews">My Reviews ({{ $obj->my_reviews_count ?? 0 }})</li>
                                        <li class="dropdown-item" id="tabClientReviews">Client Reviews ({{ $obj->client_reviews_count ?? 0 }})</li>
                                    </ul>
                                </div>
                            </div>

                            {{-- Includes (these partials уже есть у тебя) --}}
                            <div id="contentArea" class="mt-3">
                                @include('admin.freelancer.show.works')
                                @include('admin.freelancer.show.profiles')
                                @include('admin.freelancer.show.proposals')
                                @include('admin.freelancer.show.reviews')
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <!-- Bootstrap JS + icons -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
@endsection



