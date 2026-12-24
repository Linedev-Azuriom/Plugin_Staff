<div class="card">
    @if($staffs->isEmpty() && $tags->isEmpty())
        <div class="card-body staff-empty">
            <i class="bi bi-people"></i>
            <h2 class="h4">{{ trans('staff::admin.staff.no-member') }}</h2>
            <p class="text-body-secondary">{{ trans('staff::admin.staff.no-member-help') }}</p>
            <button type="button" class="btn btn-primary" data-member-new>
                <i class="bi bi-person-plus"></i> {{ trans('staff::admin.staff.add') }}
            </button>
        </div>
    @endif

    <div class="card-body" @if($staffs->isEmpty() && $tags->isEmpty()) hidden @endif>
        {{-- Rôles : une seule barre pour filtrer, ordonner et modifier --}}
        <div class="staff-roles">
            <button type="button" class="staff-role is-active" data-role-filter="all" aria-pressed="true">
                {{ trans('staff::admin.staff.all-tags') }} <span class="staff-count">{{ $staffs->count() }}</span>
            </button>
            <div class="staff-role-list" id="roleList">
                @foreach($tags as $tag)
                    <div class="staff-role-item" data-role-id="{{ $tag->id }}" style="--role:{{ $tag->color }}">
                        <button type="button" class="staff-role" data-role-filter="{{ $tag->id }}" aria-pressed="false">
                            <span class="staff-dot"></span>{{ $tag->name }} <span class="staff-count">{{ $tag->staffs_count }}</span>
                        </button>
                        <button type="button" class="staff-role-edit" data-role-edit="{{ $tag->id }}"
                                title="{{ trans('staff::admin.tag.edit') }}" aria-label="{{ trans('staff::admin.tag.edit') }} {{ $tag->name }}">
                            <i class="bi bi-pencil"></i>
                        </button>
                    </div>
                @endforeach
            </div>
            <button type="button" class="staff-role staff-role-new" data-role-new>
                <i class="bi bi-plus-lg"></i> {{ trans('staff::admin.tag.title') }}
            </button>
        </div>

        <div class="staff-toolbar">
            <div class="staff-search">
                <i class="bi bi-search" aria-hidden="true"></i>
                <input type="search" class="form-control" id="staffSearch"
                       placeholder="{{ trans('staff::admin.staff.search-placeholder') }}"
                       aria-label="{{ trans('staff::admin.staff.search-placeholder') }}">
            </div>
            <span class="text-body-secondary small me-auto" id="teamHint">{{ trans('staff::admin.staff.order-help') }}</span>
            <div class="btn-group" role="group" aria-label="{{ trans('staff::admin.staff.view') }}">
                <input type="radio" class="btn-check" name="staffView" id="viewFree" value="free" checked>
                <label class="btn btn-outline-secondary" for="viewFree"><i class="bi bi-grid"></i> {{ trans('staff::admin.staff.free-order') }}</label>
                <input type="radio" class="btn-check" name="staffView" id="viewRole" value="role">
                <label class="btn btn-outline-secondary" for="viewRole"><i class="bi bi-collection"></i> {{ trans('staff::admin.staff.by-role') }}</label>
            </div>
        </div>

        <div class="staff-grid" id="memberGrid">
            @foreach($staffs as $staff)
                <article class="staff-member" data-member-id="{{ $staff->id }}" data-name="{{ Str::lower($staff->name) }}"
                         data-tags="{{ $staff->tags->pluck('id')->join(',') }}" style="--role:{{ $staff->tags->first()?->color ?? '#687076' }}">
                    <div class="staff-member-cover">
                        <i class="bi bi-grip-vertical staff-handle" title="{{ trans('staff::admin.reorder') }}"></i>
                        <a href="{{ route('staff.admin.staff.destroy', $staff) }}" class="staff-member-delete" data-staff-delete
                           title="{{ trans('messages.actions.delete') }}" aria-label="{{ trans('messages.actions.delete') }} {{ $staff->name }}">
                            <i class="bi bi-trash"></i>
                        </a>
                    </div>
                    @if($photo = $staff->photoUrl(100))
                        <img src="{{ $photo }}"
                             class="staff-avatar" alt="" loading="lazy">
                    @else
                        <span class="staff-avatar">{{ Str::upper(Str::substr($staff->name, 0, 1)) }}</span>
                    @endif
                    <button type="button" class="staff-member-name" data-member-edit="{{ $staff->id }}">{{ $staff->name }}</button>
                    <div class="staff-badges">
                        @forelse($staff->tags as $tag)
                            <span class="staff-badge" style="--role:{{ $tag->color }}">{{ $tag->name }}</span>
                        @empty
                            <span class="text-body-secondary small">{{ trans('staff::admin.staff.no-role') }}</span>
                        @endforelse
                    </div>
                    <div class="staff-member-links">
                        @foreach($staff->links as $link)
                            {{-- Anciennes fiches : l'icône peut être un <i class="…"> complet --}}
                            <i class="{{ Str::match('/class=["\']([^"\']+)/', $link->icon) ?: $link->icon }}" title="{{ $link->name }}"></i>
                        @endforeach
                    </div>
                </article>
            @endforeach

            <button type="button" class="staff-add" data-member-new>
                <i class="bi bi-plus-lg"></i> {{ trans('staff::admin.staff.add') }}
            </button>
        </div>

        <div id="memberGroups" hidden></div>
        <p class="text-body-secondary text-center py-4 mb-0" id="noMatch" hidden>{{ trans('staff::admin.staff.no-filter-match') }}</p>
    </div>
</div>
