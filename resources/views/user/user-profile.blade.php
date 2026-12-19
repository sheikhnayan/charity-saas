@extends('user.main')

@section('content')
<style>
  .rb-profile-hero {
    background: var(--rb-surface);
    border: 1px solid var(--rb-border);
    border-radius: var(--rb-radius-lg, 14px);
    padding: 24px;
    margin-bottom: 20px;
    box-shadow: var(--rb-shadow-xs);
  }
  .rb-profile-avatar {
    width: 84px;
    height: 84px;
    border-radius: 16px;
    object-fit: cover;
    border: 1px solid var(--rb-border);
    background: var(--rb-primary-soft);
    color: var(--rb-primary);
    display: flex;
    align-items: center;
    justify-content: center;
    font-family: var(--rb-font-display);
    font-size: 1.75rem;
    font-weight: 800;
    flex-shrink: 0;
  }
  .rb-profile-meta {
    display: flex;
    flex-wrap: wrap;
    gap: 14px;
    color: var(--rb-text-muted);
    font-size: 0.85rem;
    margin-top: 6px;
  }
  .rb-profile-meta span {
    display: inline-flex;
    align-items: center;
    gap: 6px;
  }
  .rb-detail-card {
    background: var(--rb-surface);
    border: 1px solid var(--rb-border);
    border-radius: var(--rb-radius-lg, 14px);
    box-shadow: var(--rb-shadow-xs);
    overflow: hidden;
    height: 100%;
  }
  .rb-detail-card-header {
    padding: 14px 20px;
    border-bottom: 1px solid var(--rb-border);
    display: flex;
    align-items: center;
    gap: 8px;
    font-family: var(--rb-font-display);
    font-size: 0.92rem;
    font-weight: 700;
    color: var(--rb-text);
  }
  .rb-detail-card-header i {
    color: var(--rb-primary);
  }
  .rb-detail-list {
    margin: 0;
    padding: 0;
    list-style: none;
  }
  .rb-detail-row {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 16px;
    padding: 13px 20px;
    border-bottom: 1px solid var(--rb-border-subtle);
  }
  .rb-detail-row:last-child {
    border-bottom: none;
  }
  .rb-detail-key {
    font-size: 0.8rem;
    font-weight: 600;
    color: var(--rb-text-muted);
    display: inline-flex;
    align-items: center;
    gap: 8px;
    flex-shrink: 0;
  }
  .rb-detail-val {
    font-size: 0.875rem;
    font-weight: 500;
    color: var(--rb-text);
    text-align: right;
    word-break: break-word;
  }
</style>

