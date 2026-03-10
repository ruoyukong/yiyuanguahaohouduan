<?php
namespace app\middleware;

class Cors
{
    public function handle($request, \Closure $next)
    {
        // 允许的来源域，可根据实际情况修改
        $origin = $request->header('origin');
        if ($origin) {
            header('Access-Control-Allow-Origin: ' . $origin);
            header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
            header('Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With');
            header('Access-Control-Allow-Credentials: true');
        }

        // 直接返回 OPTIONS 请求
        if ($request->method() == 'OPTIONS') {
            return response('', 200);
        }

        return $next($request);
    }
}