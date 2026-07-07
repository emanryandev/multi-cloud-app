<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SecurityHeaders
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        // إجبار السيرفر على مسح الهيدر اللي بيفضح لغة الـ PHP
        header_remove('X-Powered-By');
        if (method_exists($response->headers, 'remove')) {
            $response->headers->remove('X-Powered-By');
        }

        // إضافة الهيدرز المطلوبة بتحديثات ZAP الجديدة
        $response->headers->set('X-Frame-Options', 'SAMEORIGIN');
        $response->headers->set('X-Content-Type-Options', 'nosniff');

        // استثناء صفحات توثيق Swagger من الـ CSP الصارمة
        // لأن Swagger UI بيحتاج inline scripts/styles عشان يشتغل
        if ($request->is('api/documentation') || $request->is('docs*')) {
            $response->headers->set(
                'Content-Security-Policy',
                "default-src 'self'; script-src 'self' 'unsafe-inline'; style-src 'self' 'unsafe-inline'; img-src 'self' data:; frame-ancestors 'self'; form-action 'self'"
            );

            return $response;
        }

        // تحديث سياسة الحماية عشان تشمل الإعدادات اللي الأداة طلبتها
        $response->headers->set('Content-Security-Policy', "default-src 'self'; frame-ancestors 'self'; form-action 'self'");

        return $response;
    }
}
