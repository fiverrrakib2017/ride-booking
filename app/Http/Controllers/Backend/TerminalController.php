<?php

namespace App\Http\Controllers\Backend\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;

class TerminalController extends Controller
{
    public function index()
    {
        return view('Backend.Pages.Terminal');
    }

    public function run(Request $request)
    {
        $request->validate([
            'command' => ['required', 'string', 'max:255'],
        ]);

        $command = trim($request->command);

        /*
        |--------------------------------------------------------------------------
        | Allowed Commands
        |--------------------------------------------------------------------------
        */

        $allowedCommands = [
            'app:transaction_sync',

            'cache:clear',
            'config:clear',
            'route:clear',
            'view:clear',

            'migrate:status',

            'queue:restart',
        ];

        /*
        |--------------------------------------------------------------------------
        | Extract command name
        |--------------------------------------------------------------------------
        */

        $commandName = explode(' ', $command)[0];

        if (!in_array($commandName, $allowedCommands)) {
            return response()->json([
                'success' => false,
                'output' => "Command not allowed: {$commandName}",
            ], 403);
        }

        try {

            Artisan::call($command);

            $output = Artisan::output();

            return response()->json([
                'success' => true,
                'output' => $output ?: 'Command executed successfully.',
            ]);

        } catch (\Throwable $e) {

            return response()->json([
                'success' => false,
                'output' => $e->getMessage(),
            ], 500);
        }
    }
}
