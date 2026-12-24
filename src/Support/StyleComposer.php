<?php

namespace Azuriom\Plugin\Staff\Support;

use Azuriom\Plugin\Staff\Models\Tag;
use Illuminate\Support\Collection;
use Illuminate\View\View;

/**
 * Donne aux vues `staff::styles.*` tout ce dont elles ont besoin.
 *
 * Certains thèmes incluent ces vues depuis leur propre page : elles ne doivent donc
 * dépendre ni de la page du plugin, ni des classes CSS du thème.
 */
class StyleComposer
{
    public function compose(View $view): void
    {
        $data = $view->getData();

        // Déjà calculé par la vue parente.
        if (isset($data['staffVars'])) {
            return;
        }

        $given = $data['settings'] ?? null;
        $given = $given instanceof Collection ? $given->all() : $given;
        $settings = is_array($given)
            ? StaffSettings::sanitize(array_merge(StaffSettings::DEFAULTS, $given))
            : StaffSettings::get();
        $version = plugins()->findDescription('staff')?->version;

        $view->with([
            'settings' => collect($settings),
            'tags' => $data['tags'] ?? Tag::orderBy('position')->get(),
            'staffClasses' => 'is-'.$settings['alignment'].($settings['grayscale'] ? ' is-grayscale' : ''),
            'staffVars' => '--staff-columns:'.$settings['column'].';--staff-photo:'.$settings['avatar_size'].'px',
            'staffStylesheet' => $this->versioned('css/style.css', $version),
            'staffScript' => $this->versioned('js/script.js', $version),
        ]);
    }

    /** L'adresse change à chaque version du plugin : le navigateur ne garde pas l'ancien fichier. */
    protected function versioned(string $path, ?string $version): string
    {
        $url = plugin_asset('staff', $path);

        return $url.(str_contains($url, '?') ? '&' : '?').'staff='.$version;
    }
}
