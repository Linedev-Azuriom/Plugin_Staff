<?php

namespace Azuriom\Plugin\Staff\Support;

use Azuriom\Models\Setting;

/**
 * Réglages d'affichage de la page publique, stockés en JSON dans `staff.settings`.
 */
class StaffSettings
{
    public const KEY = 'staff.settings';

    /** Styles qui regroupent les membres par rôle. */
    public const GROUPED_STYLES = ['4', '5', '6'];

    /** Vue de chaque style, dans `views/styles`. */
    public const VIEWS = [
        '1' => '_slider', '2' => '_list', '3' => '_rounded',
        '4' => '_tags-list', '5' => '_tags-rounded', '6' => '_tags-slider',
    ];

    public const DEFAULTS = [
        'description' => true,
        'grayscale' => false,
        'style' => '1',
        'column' => 3,
        'alignment' => 'start',
        'avatar_size' => 120,
    ];

    public static function get(): array
    {
        $value = Setting::where('name', self::KEY)->first()?->value;
        $saved = is_string($value) ? json_decode($value, true) : $value;

        return self::sanitize(array_merge(self::DEFAULTS, is_array($saved) ? $saved : []));
    }

    public static function save(array $settings): void
    {
        Setting::updateSettings(self::KEY, json_encode(self::sanitize($settings), JSON_THROW_ON_ERROR));
    }

    /**
     * Ramène chaque réglage à une valeur que les vues savent afficher.
     */
    public static function sanitize(array $settings): array
    {
        $style = (string) ($settings['style'] ?? '');
        $alignment = $settings['alignment'] ?? null;

        return [
            'description' => filter_var($settings['description'] ?? false, FILTER_VALIDATE_BOOL),
            'grayscale' => filter_var($settings['grayscale'] ?? false, FILTER_VALIDATE_BOOL),
            'style' => in_array($style, ['1', '2', '3', '4', '5', '6'], true) ? $style : self::DEFAULTS['style'],
            'column' => max(1, min(6, (int) ($settings['column'] ?? self::DEFAULTS['column']))),
            'alignment' => in_array($alignment, ['start', 'center', 'end'], true) ? $alignment : self::DEFAULTS['alignment'],
            'avatar_size' => max(90, min(320, (int) ($settings['avatar_size'] ?? self::DEFAULTS['avatar_size']))),
        ];
    }
}
