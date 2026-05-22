<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SiteSettingController extends Controller
{
    public function edit(): View
    {
        return view('admin.settings.edit', [
            'settings' => SiteSetting::current() ?? new SiteSetting(),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'phone' => ['required', 'string', 'max:50'],
            'email' => ['required', 'email', 'max:255'],
            'address' => ['required', 'string', 'max:255'],
            'working_hours' => ['required', 'string', 'max:1000'],
            'map_iframe' => ['nullable', 'string'],
        ]);

        $settings = SiteSetting::current() ?? new SiteSetting();
        $settings->fill($validated)->save();

        return redirect()->route('admin.settings.edit')->with('success', 'Контактные данные обновлены.');
    }
}
