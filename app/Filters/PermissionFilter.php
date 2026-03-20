<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class PermissionFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        helper('auth');

        if (! is_logged_in()) {
            $next = $request->getUri()->getPath();
            if ($next === '') {
                $next = '/';
            }

            return redirect()->to('/login?next=' . urlencode($next));
        }

        $permission = $arguments[0] ?? null;
        if (! $permission) {
            return null;
        }

        if (! has_permission($permission)) {
            $message = 'No tienes permisos para realizar esta acción.';
            session()->setFlashdata('permission_message', $message);
            return service('response')
                ->setStatusCode(403)
                ->setBody(view('errors/forbidden', ['message' => $message]));
        }

        return null;
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        return null;
    }
}
