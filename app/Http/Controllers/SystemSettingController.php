<?php
namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Artisan;

class SystemSettingController extends Controller
{
    public function index()
    {
        $settings = [
            'company_name' => Setting::get('company_name', config('app.name')),
            'company_email' => Setting::get('company_email', 'info@tntconstruction.com'),
            'company_phone' => Setting::get('company_phone', '+251 11 000 0000'),
            'company_address' => Setting::get('company_address', 'Addis Ababa, Ethiopia'),
            'currency' => Setting::get('currency', 'ETB'),
            'fiscal_year' => Setting::get('fiscal_year', date('Y')),
            'company_logo' => Setting::get('company_logo', 'images/tnt-logo.jpg'), // Default logo
        ];

        // System Info
        $dbSize = 0;
        try {
            $tables = DB::select('SHOW TABLE STATUS');
            foreach ($tables as $table) {
                $dbSize += $table->Data_length + $table->Index_length;
            }
        } catch (\Exception $e) {
            $dbSize = 0;
        }

        $dbSizeMB = round($dbSize / 1024 / 1024, 2);
        $phpVersion = phpversion();
        $laravelVersion = app()->version();

        return view('settings.index', compact('settings', 'dbSizeMB', 'phpVersion', 'laravelVersion'));
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'company_name' => 'required|string|max:255',
            'company_email' => 'required|email',
            'company_phone' => 'required|string',
            'company_address' => 'required|string',
            'currency' => 'required|string|max:10',
            'fiscal_year' => 'required|numeric',
            'company_logo' => 'nullable|image|mimes:jpeg,png,jpg,svg|max:2048',
        ]);

        // Handle Logo Upload
        if ($request->hasFile('company_logo')) {
            $file = $request->file('company_logo');
            $filename = 'logo_' . time() . '.' . $file->getClientOriginalExtension();
            
            // Ensure directory exists
            $destinationPath = public_path('images');
            if (!File::exists($destinationPath)) {
                File::makeDirectory($destinationPath, 0755, true);
            }

            // Delete old logo if not the default
            $oldLogo = Setting::get('company_logo');
            if ($oldLogo && $oldLogo !== 'images/tnt-logo.jpg' && File::exists(public_path($oldLogo))) {
                File::delete(public_path($oldLogo));
            }

            // Move new logo
            $file->move($destinationPath, $filename);
            $data['company_logo'] = 'images/' . $filename;
        }

        foreach ($data as $key => $value) {
            if ($key !== 'company_logo' || $request->hasFile('company_logo')) {
                Setting::updateOrCreate(['key' => $key], ['value' => $value]);
            }
        }

        Artisan::call('config:clear');

        return back()->with('success', 'System settings and logo updated successfully.');
    }
}