<div class="content-wrapper">
  <div class="container-xxl flex-grow-1 container-p-y">
    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb" class="mb-3">
      <ol class="breadcrumb">
        <li class="breadcrumb-item">
          <a href="/users"><i class="fas fa-home me-1"></i>Home</a>
          <i class="fas fa-chevron-right ms-1"></i>
        </li>
        <li class="breadcrumb-item">
          <a href="/users/student">My Participants</a>
          <i class="fas fa-chevron-right ms-1"></i>
        </li>
        <li class="breadcrumb-item active" aria-current="page">Participant Profile</li>
      </ol>
    </nav>

    <!-- Profile Summary Header -->
    <div class="rb-profile-hero">
      <div class="d-flex flex-wrap align-items-center justify-content-between gap-4">
        <div class="d-flex align-items-center gap-3 flex-wrap">
          @if($user->photo)
            <img src="{{ asset($user->photo) }}" alt="{{ $user->name }}" class="rb-profile-avatar">
          @else
            <div class="rb-profile-avatar">
              {{ strtoupper(substr($user->name ?? 'U', 0, 1)) }}{{ strtoupper(substr($user->last_name ?? '', 0, 1)) }}
            </div>
          @endif

          <div>
            <div class="d-flex flex-wrap align-items-center gap-2">
              <h4 class="mb-0 fw-bold">{{ $user->name }} {{ $user->last_name }}</h4>
              @if($user->status == 1)
                <span class="badge bg-label-success"><i class="fas fa-check-circle me-1"></i>Approved</span>
              @else
                <span class="badge bg-label-warning"><i class="fas fa-clock me-1"></i>Pending Approval</span>
              @endif
              <span class="badge bg-label-primary">{{ ucfirst($user->role) }}</span>
            </div>
            <div class="rb-profile-meta">
              <span><i class="fas fa-envelope"></i> {{ $user->email }}</span>
              <span><i class="fas fa-globe"></i> {{ $user->website?->name ?? 'N/A' }}</span>
              <span><i class="fas fa-hashtag"></i> ID {{ $user->id }}</span>
            </div>
          </div>
        </div>

        <div>
          <a href="/users/student" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-1"></i> Back to Participants
          </a>
        </div>
      </div>
    </div>

    <!-- Structured Information Grid -->
    <div class="row g-4">
      <div class="col-lg-6">
        <div class="rb-detail-card">
          <div class="rb-detail-card-header">
            <i class="fas fa-user-circle"></i> Personal Information
          </div>
          <ul class="rb-detail-list">
            <li class="rb-detail-row">
              <span class="rb-detail-key"><i class="fas fa-id-badge"></i> User ID</span>
              <span class="rb-detail-val font-monospace">#{{ $user->id }}</span>
            </li>
            <li class="rb-detail-row">
              <span class="rb-detail-key"><i class="fas fa-user"></i> Full Name</span>
              <span class="rb-detail-val">{{ $user->name }} {{ $user->last_name }}</span>
            </li>
            <li class="rb-detail-row">
              <span class="rb-detail-key"><i class="fas fa-envelope"></i> Email Address</span>
              <span class="rb-detail-val">{{ $user->email }}</span>
            </li>
            @if($user->teacher)
            <li class="rb-detail-row">
              <span class="rb-detail-key"><i class="fas fa-users"></i> Team / Teacher</span>
              <span class="rb-detail-val">{{ $user->teacher->name }}</span>
            </li>
            @endif
            @if($user->parent)
            <li class="rb-detail-row">
              <span class="rb-detail-key"><i class="fas fa-user-friends"></i> Parent</span>
              <span class="rb-detail-val">
                <a href="{{ route('admin.user.profile', $user->parent->id) }}">{{ $user->parent->name }} {{ $user->parent->last_name }}</a>
              </span>
            </li>
            @endif
            @if(($user->role === 'student' || $user->role === 'parents') && $user->donations->count() > 0)
            <li class="rb-detail-row">
              <span class="rb-detail-key"><i class="fas fa-hand-holding-heart"></i> Amount Raised</span>
              <span class="rb-detail-val">
                <strong>${{ number_format($user->donations->sum('amount') + $user->donations->sum('tip_amount'), 2) }}</strong>
                <div class="small text-muted">{{ $user->donations->count() }} donation(s)</div>
              </span>
            </li>
            @endif
            @if($user->role === 'parents' && $user->children->count() > 0)
            <li class="rb-detail-row">
              <span class="rb-detail-key"><i class="fas fa-users"></i> Children</span>
              <span class="rb-detail-val">
                @foreach($user->children as $child)
                  <div><a href="{{ route('admin.user.profile', $child->id) }}">{{ $child->name }} {{ $child->last_name }}</a></div>
                @endforeach
              </span>
            </li>
            @endif
          </ul>
        </div>
      </div>

      <div class="col-lg-6">
        <div class="rb-detail-card">
          <div class="rb-detail-card-header">
            <i class="fas fa-sliders-h"></i> Account &amp; Website Details
          </div>
          <ul class="rb-detail-list">
            <li class="rb-detail-row">
              <span class="rb-detail-key"><i class="fas fa-globe"></i> Website</span>
              <span class="rb-detail-val">
                <div>{{ $user->website?->name ?? 'N/A' }}</div>
                @if($user->website)
                  <small class="text-muted">{{ $user->website->domain }}</small>
                @endif
              </span>
            </li>
            @if($user->goal)
            <li class="rb-detail-row">
              <span class="rb-detail-key"><i class="fas fa-bullseye"></i> Goal</span>
              <span class="rb-detail-val font-monospace">${{ number_format($user->goal, 2) }}</span>
            </li>
            @endif
            @if($user->size)
            <li class="rb-detail-row">
              <span class="rb-detail-key"><i class="fas fa-ruler"></i> Size</span>
              <span class="rb-detail-val">{{ $user->size }}</span>
            </li>
            @endif
            @if($user->grade)
            <li class="rb-detail-row">
              <span class="rb-detail-key"><i class="fas fa-graduation-cap"></i> Grade</span>
              <span class="rb-detail-val">{{ $user->grade }}</span>
            </li>
            @endif
            <li class="rb-detail-row">
              <span class="rb-detail-key"><i class="fas fa-calendar-plus"></i> Registered On</span>
              <span class="rb-detail-val">{{ $user->created_at?->format('F d, Y h:i A') ?? 'N/A' }}</span>
            </li>
            <li class="rb-detail-row">
              <span class="rb-detail-key"><i class="fas fa-clock"></i> Last Updated</span>
              <span class="rb-detail-val">{{ $user->updated_at?->format('F d, Y h:i A') ?? 'N/A' }}</span>
            </li>
          </ul>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection
