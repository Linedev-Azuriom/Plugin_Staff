@extends('admin.layouts.admin')

@section('title', trans('staff::admin.title'))

@php
    $assetVersion = plugins()->findDescription('staff')?->version;
    $minecraft = game()->name() === 'Minecraft';

    // Lu par assets/js/admin.js
    $payload = [
        'members' => $staffs->map(fn ($staff) => [
            'id' => $staff->id,
            'name' => $staff->name,
            'description' => $staff->description,
            'image' => $staff->imageUrl(),
            'tags' => $staff->tags->pluck('id'),
            'links' => $staff->links->map->only('id', 'name', 'url', 'icon'),
        ]),
        'tags' => $tags->map->only('id', 'name', 'color'),
        'minecraft' => $minecraft,
        'pendingId' => $pendingId,
        'dark' => dark_theme(),
        'iconsCss' => asset('vendor/bootstrap-icons/bootstrap-icons.css'),
        'groupedStyles' => \Azuriom\Plugin\Staff\Support\StaffSettings::GROUPED_STYLES,
        // Les routes portent l'id 0, remplacé côté JS.
        'routes' => [
            'staffStore' => route('staff.admin.staff.store'),
            'staffUpdate' => route('staff.admin.staff.update', 0),
            'staffOrder' => route('staff.admin.staff.update-order'),
            'attachment' => route('staff.admin.staff.attachments.store', 0),
            'attachmentPending' => route('staff.admin.attachments.pending', $pendingId),
            'tagStore' => route('staff.admin.tags.store'),
            'tagUpdate' => route('staff.admin.tags.update', 0),
            'tagOrder' => route('staff.admin.tags.update-order'),
            'preview' => route('staff.index'),
        ],
        'trans' => trans('staff::admin.js'),
    ];
@endphp

@push('styles')
    <link href="{{ plugin_asset('staff', 'css/admin-style.css') }}?v={{ $assetVersion }}" rel="stylesheet">
@endpush

@push('footer-scripts')
    <script src="{{ asset('vendor/sortablejs/Sortable.min.js') }}"></script>
    <script src="{{ asset('vendor/tinymce/tinymce.min.js') }}"></script>
    <script type="application/json" id="staffData">{!! json_encode($payload, JSON_HEX_TAG | JSON_HEX_AMP | JSON_THROW_ON_ERROR) !!}</script>
    <script src="{{ plugin_asset('staff', 'js/admin.js') }}?v={{ $assetVersion }}" defer></script>
@endpush

@section('content')
    <div class="staff-admin" id="staffAdmin">
        @include('staff::admin._promo')

        <div class="d-flex flex-wrap align-items-center gap-2 mb-3">
            <ul class="nav nav-pills staff-tabs me-auto" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="teamTab" data-bs-toggle="tab" data-bs-target="#teamPane"
                            type="button" role="tab" aria-controls="teamPane" aria-selected="true">
                        <i class="bi bi-people"></i> {{ trans('staff::admin.tabs.team') }}
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="displayTab" data-bs-toggle="tab" data-bs-target="#displayPane"
                            type="button" role="tab" aria-controls="displayPane" aria-selected="false">
                        <i class="bi bi-palette"></i> {{ trans('staff::admin.tabs.display') }}
                    </button>
                </li>
            </ul>
            <a href="{{ route('staff.index') }}" target="_blank" rel="noopener" class="btn btn-outline-secondary">
                <i class="bi bi-box-arrow-up-right"></i> {{ trans('staff::admin.view-page') }}
            </a>
            <button type="button" class="btn btn-primary" data-member-new>
                <i class="bi bi-person-plus"></i> {{ trans('staff::admin.staff.add') }}
            </button>
        </div>

        <div class="tab-content">
            <div class="tab-pane fade show active" id="teamPane" role="tabpanel" aria-labelledby="teamTab" tabindex="0">
                @include('staff::admin._team')
            </div>
            <div class="tab-pane fade" id="displayPane" role="tabpanel" aria-labelledby="displayTab" tabindex="0">
                @include('staff::admin._display')
            </div>
        </div>
    </div>

    @include('staff::admin._member-panel')
    @include('staff::admin._role-dialog')

    <div class="toast-container position-fixed bottom-0 end-0 p-3">
        <div class="toast border-0" id="staffToast" role="status" aria-live="polite" aria-atomic="true">
            <div class="toast-body fw-semibold"></div>
        </div>
    </div>
@endsection
