<?php

namespace Azuriom\Plugin\Staff\Controllers\Admin;

use Azuriom\Http\Controllers\Controller;
use Azuriom\Plugin\Staff\Support\StaffSettings;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    /**
     * Update the display settings of the public page.
     */
    public function update(Request $request)
    {
        StaffSettings::save($request->only(array_keys(StaffSettings::DEFAULTS)));

        if ($request->expectsJson()) {
            return response()->json(['message' => trans('staff::admin.setting.updated')]);
        }

        return redirect()->to(route('staff.admin.index').'#display')
            ->with('success', trans('staff::admin.setting.updated'));
    }
}
