<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Log;

class ScheduleController extends Controller
{
    /**
     * Trigger Laravel scheduler
     * This endpoint can be called by external cron services or internal processes
     */
    public function run(Request $request)
    {
        // Optional: Add authentication/authorization check
        // For security, you might want to require a secret token
        $secretToken = $request->get('token');
        $expectedToken = env('SCHEDULE_SECRET_TOKEN', 'your-secret-token-here');
        
        if ($secretToken !== $expectedToken) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 401);
        }
        
        try {
            // Run the scheduler
            Artisan::call('schedule:run');
            
            $output = Artisan::output();
            
            Log::info('Scheduler triggered via HTTP', [
                'output' => $output,
                'ip' => $request->ip()
            ]);
            
            return response()->json([
                'success' => true,
                'message' => 'Scheduler executed successfully',
                'output' => $output
            ]);
        } catch (\Exception $e) {
            Log::error('Scheduler execution failed', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'Scheduler execution failed: ' . $e->getMessage()
            ], 500);
        }
    }
}

