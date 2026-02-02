<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Enum\ProviderApprovalStatusEnum;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\HttpException;

class IsApprovedProvider
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {     
        $provider = $request->user();
     
        if ($provider->providerDetails->status != ProviderApprovalStatusEnum::ACCEPTED) {
            throw new HttpException(
                416, 
                __('Provider Not approved Yet'), 
                null, 
                [],   
                0     
            );
        }
        return $next($request);
    }
}
