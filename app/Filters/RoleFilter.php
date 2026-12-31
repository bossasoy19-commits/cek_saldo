<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\HTTP\RedirectResponse;

class RoleFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $currentRole = strtoupper((string) (session()->get('member_role') ?? ''));

        $allowedRoles = array_map(
            static fn ($r) => strtoupper(trim((string) $r)),
            is_array($arguments) ? $arguments : []
        );

        if ($allowedRoles !== [] && !in_array($currentRole, $allowedRoles, true)) {
            $isAjax = ($request instanceof IncomingRequest && $request->isAJAX())
                || strtolower($request->getHeaderLine('X-Requested-With')) === 'xmlhttprequest'
                || $request->getHeaderLine('HX-Request') === 'true';

            $cacheHeaders = 'no-store, no-cache, must-revalidate, max-age=0';

            // if ($isAjax) {
            //     return service('response')
            //         ->setStatusCode(403)
            //         ->setHeader('Cache-Control', $cacheHeaders)
            //         ->setHeader('Pragma', 'no-cache')
            //         ->setHeader('Expires', '0')
            //         ->setJSON([
            //             'status'  => false,
            //             'message' => 'Akses ditolak untuk role Anda.',
            //         ]);
            // }

            if ($isAjax) {
                $html = view('layout_lte/partials/403', [
                    'title'      => 'Akses Ditolak',
                    'data2'      => [],
                    'controller' => 'RoleFilter',
                    'hx_post'    => 'post',
                ]);

                return service('response')
                    ->setStatusCode(403)
                    ->setHeader('Cache-Control', $cacheHeaders)
                    ->setHeader('Pragma', 'no-cache')
                    ->setHeader('Expires', '0')
                    ->setBody($html);
            }

            /** @var RedirectResponse $redirect */
            $redirect = redirect()->to(base_url('403'));

            return $redirect
                ->setStatusCode(302)
                ->setHeader('Cache-Control', $cacheHeaders)
                ->setHeader('Pragma', 'no-cache')
                ->setHeader('Expires', '0');
        }

        return null;
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // Kosongkan jika tidak dipakai
    }
}
