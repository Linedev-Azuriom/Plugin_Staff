@include('staff::styles._assets')
<div class="staff-view {{ $staffClasses }}" style="{{ $staffVars }}">
    @foreach($tags as $tag)
        @php $members = $staffs->filter(fn ($member) => $member->tags->contains('id', $tag->id)); @endphp
        @if($members->isNotEmpty())
            <div class="staff-role-heading">
                <span class="staff-role-name" style="background-color:{{ $tag->color }}">{{ $tag->name }}</span>
            </div>
            <div class="staff-cards">
                @foreach($members as $staff)
                    @include('staff::styles.atoms._rounded')
                @endforeach
            </div>
        @endif
    @endforeach
</div>
