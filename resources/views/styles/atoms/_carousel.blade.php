<div class="staff-carousel">
    <div class="glide__track" data-glide-el="track">
        <ul class="glide__slides">
            @foreach($members as $staff)
                <li class="glide__slide">
                    @include('staff::styles.atoms._list')
                </li>
            @endforeach
        </ul>
    </div>

    {{-- Hors de la piste : enfants directs de la racine Glide --}}
    <div class="staff-carousel-dots" data-glide-el="controls[nav]">
        @foreach($members as $staff)
            <button type="button" class="staff-carousel-dot" data-glide-dir="={{ $loop->index }}" aria-label="{{ $staff->name }}"></button>
        @endforeach
    </div>
    <div class="staff-carousel-arrows" data-glide-el="controls">
        <button type="button" data-glide-dir="&lt;" aria-label="{{ trans('staff::messages.previous') }}"><i class="bi bi-chevron-left"></i></button>
        <button type="button" data-glide-dir="&gt;" aria-label="{{ trans('staff::messages.next') }}"><i class="bi bi-chevron-right"></i></button>
    </div>
</div>
