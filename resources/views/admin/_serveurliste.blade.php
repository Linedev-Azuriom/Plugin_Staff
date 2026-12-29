{{--
    Petit encart « Votre serveur est sur ServeurListe ? » : bas à droite dès 1200 px, dans la page en dessous.
    Commun aux extensions Linedev : la mémoire (localStorage `linedev:serveurliste`) est partagée,
    une réponse donnée dans l'une vaut pour toutes. Rien n'est envoyé à l'extérieur.
    - « C'est déjà fait » / « Ne plus afficher » : plus jamais. « Plus tard » / fermer / « Ajouter » : 30 jours.
    - Sans réponse : une fois par jour au plus, puis 30 jours de pause après 3 affichages.
--}}
@php
    $ldText = trans('staff::admin.promo.notice');
    $ldUrl = 'https://www.serveurliste.com/'.(app()->getLocale() === 'fr' ? 'fr' : 'en').'/user/server';
@endphp
<aside class="ld-notice" id="ldNotice" aria-labelledby="ldNoticeTitle" data-avoid=".staff-display-footer" hidden>
    <button type="button" class="ld-notice__close" data-ld="later" aria-label="{{ $ldText['close'] }}"><i class="bi bi-x-lg" aria-hidden="true"></i></button>
    <div class="ld-notice__head">
        <img src="{{ plugin_asset('staff', 'image/promo/serveurliste.webp') }}" alt="" width="36" height="36">
        <p class="ld-notice__title" id="ldNoticeTitle">{{ $ldText['title'] }}</p>
    </div>
    <p class="ld-notice__text">{{ $ldText['text'] }}</p>
    <p class="ld-notice__sign">{{ $ldText['sign'] }}</p>
    <div class="ld-notice__actions">
        <a href="{{ $ldUrl }}" target="_blank" rel="noopener" class="ld-notice__btn ld-notice__btn--main" data-ld="later">{{ $ldText['add'] }}</a>
        <button type="button" class="ld-notice__btn" data-ld="later">{{ $ldText['later'] }}</button>
    </div>
    <div class="ld-notice__links">
        <button type="button" data-ld="never">{{ $ldText['done'] }}</button>
        <button type="button" data-ld="never">{{ $ldText['never'] }}</button>
    </div>
