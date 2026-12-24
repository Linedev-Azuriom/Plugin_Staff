<div class="card-body staff-details">
    <{{ $title ?? 'h3' }} class="card-title staff-name">{{ $staff->name }}</{{ $title ?? 'h3' }}>
    @if($settings['description'] && filled($staff->description))
        <div class="staff-description">{!! $staff->description !!}</div>
    @endif
    @if($staff->tags->isNotEmpty())
        <div class="staff-badges">
            @foreach($staff->tags as $badge)
                <span class="staff-badge" style="background-color:{{ $badge->color }}">{{ $badge->name }}</span>
            @endforeach
        </div>
    @endif
    @if($staff->links->isNotEmpty())
        <div class="staff-links">
            @foreach($staff->links as $link)
                <a href="{{ $link->url }}" title="{{ $link->name }}" aria-label="{{ $link->name }}" target="_blank" rel="noopener">
                    @if(Str::contains($link->icon, '<i'))
                        {!! $link->icon !!}
                    @else
                        <i class="{{ $link->icon }}"></i>
                    @endif
                </a>
            @endforeach
        </div>
    @endif
</div>
