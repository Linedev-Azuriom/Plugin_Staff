@include('staff::styles._assets')
<div class="staff-view {{ $staffClasses }}" style="{{ $staffVars }}">
    <div class="staff-cards">
        @foreach($staffs as $staff)
            @include('staff::styles.atoms._rounded')
        @endforeach
    </div>
</div>
