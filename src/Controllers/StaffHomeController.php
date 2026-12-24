<?php

namespace Azuriom\Plugin\Staff\Controllers;

use Azuriom\Http\Controllers\Controller;
use Azuriom\Plugin\Staff\Models\Staff;
use Azuriom\Plugin\Staff\Models\Tag;
use Azuriom\Plugin\Staff\Support\StaffSettings;
use Illuminate\Http\Request;

class StaffHomeController extends Controller
{
    /**
     * Display the public staff page.
     */
    public function index(Request $request)
    {
        $settings = StaffSettings::get();

        // Aperçu en direct de l'administration : réglages non enregistrés, lisibles
        // seulement par ceux qui ont le droit de les modifier.
        if (is_array($request->query('preview')) && $request->user()?->can('staff.admin')) {
            $settings = StaffSettings::sanitize(array_merge($settings, $request->query('preview')));
        }

        return view('staff::index', [
            'staffs' => Staff::with('tags', 'links')->orderBy('position')->get(),
            'tags' => Tag::orderBy('position')->get(),
            'settings' => collect($settings),
            'styleView' => StaffSettings::VIEWS[$settings['style']],
        ]);
    }
}
