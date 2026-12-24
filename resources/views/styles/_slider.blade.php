@include('staff::styles._assets')
<div class="staff-view {{ $staffClasses }}" style="{{ $staffVars }}">
    @include('staff::styles.atoms._carousel', ['members' => $staffs])
</div>
