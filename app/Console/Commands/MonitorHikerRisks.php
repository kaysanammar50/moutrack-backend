<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\RiskAnalyzer;
use App\Services\AlertDispatcher;
use Illuminate\Support\Facades\Log;

class MonitorHikerRisks extends Command
{
    /**
     * The name and signature of the console command.
     */
    protected $signature = 'hikers:monitor-risks';

    /**
     * The console command description.
     */
    protected $description = 'Monitor all active hikers for safety risks and send auto-alerts';

    private $riskAnalyzer;
    private $alertDispatcher;

    public function __construct(RiskAnalyzer $riskAnalyzer, AlertDispatcher $alertDispatcher)
    {
        parent::__construct();
        $this->riskAnalyzer = $riskAnalyzer;
        $this->alertDispatcher = $alertDispatcher;
    }

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('🔍 Starting hiker risk monitoring...');

        $allRisks = $this->riskAnalyzer->analyzeAllActiveHikers();

        if (empty($allRisks)) {
            $this->info('✅ All hikers safe. No risks detected.');
            return 0;
        }

        $this->warn("⚠️  Found risks for " . count($allRisks) . " hiker(s)");

        foreach ($allRisks as $userId => $risks) {
            $this->line("Analyzing User ID: {$userId}");

            foreach ($risks as $risk) {
                $this->warn("  - {$risk['type']}: {$risk['level']} priority");
                $this->line("    Message: {$risk['message']}");

                // Send auto-alert
                $sent = $this->alertDispatcher->dispatchRiskAlert($userId, $risk);
                
                if ($sent) {
                    $this->info("    ✓ Alert sent successfully");
                } else {
                    $this->error("    ✗ Failed to send alert");
                }

                // Escalate to SAR if high priority
                if ($risk['level'] === 'high' && $risk['priority'] === 1) {
                    $this->error("    🆘 ESCALATING TO SAR");
                    $this->alertDispatcher->escalateToSAR($userId, $risk['message']);
                }
            }
        }

        // --- 2. AUTOMATED WEATHER BROADCASTS (BMKG) ---
        $this->info('☁️ Checking for weather warnings...');
        $mountainsWithHikers = \App\Models\SignalPoint::where('created_at', '>=', now()->subMinutes(15))
            ->distinct()
            ->pluck('gunung_id');

        foreach ($mountainsWithHikers as $gunungId) {
            try {
                $weatherController = app(\App\Http\Controllers\ApiWeatherController::class);
                $weatherResponse = $weatherController->show($gunungId);
                $weatherJson = json_decode($weatherResponse->getContent(), true);

                if ($weatherJson && $weatherJson['success'] && ($weatherJson['data']['is_warning'] ?? false)) {
                    $warningMsg = $weatherJson['data']['warning_msg'];
                    $this->error("🚨 WEATHER WARNING for Mountain #{$gunungId}: {$warningMsg}");

                    // Broadcast to all hikers in this mountain area
                    $this->alertDispatcher->broadcastAreaAlert(
                        $gunungId,
                        '⚠️ PERINGATAN CUACA BMKG',
                        $warningMsg
                    );
                    
                    Log::channel('emergency')->warning("Weather Broadcast Sent", [
                        'gunung_id' => $gunungId,
                        'message' => $warningMsg
                    ]);
                }
            } catch (\Exception $e) {
                Log::error("Failed to check weather in monitor command: " . $e->getMessage());
            }
        }

        Log::info('Hiker risk monitoring completed', [
            'total_at_risk' => count($allRisks),
            'timestamp' => now()
        ]);

        $this->info('✅ Risk monitoring completed');
        return 0;
    }
}
