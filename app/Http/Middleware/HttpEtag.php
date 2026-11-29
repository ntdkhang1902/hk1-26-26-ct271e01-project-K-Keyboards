<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * HTTP Caching: gan ETag cho response GET thanh cong va tra 304 Not Modified
 * khi trinh duyet gui If-None-Match trung khop (tiet kiem bang thong).
 */
class HttpEtag
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        if (! $request->isMethodCacheable() || $response->getStatusCode() !== 200 || ! $response->getContent()) {
            return $response;
        }

        // Noi dung trang da bao gom token CSRF va trang thai dang nhap -> ETag rieng theo phien
        $response->setEtag(md5($response->getContent()), true);
        $response->headers->addCacheControlDirective('private');
        $response->headers->addCacheControlDirective('no-cache'); // luon xac thuc lai voi may chu
        $response->headers->removeCacheControlDirective('no-store');

        $response->isNotModified($request); // tu chuyen thanh 304 va xoa body neu khop

        return $response;
    }
}
