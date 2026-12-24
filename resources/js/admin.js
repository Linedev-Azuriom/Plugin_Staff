// Administration du plugin Staff. Chargé en <script defer> classique, sans import :
// axios et bootstrap viennent du core, Sortable et tinymce des vendors du core.
(() => {
    const byId = (id) => document.getElementById(id);
    const data = JSON.parse(byId('staffData').textContent);
    const { routes, trans } = data;
    const withId = (route, id) => route.replace(/\/0(?=\/|$)/, '/' + id);

    const LINK_PRESETS = [
        { name: 'Discord', icon: 'bi bi-discord', hint: 'https://discord.gg/…' },
        { name: 'X', icon: 'bi bi-twitter-x', hint: 'https://x.com/…' },
        { name: 'YouTube', icon: 'bi bi-youtube', hint: 'https://youtube.com/@…' },
        { name: 'Twitch', icon: 'bi bi-twitch', hint: 'https://twitch.tv/…' },
        { name: 'TikTok', icon: 'bi bi-tiktok', hint: 'https://tiktok.com/@…' },
        { name: 'Instagram', icon: 'bi bi-instagram', hint: 'https://instagram.com/…' },
        { name: 'Steam', icon: 'bi bi-steam', hint: 'https://steamcommunity.com/id/…' },
        { name: 'GitHub', icon: 'bi bi-github', hint: 'https://github.com/…' },
        { name: trans.email, icon: 'bi bi-envelope', hint: 'mailto:…' },
        { name: trans.website, icon: 'bi bi-globe2', hint: 'https://…' },
        { name: trans.custom_link, icon: 'bi bi-link-45deg', hint: 'https://…', custom: true },
    ];
    const MORE_ICONS = ['bi bi-facebook', 'bi bi-telegram', 'bi bi-reddit', 'bi bi-spotify', 'bi bi-linkedin',
        'bi bi-mastodon', 'bi bi-paypal', 'bi bi-controller', 'bi bi-star', 'bi bi-heart', 'bi bi-camera-video'];

    // ---- Outils ----

    function el(tag, className, text) {
        const node = document.createElement(tag);
        if (className) node.className = className;
        if (text !== undefined) node.textContent = text;
        return node;
    }

    function toast(message, error = false) {
        const node = byId('staffToast');
        node.classList.toggle('text-bg-danger', error);
        node.classList.toggle('text-bg-success', !error);
        node.querySelector('.toast-body').textContent = message;
        bootstrap.Toast.getOrCreateInstance(node, { delay: error ? 6000 : 2000 }).show();
    }

    const failed = (error) => {
        console.error(error);
        toast(trans.error, true);
    };

    // Les anciennes fiches peuvent contenir le HTML complet de l'icône (<i class="…">).
    function iconClass(value) {
        const match = /class=["']([^"']+)["']/.exec(value);
        return match ? match[1] : value;
    }

    function roleBadge(tag) {
        const badge = el('span', 'staff-badge', tag.name);
        badge.style.setProperty('--role', tag.color);
        return badge;
    }

    // Le panneau Bootstrap retient le focus : sans ceci, les fenêtres de TinyMCE
    // (lien, image, code) s'ouvrent mais on ne peut rien y écrire.
    document.addEventListener('focusin', (event) => {
        if (event.target.closest('.tox-tinymce-aux, .tox-dialog, .moxman-window')) {
            event.stopImmediatePropagation();
        }
    });

    // Même confirmation que le core, en délégation : la vue par rôle clone les cartes.
    document.addEventListener('click', (event) => {
        const link = event.target.closest('[data-staff-delete]');
        if (!link) return;
        event.preventDefault();
        byId('confirmDeleteForm').action = link.href;
        bootstrap.Modal.getInstance(byId('roleDialog'))?.hide();
        bootstrap.Modal.getOrCreateInstance(byId('confirmDeleteModal')).show();
    });

    // ---- Équipe : recherche, filtre, vue par rôle, ordre ----

    const grid = byId('memberGrid');
    const groups = byId('memberGroups');
    let activeRole = 'all';
    let sortable = null;

    const cards = () => [...grid.querySelectorAll('.staff-member')];
    const cardRoles = (card) => card.dataset.tags.split(',').filter(Boolean);

    function refreshTeam() {
        if (!grid) return;

        const query = byId('staffSearch').value.trim().toLowerCase();
        const byRole = byId('viewRole').checked;
        let shown = 0;

        cards().forEach((card) => {
            card.hidden = !card.dataset.name.includes(query)
                || (activeRole !== 'all' && !cardRoles(card).includes(activeRole));
            shown += card.hidden ? 0 : 1;
        });

        grid.hidden = byRole;
        groups.hidden = !byRole;
        byId('teamHint').style.visibility = byRole ? 'hidden' : '';
        byId('noMatch').hidden = shown > 0;
        // Déplacer une carte dans une liste filtrée donnerait un ordre trompeur.
        sortable.option('disabled', query !== '' || activeRole !== 'all');
        grid.querySelector('.staff-add').hidden = query !== '';
        grid.classList.toggle('is-locked', query !== '' || activeRole !== 'all');

        groups.replaceChildren();
        if (!byRole) return;

        const visible = cards().filter((card) => !card.hidden);
        const addGroup = (tag, members) => {
            if (!members.length) return;
            const head = el('h3', 'staff-group-title');
            head.append(roleBadge(tag), el('span', 'staff-count', members.length));
            const list = el('div', 'staff-grid is-locked');
            list.append(...members.map((card) => card.cloneNode(true)));
            groups.append(head, list);
        };

        data.tags.filter((tag) => activeRole === 'all' || String(tag.id) === activeRole)
            .forEach((tag) => addGroup(tag, visible.filter((card) => cardRoles(card).includes(String(tag.id)))));
        addGroup({ name: trans.no_role, color: '#687076' }, visible.filter((card) => !cardRoles(card).length));
    }

    function saveOrder(route, key, ids) {
        axios.post(route, { [key]: ids.map((id) => ({ id })) })
            .then(() => toast(trans.order_saved))
            .catch(failed);
    }

    if (grid) {
        sortable = Sortable.create(grid, {
            animation: 150,
            // Un simple clic ouvre la fiche ; au doigt, un appui long évite de bloquer le défilement.
            delay: 150,
            delayOnTouchOnly: true,
            draggable: '.staff-member',
            filter: '.staff-member-delete',
            preventOnFilter: false,
            onUpdate: () => saveOrder(routes.staffOrder, 'staffs', cards().map((card) => card.dataset.memberId)),
        });

        byId('staffSearch').addEventListener('input', refreshTeam);
        document.querySelectorAll('[name="staffView"]').forEach((input) => input.addEventListener('change', refreshTeam));
        refreshTeam();
    }

    Sortable.create(byId('roleList'), {
        animation: 150,
        delay: 150,
        delayOnTouchOnly: true,
        onUpdate: () => {
            const ids = [...byId('roleList').children].map((row) => row.dataset.roleId);
            data.tags.sort((a, b) => ids.indexOf(String(a.id)) - ids.indexOf(String(b.id)));
            refreshTeam();
            saveOrder(routes.tagOrder, 'tags', ids);
        },
    });

    document.querySelectorAll('[data-role-filter]').forEach((button) => button.addEventListener('click', () => {
        activeRole = button.dataset.roleFilter;
        document.querySelectorAll('[data-role-filter]').forEach((other) => {
            other.classList.toggle('is-active', other === button);
            other.setAttribute('aria-pressed', other === button);
        });
        refreshTeam();
    }));

    // ---- Rôle : fenêtre de création / modification ----

    const roleForm = byId('roleForm');

    function paintRole() {
        const color = byId('roleColor').value;
        byId('rolePreview').textContent = byId('roleName').value || trans.role_name;
        byId('rolePreview').style.setProperty('--role', color);
        document.querySelectorAll('[data-swatch]').forEach((swatch) => {
            swatch.classList.toggle('is-active', swatch.dataset.swatch === color);
        });
    }

    function openRole(tag) {
        roleForm.action = tag ? withId(routes.tagUpdate, tag.id) : routes.tagStore;
        roleForm.elements._method.value = tag ? 'PUT' : 'POST';
        byId('roleDelete').hidden = !tag;
        if (tag) byId('roleDelete').href = withId(routes.tagUpdate, tag.id);
        byId('roleDialogTitle').textContent = tag ? trans.role_edit : trans.role_new;
        byId('roleName').value = tag ? tag.name : '';
        byId('roleColor').value = tag ? tag.color : '#0090ff';
        paintRole();
        bootstrap.Modal.getOrCreateInstance(byId('roleDialog')).show();
    }

    byId('roleDialog').addEventListener('shown.bs.modal', () => byId('roleName').focus());
    byId('roleName').addEventListener('input', paintRole);
    byId('roleColor').addEventListener('input', paintRole);
    document.querySelectorAll('[data-swatch]').forEach((swatch) => swatch.addEventListener('click', () => {
        byId('roleColor').value = swatch.dataset.swatch;
        paintRole();
    }));
    document.querySelectorAll('[data-role-new]').forEach((button) => button.addEventListener('click', () => openRole()));
    document.querySelectorAll('[data-role-edit]').forEach((button) => button.addEventListener('click', () => {
        openRole(data.tags.find((tag) => String(tag.id) === button.dataset.roleEdit));
    }));

    // ---- Membre : panneau de création / modification ----

    const panel = byId('memberPanel');
    const form = byId('memberForm');
    const photo = byId('memberPhoto');
    let member = null; // null = création
    let photoUrl = null;

    function showPhoto() {
        const name = byId('memberName').value.trim();
        const skin = data.minecraft && name ? 'https://mc-heads.net/avatar/' + encodeURIComponent(name) + '/100' : null;
        const source = photoUrl || skin;
        photo.hidden = !source;
        byId('memberPhotoEmpty').hidden = Boolean(source);
        byId('memberPhotoRemove').hidden = !photoUrl;
        if (source && photo.getAttribute('src') !== source) photo.src = source;
    }

    let skinTimer;
    byId('memberName').addEventListener('input', () => {
        clearTimeout(skinTimer);
        skinTimer = setTimeout(showPhoto, 500);
    });

    byId('memberImage').addEventListener('change', (event) => {
        const file = event.target.files[0];
        if (!file) return;
        form.elements.remove_image.value = '0';
        photoUrl = URL.createObjectURL(file);
        showPhoto();
    });

    byId('memberPhotoRemove').addEventListener('click', () => {
        byId('memberImage').value = '';
        form.elements.remove_image.value = '1';
        photoUrl = null;
        showPhoto();
    });

    function addRoleChip(tag, checked) {
        const chip = el('label', 'staff-chip');
        chip.style.setProperty('--role', tag.color);
        const input = el('input');
        Object.assign(input, { type: 'checkbox', name: 'tags[]', value: tag.id, checked });
        chip.append(input, el('span', '', tag.name));
        byId('memberRoles').append(chip);
    }

    function toggleQuickRole(open) {
        byId('quickRole').hidden = !open;
        byId('quickRoleToggle').setAttribute('aria-expanded', open);
        byId('quickRoleError').textContent = '';
        if (open) byId('quickRoleName').focus();
    }

    function saveQuickRole() {
        const name = byId('quickRoleName').value.trim();
        if (!name) return;

        axios.post(routes.tagStore, { name, color: byId('quickRoleColor').value }).then(({ data: tag }) => {
            if (!data.tags.length) byId('memberRoles').replaceChildren();
            data.tags.push(tag);
            addRoleChip(tag, true);
            byId('quickRoleName').value = '';
            toggleQuickRole(false);
        }).catch((error) => {
            byId('quickRoleError').textContent = error.response?.data?.message || trans.error;
        });
    }

    byId('quickRoleToggle').addEventListener('click', () => toggleQuickRole(byId('quickRole').hidden));
    byId('quickRoleSave').addEventListener('click', saveQuickRole);
    byId('quickRoleName').addEventListener('keydown', (event) => {
        if (event.key === 'Enter') {
            event.preventDefault();
            saveQuickRole();
        }
    });

    function addLink(link) {
        const row = byId('linkTemplate').content.firstElementChild.cloneNode(true);
        const field = (name) => row.querySelector(`[data-field="${name}"]`);
        const preview = row.querySelector('.staff-link-icon i');
        const setIcon = (icon) => {
            field('icon').value = icon;
            preview.className = iconClass(icon);
        };

        row.dataset.linkId = link.id || '';
        field('name').value = link.name || '';
        field('url').value = link.url || '';
        field('url').placeholder = link.hint || 'https://…';
        setIcon(link.icon);

        field('icon').addEventListener('input', () => { preview.className = iconClass(field('icon').value); });
        [...LINK_PRESETS.map((preset) => preset.icon), ...MORE_ICONS].forEach((icon) => {
            const button = el('button');
            button.type = 'button';
            button.setAttribute('aria-label', icon.replace('bi bi-', ''));
            button.append(el('i', icon));
            button.addEventListener('click', () => {
                setIcon(icon);
                bootstrap.Dropdown.getOrCreateInstance(row.querySelector('.staff-link-icon')).hide();
            });
            row.querySelector('.staff-icon-grid').append(button);
        });
        row.querySelector('[data-link-remove]').addEventListener('click', () => row.remove());
        byId('memberLinks').append(row);

        return field;
    }

    LINK_PRESETS.forEach((preset) => {
        const button = el('button', 'btn btn-sm btn-outline-secondary');
        button.type = 'button';
        button.append(el('i', preset.icon), ' ' + preset.name);
        button.addEventListener('click', () => {
            const field = addLink({ ...preset, name: preset.custom ? '' : preset.name });
            field(preset.custom ? 'name' : 'url').focus();
        });
        byId('linkPresets').append(button);
    });

    Sortable.create(byId('memberLinks'), { animation: 150, handle: '.staff-handle' });

    // L'éditeur n'est créé qu'à la première ouverture : la page reste légère.
    let editor = null;

    function setDescription(html) {
        if (editor) {
            editor.then(([instance]) => instance?.setContent(html));
            return;
        }

        byId('memberDescription').value = html;
        editor = tinymce.init({
            target: byId('memberDescription'),
            license_key: 'gpl',
            promotion: false,
            branding: false,
            menubar: false,
            height: 260,
            entity_encoding: 'raw',
            plugins: 'searchreplace autolink code image link anchor lists table',
            toolbar: 'bold italic underline forecolor | link image | bullist numlist | blocks strikethrough alignleft aligncenter alignright alignjustify table removeformat code undo redo',
            toolbar_mode: 'sliding',
            relative_urls: false,
            extended_valid_elements: 'i[class],iframe[src|frameborder|scrolling|class|width|height|name|allow|title]',
            content_css: (data.dark ? 'dark,' : '') + data.iconsCss,
            skin: data.dark ? 'oxide-dark' : 'oxide',
            images_upload_handler: (blob, progress) => {
                const upload = new FormData();
                upload.append('file', blob.blob(), blob.filename());

                return axios.post(member ? withId(routes.attachment, member.id) : routes.attachmentPending, upload, {
                    onUploadProgress: (event) => progress(event.progress * 100),
                }).then((response) => response.data.location).catch((error) => {
                    throw { message: error.response?.data?.message || String(error), remove: true };
                });
            },
        });
    }

    function clearErrors() {
        byId('memberError').hidden = true;
        form.querySelectorAll('.is-invalid').forEach((input) => input.classList.remove('is-invalid'));
        form.querySelectorAll('[data-error], [data-link-error]').forEach((node) => {
            node.textContent = '';
            node.classList.remove('d-block');
        });
    }

    function showErrors(errors) {
        Object.entries(errors).forEach(([key, [message]]) => {
            const [root, index, name] = key.split('.');

            if (root === 'link' && name) {
                const row = byId('memberLinks').children[index];
                row?.querySelector(`[data-field="${name}"]`)?.classList.add('is-invalid');
                if (row) row.querySelector('[data-link-error]').textContent = message;
                return;
            }

            const node = form.querySelector(`[data-error="${root}"]`);
            if (node) {
                node.textContent = message;
                node.classList.add('d-block');
                if (root === 'name') byId('memberName').classList.add('is-invalid');
            }
        });

        byId('memberError').textContent = trans.check_fields;
        byId('memberError').hidden = false;
        byId('memberError').scrollIntoView({ block: 'center' });
    }

    function openMember(target) {
        member = target || null;
        form.reset();
        form.elements.remove_image.value = '0';
        clearErrors();
        toggleQuickRole(false);

        byId('memberPanelTitle').textContent = member ? trans.member_edit.replace(':name', member.name) : trans.member_new;
        byId('memberName').value = member?.name || '';
        photoUrl = member?.image || null;
        showPhoto();

        byId('memberRoles').replaceChildren();
        // Un rôle filtré est déjà coché : on ajoute souvent plusieurs membres au même rôle.
        data.tags.forEach((tag) => addRoleChip(tag, member ? member.tags.includes(tag.id) : String(tag.id) === activeRole));
        if (!data.tags.length) byId('memberRoles').append(el('span', 'text-body-secondary small', trans.no_roles_yet));

        byId('memberLinks').replaceChildren();
        (member?.links || []).forEach(addLink);
        setDescription(member?.description || '');

        bootstrap.Offcanvas.getOrCreateInstance(panel).show();
    }

    panel.addEventListener('shown.bs.offcanvas', () => { if (!member) byId('memberName').focus(); });

    document.addEventListener('click', (event) => {
        if (event.target.closest('[data-member-new]')) {
            openMember();
            return;
        }

        const card = event.target.closest('.staff-member');
        if (card && !event.target.closest('[data-staff-delete]')) {
            openMember(data.members.find((item) => String(item.id) === card.dataset.memberId));
        }
    });

    form.addEventListener('submit', (event) => {
        event.preventDefault();
        clearErrors();

        // Lignes laissées vides : retirées avant l'envoi, pour que les erreurs visent la bonne ligne.
        [...byId('memberLinks').children].forEach((row, index, rows) => {
            const custom = !LINK_PRESETS.some((preset) => preset.name === row.querySelector('[data-field="name"]').value);
            const empty = !row.querySelector('[data-field="url"]').value.trim();
            if (empty && (!custom || !row.querySelector('[data-field="name"]').value.trim())) rows[index].remove();
        });
        [...byId('memberLinks').children].forEach((row, index) => {
            row.querySelectorAll('[data-field]').forEach((input) => { input.name = `link[${index}][${input.dataset.field}]`; });
        });

        if (window.tinymce) tinymce.triggerSave();
        const payload = new FormData(form);
        if (!byId('memberImage').files.length) payload.delete('image');
        [...byId('memberLinks').children].forEach((row, index) => {
            if (row.dataset.linkId) payload.append(`link[${index}][id]`, row.dataset.linkId);
        });
        payload.append(member ? '_method' : 'pending_id', member ? 'PUT' : data.pendingId);

        byId('memberSave').disabled = true;
        axios.post(member ? withId(routes.staffUpdate, member.id) : routes.staffStore, payload, {
            headers: { Accept: 'application/json' },
        }).then(() => {
            history.replaceState(null, '', location.pathname);
            location.reload();
        }).catch((error) => {
            byId('memberSave').disabled = false;
            if (error.response?.status === 422) showErrors(error.response.data.errors);
            else failed(error);
        });
    });

    // ---- Affichage : options utiles au style choisi, aperçu de la vraie page ----

    const display = byId('displayForm');
    const frame = byId('previewFrame');
    const stage = byId('previewStage');
    let previewReady = false;
    let previewTimer;
    let savedState;

    function displayValues() {
        const values = Object.fromEntries(new FormData(display));
        ['description', 'grayscale'].forEach((name) => { values[name] = display.elements[name].checked ? 1 : 0; });
        delete values._token;
        delete values._method;
        return values;
    }

    function refreshDisplay() {
        const values = displayValues();
        const dirty = JSON.stringify(values) !== savedState;

        byId('gridOptions').hidden = ['1', '6'].includes(values.style);
        byId('avatarSizeValue').textContent = values.avatar_size + ' px';
        byId('styleDescription').textContent = display.querySelector(`[data-style-description="${values.style}"]`).textContent;
        if (byId('noRoleWarning')) byId('noRoleWarning').hidden = !data.groupedStyles.includes(values.style);
        byId('displayState').textContent = dirty ? trans.unsaved : trans.saved;
        byId('displayState').classList.toggle('is-dirty', dirty);
    }

    function loadPreview() {
        const query = new URLSearchParams();
        Object.entries(displayValues()).forEach(([key, value]) => query.set(`preview[${key}]`, value));
        // On garde la position de lecture d'un réglage à l'autre.
        if (previewScroll !== null && !stage.classList.contains('is-loading')) previewScroll = frame.contentWindow.scrollY;
        stage.classList.add('is-loading');
        // replace : l'aperçu ne doit pas remplir l'historique du navigateur.
        frame.contentWindow.location.replace(routes.preview + '?' + query);
    }

    function fitPreview() {
        const width = Number(document.querySelector('[name="previewWidth"]:checked').value);
        const scale = Math.min(1, stage.clientWidth / width);
        if (!scale) return;
        frame.style.width = width + 'px';
        frame.style.height = stage.clientHeight / scale + 'px';
        frame.style.transform = `scale(${scale})`;
        frame.style.left = Math.max(0, (stage.clientWidth - width * scale) / 2) + 'px';
    }

    let previewScroll = null;

    frame.addEventListener('load', () => {
        const page = frame.contentDocument;
        if (!page || frame.contentWindow.location.href === 'about:blank') return;
        stage.classList.remove('is-loading');

        // Un thème peut remplacer l'affichage du plugin : ces réglages n'y changent rien, autant le dire.
        const team = page.querySelector('.staff-view');
        byId('themeWarning').hidden = team !== null || !grid.querySelector('.staff-member');
        if (previewScroll === null && team) {
            previewScroll = team.getBoundingClientRect().top + frame.contentWindow.scrollY - 140;
        }
        frame.contentWindow.scrollTo({ top: previewScroll || 0, behavior: 'instant' });
    });

    display.addEventListener('input', () => {
        refreshDisplay();
        clearTimeout(previewTimer);
        previewTimer = setTimeout(loadPreview, 300);
    });

    display.addEventListener('submit', (event) => {
        event.preventDefault();
        const values = displayValues();
        axios.put(display.action, values).then((response) => {
            savedState = JSON.stringify(values);
            refreshDisplay();
            toast(response.data.message);
        }).catch(failed);
    });

    window.addEventListener('beforeunload', (event) => {
        if (JSON.stringify(displayValues()) !== savedState) event.preventDefault();
    });

    document.querySelectorAll('[name="previewWidth"]').forEach((input) => input.addEventListener('change', () => {
        previewScroll = null;
        fitPreview();
        loadPreview();
    }));
    new ResizeObserver(fitPreview).observe(stage);

    byId('displayTab').addEventListener('shown.bs.tab', () => {
        history.replaceState(null, '', '#display');
        fitPreview();
        if (!previewReady) loadPreview();
        previewReady = true;
    });
    byId('teamTab').addEventListener('shown.bs.tab', () => history.replaceState(null, '', location.pathname));

    // Firefox restaure les champs après un rechargement : on repart de l'état du serveur.
    display.reset();
    savedState = JSON.stringify(displayValues());
    refreshDisplay();

    // ---- Liens directs : #display, #member-3, #role-2 ----

    const [, type, id] = /^#(display|member|role)(?:-(\d+))?$/.exec(location.hash) || [];
    if (type === 'display') bootstrap.Tab.getOrCreateInstance(byId('displayTab')).show();
    if (type === 'member') {
        const target = data.members.find((item) => String(item.id) === id);
        if (target) openMember(target);
    }
    if (type === 'role') {
        const target = data.tags.find((item) => String(item.id) === id);
        if (target) openRole(target);
    }
})();
