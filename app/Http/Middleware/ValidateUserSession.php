<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

/**
 * Valida a sessão do usuário autenticado no guard "web".
 *
 * Esboço: a busca no Redis, a busca no banco e a gravação no Redis ainda não
 * estão implementadas. Ao implementar, mover essas operações para um Service
 * com o seu Repository, deixando no middleware apenas o fluxo e as respostas.
 *
 * Fluxo previsto:
 * 1. Sem usuário autenticado na sessão: redireciona para o login.
 * 2. Sessão encontrada no Redis: segue a requisição.
 * 3. Não encontrada no Redis: busca o usuário no banco.
 * 4. Não encontrado no banco: encerra a sessão e volta para o login com o erro.
 * 5. Encontrado no banco: grava a sessão no Redis e segue a requisição.
 */
class ValidateUserSession
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (! Auth::guard('web')->check()) {
            return redirect()->route('login');
        }

        if ($this->hasSessionInRedis($request)) {
            return $next($request);
        }

        if (! $this->userExistsInDatabase($request)) {
            return $this->redirectToLoginWithError($request, __('Usuário não existe.'));
        }

        $this->storeSessionInRedis($request);

        return $next($request);
    }

    /**
     * Esboço: sempre considera que a sessão não está no Redis.
     */
    private function hasSessionInRedis(Request $request): bool
    {
        return false;
    }

    /**
     * Esboço: sempre considera que o usuário existe no banco.
     */
    private function userExistsInDatabase(Request $request): bool
    {
        return true;
    }

    /**
     * Esboço: ainda não grava nada no Redis.
     */
    private function storeSessionInRedis(Request $request): void
    {
        //
    }

    /**
     * Encerra a sessão atual e volta para o login exibindo o erro.
     */
    private function redirectToLoginWithError(Request $request, string $message): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->withErrors(['user' => $message]);
    }
}