</aside>
<style>
    .ld-notice { --ld-bg: var(--bs-body-bg); --ld-text: var(--bs-body-color); --ld-muted: var(--bs-secondary-color); --ld-border: var(--bs-border-color); --ld-main: var(--bs-primary); position: relative; margin: 0 0 1.5rem; padding: 16px; border: 1px solid var(--ld-border); border-radius: 12px; font-size: 14px; line-height: 1.5; text-align: left; color: var(--ld-text); background: var(--ld-bg); }
    .ld-notice[hidden] { display: none; }
    .ld-notice p { margin: 0; padding: 0; color: inherit; }
    .ld-notice button, .ld-notice a { margin: 0; font: inherit; text-transform: none; letter-spacing: normal; cursor: pointer; }
    .ld-notice :focus-visible { outline: 2px solid var(--ld-main); outline-offset: 2px; }
    .ld-notice__head { display: flex; align-items: center; gap: 10px; padding-right: 24px; }
    .ld-notice__head img { flex: none; width: 36px; height: 36px; border-radius: 8px; box-shadow: 0 0 0 1px var(--ld-border); }
    .ld-notice p.ld-notice__title { font-size: 14.5px; font-weight: 600; line-height: 1.3; text-wrap: balance; }
    .ld-notice .ld-notice__close { position: absolute; top: 10px; right: 10px; display: grid; place-items: center; width: 28px; height: 28px; padding: 0; border: 0; border-radius: 6px; font-size: 13px; color: var(--ld-muted); background: none; }
    .ld-notice .ld-notice__close:hover { color: var(--ld-text); }
    .ld-notice p.ld-notice__text { margin: 10px 0 6px; }
    .ld-notice p.ld-notice__sign { margin-bottom: 12px; font-size: 13px; color: var(--ld-muted); }
    .ld-notice__actions { display: flex; flex-wrap: wrap; gap: 8px; }
    .ld-notice .ld-notice__btn { padding: 5px 11px; border: 1px solid var(--ld-border); border-radius: 6px; line-height: 1.5; text-decoration: none; color: var(--ld-text); background: none; }
    .ld-notice .ld-notice__btn:hover { border-color: var(--ld-muted); }
    .ld-notice .ld-notice__btn--main { border-color: var(--ld-main); color: #fff; background: var(--ld-main); }
    .ld-notice .ld-notice__btn--main:hover { filter: brightness(.92); }
    .ld-notice__links { display: flex; flex-wrap: wrap; gap: 4px 16px; margin-top: 10px; }
    .ld-notice__links button { padding: 3px 0; border: 0; font-size: 13px; color: var(--ld-muted); background: none; text-decoration: underline; }
    .ld-notice__links button:hover { color: var(--ld-text); }
    /* Sous les panneaux (1040), fenêtres (1055) et notifications (1090) de Bootstrap. */
    @media (min-width: 1200px) { .ld-notice { position: fixed; right: 20px; bottom: 20px; z-index: 1030; width: 352px; margin: 0; box-shadow: 0 8px 28px rgba(0, 0, 0, .16); } }
    @media (min-width: 768px) and (prefers-reduced-motion: no-preference) { .ld-notice { animation: ld-notice-in .3s ease-out; } }
    @keyframes ld-notice-in { from { opacity: 0; transform: translateY(12px); } }
</style>
<script>
    (function () {
        var KEY = 'linedev:serveurliste', DAY = 864e5;
        var box = document.getElementById('ldNotice');
        var state = {}, timer = null;
        if (!box) return;

        // Relue à chaque fois : la réponse a pu être donnée dans un autre onglet. Sans mémoire disponible
        // (stockage bloqué), l'encart reste caché : il reviendrait à chaque page.
        function due() {
            try {
                state = JSON.parse(localStorage.getItem(KEY)) || {};
                localStorage.setItem(KEY, JSON.stringify(state));
            } catch (e) { return false; }

            return !state.never && !(state.until > Date.now());
        }

        function save(next) {
            try { localStorage.setItem(KEY, JSON.stringify(next)); } catch (e) {}
        }

        // Reste au-dessus de la barre ou du bouton d'enregistrement quand il passe à cet endroit.
        function place() {
            if (box.hidden || !box.dataset.avoid) return;
            box.style.bottom = '';
            if (!matchMedia('(min-width: 1200px)').matches) return;
            var own = box.getBoundingClientRect(), top = innerHeight;
            document.querySelectorAll(box.dataset.avoid).forEach(function (el) {
                var r = el.getBoundingClientRect();
                if (r.width && r.right > own.left && r.top < innerHeight && r.bottom > own.top) top = Math.min(top, r.top);
            });
            if (top < innerHeight) box.style.bottom = Math.min(innerHeight - top + 12, innerHeight - own.height - 12) + 'px';
        }

        function show() {
            if (!box.hidden || !due()) return;
            // Une fenêtre ou un panneau est ouvert : on repasse plus tard.
            if (document.hidden || document.querySelector('.modal.show, .offcanvas.show')) return plan(4000);
            var count = (state.count || 0) + 1;
            save(count >= 3 ? {until: Date.now() + 30 * DAY} : {count: count, until: Date.now() + DAY});
            box.hidden = false;
            place();
        }

        function plan(delay) {
            clearTimeout(timer);
            timer = setTimeout(show, delay);
        }

        box.addEventListener('click', function (event) {
            var target = event.target.closest('[data-ld]');
            if (!target) return;
            save(target.dataset.ld === 'never' ? {never: 1} : {until: Date.now() + 30 * DAY});
            box.hidden = true;
        });
        addEventListener('scroll', place, {passive: true});
        addEventListener('resize', place);

        // La barre d'enregistrement n'existe que dans l'onglet Affichage.
        document.addEventListener('shown.bs.tab', place);

        plan(3000);
    })();
</script>
