<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Все ответы API — в формате JSON (в том числе ошибки 401/404/422).
 * Кириллица и ссылки выводятся без экранирования, дробные числа — с дробной частью (4.0).
 */
class ForceJsonResponse
{
    public function handle(Request $request, Closure $next): Response
    {
        $request->headers->set('Accept', 'application/json');

        $response = $next($request);

        if ($response instanceof JsonResponse) {
            // Перекодируем из исходных данных, чтобы 4.0 не превратилось в 4
            $original = $response->getOriginalContent();
            $response->setEncodingOptions(
                JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRESERVE_ZERO_FRACTION
            );
            if ($original !== null) {
                $response->setData($original);
            }
        }

        return $response;
    }
}
