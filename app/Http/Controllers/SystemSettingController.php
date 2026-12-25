<?php
namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\Process\Process;
use Symfony\Component\Process\Exception\ProcessFailedException;
use RuntimeException;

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

    /** Create and download a database backup. */
    public function backup()
    {
        $disk = Storage::disk('local');
        $directory = 'backups';
        $disk->makeDirectory($directory);

        $connection = config('database.default');
        $config = config("database.connections.{$connection}", []);
        $timestamp = now()->format('Ymd_His');
        $database = (string) ($config['database'] ?? 'database');
        $safeDatabase = preg_replace('/[^A-Za-z0-9_-]/', '_', $database);

        try {
            if ($connection === 'sqlite') {
                $source = $config['database'] ?? database_path('database.sqlite');
                if (! is_file($source)) {
                    throw new RuntimeException('SQLite database file was not found.');
                }
                $filename = "{$safeDatabase}_{$timestamp}.sqlite";
                $disk->put($directory.'/'.$filename, file_get_contents($source));
            } elseif (in_array($connection, ['mysql', 'mariadb'], true)) {
                $filename = "{$safeDatabase}_{$timestamp}.sql";
                $command = [
                    'mysqldump',
                    '--single-transaction',
                    '--quick',
                    '--routines',
                    '--triggers',
                    '--host=' . ($config['host'] ?? '127.0.0.1'),
                    '--port=' . ($config['port'] ?? '3306'),
                    '--user=' . ($config['username'] ?? ''),
                    $database,
                ];
                $process = new Process($command);
                $process->setTimeout(600);
                $process->setEnv(['MYSQL_PWD' => (string) ($config['password'] ?? '')]);
                $process->run();
                if (! $process->isSuccessful()) {
                    throw new RuntimeException('Database backup failed: '.trim($process->getErrorOutput() ?: $process->getOutput()));
                }
                $disk->put($directory.'/'.$filename, $process->getOutput());
            } elseif ($connection === 'pgsql') {
                $filename = "{$safeDatabase}_{$timestamp}.sql";
                $command = [
                    'pg_dump', '--no-owner', '--no-privileges',
                    '--host=' . ($config['host'] ?? '127.0.0.1'),
                    '--port=' . ($config['port'] ?? '5432'),
                    '--username=' . ($config['username'] ?? ''),
                    $database,
                ];
                $process = new Process($command);
                $process->setTimeout(600);
                $process->setEnv(['PGPASSWORD' => (string) ($config['password'] ?? '')]);
                $process->run();
                if (! $process->isSuccessful()) {
                    throw new RuntimeException('Database backup failed: '.trim($process->getErrorOutput() ?: $process->getOutput()));
                }
                $disk->put($directory.'/'.$filename, $process->getOutput());
            } else {
                throw new RuntimeException("Database driver [{$connection}] is not supported for automatic backups.");
            }

            return $disk->download($directory.'/'.$filename);
        } catch (\Throwable $exception) {
            report($exception);
            return back()->withErrors(['backup' => 'Backup could not be created. '.$exception->getMessage()]);
        }
    }

    /** List saved database backups. */
    public function viewBackups()
    {
        $disk = Storage::disk('local');
        $backups = collect($disk->files('backups'))
            ->filter(fn ($path) => preg_match('/\.(sql|sqlite)$/i', $path))
            ->map(function ($path) use ($disk) {
                return [
                    'name' => basename($path),
                    'size' => number_format($disk->size($path) / 1024, 1).' KB',
                    'date' => date('Y-m-d H:i:s', $disk->lastModified($path)),
                ];
            })
            ->sortByDesc('date')
            ->values();

        return view('settings.backups', compact('backups'));
    }

    /** Download a previously saved backup by its basename only. */
    public function downloadBackup(string $name)
    {
        abort_unless($name === basename($name) && preg_match('/^[A-Za-z0-9_-]+_\d{8}_\d{6}\.(sql|sqlite)$/', $name), 404);
        $path = 'backups/'.$name;
        abort_unless(Storage::disk('local')->exists($path), 404);

        return Storage::disk('local')->download($path);
    }

    /** Delete a previously saved backup. */
    public function deleteBackup(string $name)
    {
        abort_unless($name === basename($name) && preg_match('/^[A-Za-z0-9_-]+_\d{8}_\d{6}\.(sql|sqlite)$/', $name), 404);
        $path = 'backups/'.$name;
        abort_unless(Storage::disk('local')->exists($path), 404);
        Storage::disk('local')->delete($path);

        return back()->with('success', 'Backup deleted successfully.');
    }

}
