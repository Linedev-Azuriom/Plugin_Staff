{{-- Carte de visite Linedev : créateur, sites, ressources Azuriom --}}
<div class="card staff-promo mb-4">
    <div class="row g-0">
        <div class="col-xl-4 staff-promo-id">
            <div class="d-flex align-items-center gap-3">
                <img class="staff-promo-logo" src="{{ plugin_asset('staff', 'image/promo/linedev.webp') }}" alt="" width="48" height="48">
                <div>
                    <div class="staff-promo-name">Yoan Latchere — Latshow</div>
                    <div class="staff-promo-job">{{ trans('staff::admin.promo.job') }}</div>
                </div>
            </div>
            <p class="staff-promo-bio">{{ trans('staff::admin.promo.bio') }}</p>
            <div class="d-flex flex-wrap gap-2">
                <a href="https://lank.li/discord-linedev" target="_blank" rel="noopener" class="btn btn-sm btn-light">
                    <i class="bi bi-discord"></i> {{ trans('staff::admin.promo.support') }}
                </a>
                <a href="https://www.tiktok.com/@linedev_" target="_blank" rel="noopener" class="btn btn-sm btn-outline-light">
                    <i class="bi bi-tiktok"></i> @linedev_
                </a>
                <a href="https://www.youtube.com/@linedevfr" target="_blank" rel="noopener" class="btn btn-sm btn-outline-light">
                    <i class="bi bi-youtube"></i> @linedevfr
                </a>
            </div>
        </div>

        <div class="col-md-5 col-xl-3 staff-promo-col">
            <h2 class="staff-promo-title">{{ trans('staff::admin.promo.my-sites') }}</h2>
            @foreach($promoSites as $site)
                <a href="{{ $site['url'] }}" target="_blank" rel="noopener" class="staff-promo-link">
                    <img class="staff-promo-icon" src="{{ plugin_asset('staff', 'image/promo/'.$site['logo']) }}" alt="" width="34" height="34">
                    <span class="staff-promo-text">
                        <strong>{{ $site['name'] }}</strong>
                        <small>{{ trans('staff::admin.promo.descriptions.'.$site['key']) }}</small>
                    </span>
                    <i class="bi bi-arrow-up-right" aria-hidden="true"></i>
                    <span class="visually-hidden">{{ trans('staff::admin.promo.visit') }}</span>
                </a>
            @endforeach
        </div>

        <div class="col-md-7 col-xl-5 staff-promo-col">
            <h2 class="staff-promo-title">{{ trans('staff::admin.promo.my-resources') }}</h2>
            <div class="staff-promo-grid">
                @foreach($promoResources as $resource)
                    <a href="{{ $resource['url'] }}" target="_blank" rel="noopener" class="staff-promo-link">
                        @isset($resource['logo'])
                            <img class="staff-promo-icon" src="{{ plugin_asset('staff', 'image/promo/'.$resource['logo']) }}" alt="" width="34" height="34">
                        @else
                            <span class="staff-promo-icon staff-promo-icon-{{ $resource['key'] }}"><i class="bi {{ $resource['icon'] }}" aria-hidden="true"></i></span>
                        @endisset
                        <span class="staff-promo-text">
                            <strong>{{ $resource['name'] }}</strong>
                            <small>{{ trans('staff::admin.promo.descriptions.'.$resource['key']) }}</small>
                        </span>
                        <span class="staff-promo-like" title="{{ trans('staff::admin.promo.like') }}">
                            <i class="bi bi-heart-fill"></i> {{ $resource['likes'] ?? trans('staff::admin.promo.like') }}
                        </span>
                    </a>
                @endforeach
            </div>
        </div>
    </div>
</div>

@unless($onServeurliste)
    @include('staff::admin._serveurliste')
@endunless
