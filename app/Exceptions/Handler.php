<?php

namespace App\Exceptions;

use Doctrine\ORM\EntityNotFoundException;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Illuminate\Http\Response as IlluminateResponse;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Throwable;

class Handler extends ExceptionHandler
{
    /**
     * A list of the inputs that are never flashed to the session on validation exceptions.
     *
     * @var array<int, string>
     */
    protected $dontFlash = [
        'current_password',
        'password',
        'password_confirmation',
        'currentPassword',
    ];

    /**
     * Render an exception into an HTTP response.
     *
     * @param \Illuminate\Http\Request $request
     * @param \Throwable $exception
     *
     * @return \Symfony\Component\HttpFoundation\Response
     *
     * @throws \Throwable
     */
    public function render($request, Throwable $exception)
    {
        if ($exception instanceof AuthorizationException) {
            return $this->unauthorized($request, $exception);
        } elseif ($exception instanceof EntityNotFoundException) {
            throw new NotFoundHttpException('Entity not found', $exception);
        }

        return parent::render($request, $exception);
    }

    /**
     * Determine if the exception handler response should be JSON.
     * Overridden so API routes always get JSON, even without an Accept header.
     *
     * @param \Illuminate\Http\Request $request
     * @param \Throwable $e
     *
     * @return bool
     */
    protected function shouldReturnJson($request, Throwable $e)
    {
        return $request->is('api', 'api/*') || parent::shouldReturnJson($request, $e);
    }

    /**
     * Convert an unauthorized exception into an unauthorized response.
     *
     * @param \Illuminate\Http\Request $request
     * @param \Illuminate\Auth\Access\AuthorizationException $exception
     *
     * @return \Illuminate\Http\Response|\Illuminate\Http\JsonResponse|\Illuminate\Http\RedirectResponse
     */
    protected function unauthorized($request, AuthorizationException $exception)
    {
        if ($this->shouldReturnJson($request, $exception)) {
            $data = [
                'errors' => [
                    [
                        'status' => IlluminateResponse::HTTP_FORBIDDEN,
                        'title' => 'Unauthorized',
                        'detail' => $exception->getMessage(),
                    ],
                ],
            ];

            return response()->json($data, IlluminateResponse::HTTP_FORBIDDEN);
        }

        flash('Unauthorized')->error();

        return redirect()->route('home');
    }

    /**
     * Convert an authentication exception into a response.
     * Overridden to give JSON API style error.
     *
     * @param \Illuminate\Http\Request  $request
     * @param \Illuminate\Auth\AuthenticationException  $exception
     *
     * @return \Illuminate\Http\Response|\Illuminate\Http\JsonResponse|\Illuminate\Http\RedirectResponse
     */
    protected function unauthenticated($request, AuthenticationException $exception)
    {
        if ($this->shouldReturnJson($request, $exception)) {
            $data = [
                'errors' => [
                    [
                        'status' => IlluminateResponse::HTTP_UNAUTHORIZED,
                        'title' => 'Unauthenticated',
                        'detail' => $exception->getMessage(),
                    ],
                ],
            ];

            return response()->json($data, IlluminateResponse::HTTP_UNAUTHORIZED);
        }

        return redirect()->guest($exception->redirectTo($request) ?? route('login'));
    }
}
