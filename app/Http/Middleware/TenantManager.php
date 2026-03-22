<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\Opd;
use Illuminate\Support\Facades\Config;
use Symfony\Component\HttpFoundation\Response;

class TenantManager
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $host = $request->getHost();
        // Contoh: dkis.majalengkakab.go.id atau dkis.localhost
        $segments = explode('.', $host);
        
        // Asumsi subdomain adalah segmen pertama
        $subdomain = $segments[0];

        // Jika bukan domain utama (misal: 'majalengkakab' atau 'localhost' atau 'www')
        if (!in_array($subdomain, ['majalengkakab', 'localhost', 'www', '127'])) {
            $opd = Opd::where('subdomain', $subdomain)->first();
            
            if ($opd) {
                Config::set('app.current_opd', $opd);

                // Isolasi: Jika user sudah login di area admin, pastikan dia hanya bisa akses opd-nya sendiri
                if ($request->user() && $request->is('admin*') && $request->user()->role !== 'superadmin') {
                    if ($request->user()->opd_id !== $opd->id) {
                        abort(403, 'Anda tidak memiliki hak akses ke OPD ini.');
                    }
                }
            } else {
                abort(404, 'OPD tidak ditemukan.');
            }
        }

        return $next($request);
    }
}
