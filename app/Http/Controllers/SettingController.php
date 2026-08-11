<?php

namespace App\Http\Controllers;

use App\Models\AssetType;
use App\Models\Department;
use App\Models\Location;
use App\Models\SupportGroup;
use App\Models\SystemSetting;
use App\Models\TicketCategory;
use App\Models\TicketPriority;
use App\Models\TicketStatus;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class SettingController extends Controller
{
    private const RESOURCES = ['departments' => Department::class, 'locations' => Location::class, 'categories' => TicketCategory::class, 'priorities' => TicketPriority::class, 'statuses' => TicketStatus::class, 'asset-types' => AssetType::class, 'support-groups' => SupportGroup::class];

    public function index()
    {
        $data = [];
        foreach (self::RESOURCES as $key => $model) $data[$key] = $model::query()->latest()->get();
        $data['assetTypes'] = $data['asset-types'];
        $data['supportGroups'] = $data['support-groups'];
        $data['automationRules'] = \App\Models\AutomationRule::with('actions')->orderBy('name')->get();
        $data['emailSettings'] = SystemSetting::where('group', 'email')->orderBy('key')->get();
        $data['systemSettings'] = SystemSetting::where('group', 'system')->orderBy('key')->get();

        return view('settings.index', $data);
    }

    public function store(Request $request, string $resource)
    {
        $model = $this->modelFor($resource);
        $model::create($this->validated($request, $resource));

        return back()->with('success', Str::headline($resource) . ' item created successfully.');
    }

    public function update(Request $request, string $resource, int $id)
    {
        $model = $this->modelFor($resource);
        $model::findOrFail($id)->update($this->validated($request, $resource, $id));

        return back()->with('success', Str::headline($resource) . ' item updated successfully.');
    }

    public function destroy(string $resource, int $id)
    {
        $model = $this->modelFor($resource);
        $model::findOrFail($id)->delete();

        return back()->with('success', Str::headline($resource) . ' item deleted successfully.');
    }

    public function toggleAutomation(\App\Models\AutomationRule $automationRule)
    {
        $automationRule->update(['is_active' => ! $automationRule->is_active]);

        return back()->with('success', 'Automation rule status updated.');
    }

    public function saveSettings(Request $request, string $group)
    {
        abort_unless(in_array($group, ['email', 'system'], true), 404);
        $rules = $group === 'email' ? ['mail_from_name' => ['nullable', 'string', 'max:255'], 'mail_from_address' => ['nullable', 'email'], 'mail_host' => ['nullable', 'string', 'max:255'], 'mail_port' => ['nullable', 'integer', 'min:1', 'max:65535']] : ['app_name' => ['nullable', 'string', 'max:255'], 'timezone' => ['nullable', 'timezone'], 'date_format' => ['nullable', 'string', 'max:50']];
        $data = $request->validate($rules);
        foreach ($data as $key => $value) SystemSetting::updateOrCreate(['key' => $key], ['value' => $value, 'group' => $group]);

        return back()->with('success', Str::headline($group) . ' settings saved successfully.');
    }

    private function modelFor(string $resource): string
    {
        abort_unless(array_key_exists($resource, self::RESOURCES), 404);
        return self::RESOURCES[$resource];
    }

    private function validated(Request $request, string $resource, ?int $ignore = null): array
    {
        $table = (new (self::RESOURCES[$resource]))->getTable();
        $uniqueName = 'unique:' . $table . ',name' . ($ignore ? ',' . $ignore : '');
        $data = match ($resource) {
            'departments', 'locations', 'asset-types', 'support-groups' => $request->validate(['name' => ['required', 'string', 'max:255', $uniqueName], 'code' => ['required', 'string', 'max:50'], 'description' => ['nullable', 'string'], 'is_active' => ['nullable', 'boolean']]),
            'categories' => $request->validate(['name' => ['required', 'string', 'max:100', $uniqueName], 'description' => ['nullable', 'string'], 'is_active' => ['nullable', 'boolean']]),
            'priorities' => $request->validate(['name' => ['required', 'string', 'max:50', $uniqueName], 'level' => ['required', 'integer', 'min:1', 'max:10'], 'response_time_minutes' => ['nullable', 'integer', 'min:1'], 'resolution_time_minutes' => ['nullable', 'integer', 'min:1']]),
            'statuses' => $request->validate(['name' => ['required', 'string', 'max:50', $uniqueName], 'color' => ['nullable', 'string', 'max:20'], 'is_closed' => ['nullable', 'boolean']]),
        };
        if (array_key_exists('is_active', $data)) $data['is_active'] = (bool) ($data['is_active'] ?? false);
        if (array_key_exists('is_closed', $data)) $data['is_closed'] = (bool) ($data['is_closed'] ?? false);
        return $data;
    }
}
