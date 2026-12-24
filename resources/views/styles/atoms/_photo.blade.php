{{-- Le cadre fixe la taille, l'image le remplit en étant recadrée : jamais déformée. --}}
<div class="staff-photo">
    @if($photo = $staff->photoUrl())
        <img src="{{ $photo }}" alt="{{ $staff->name }}" loading="lazy">
    @else
        <i class="bi bi-person-fill" aria-hidden="true"></i>
    @endif
</div>
