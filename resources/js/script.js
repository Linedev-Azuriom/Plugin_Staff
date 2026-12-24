// Page publique : un carrousel par bloc .staff-carousel. Glide est chargé en global par la vue.
// Un thème peut charger ce fichier une seconde fois : chaque carrousel n'est monté qu'une fois.
(() => {
    function mount(root) {
        if (root.dataset.mounted) return;
        root.dataset.mounted = '1';

        const count = root.querySelectorAll('.glide__slide').length;

        // Selon la place disponible, comme la grille. Si tout tient, rien ne défile.
        const options = () => {
            const perView = root.clientWidth >= 860 ? 3 : root.clientWidth >= 540 ? 2 : 1;
            const still = count <= perView;
            root.classList.toggle('is-still', still);
            return { perView, swipeThreshold: still ? false : 80, dragThreshold: still ? false : 120 };
        };

        let current = options();
        // En boucle, Glide clone les membres pour remplir la largeur : un membre
        // seul apparaîtrait trois fois.
        const glide = new Glide(root, { type: count > 3 ? 'carousel' : 'slider', startAt: 0, gap: 20, bound: true, ...current }).mount();

        new ResizeObserver(() => {
            const next = options();
            if (next.perView !== current.perView) glide.update(next);
            current = next;
        }).observe(root);
    }

    const start = () => document.querySelectorAll('.staff-carousel').forEach(mount);
    if (document.readyState === 'complete') start();
    else window.addEventListener('DOMContentLoaded', start);
})();
