<?php

namespace App\Http\Middleware;

use Closure;
use App\Models\Report; // Assuming Report model exists in your application
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class TrackViewer
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $reportId = $request->route('id'); // Asumsikan ID report ada di URL
        $report = Report::findOrFail($reportId);

        // Cek jika pengguna telah melihat laporan
    $viewedReports = session()->get('viewed_reports', []);
    if (!in_array($reportId, $viewedReports)) {
        $report->increment('viewers');
        session()->push('viewed_reports', $reportId);
    }
    
        return $next($request);
    }
}
