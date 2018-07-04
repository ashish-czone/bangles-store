<?php

namespace Czone\Core\Api\Exceptions;


use Exception;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Illuminate\Http\Exception\HttpResponseException;
use Illuminate\Validation\ValidationException;
use Psr\Log\LoggerInterface;
use Redirect;

class Handler extends ExceptionHandler
{
    /**
     * A list of the exception types that should not be reported.
     *
     * @var array
     */
    protected $dontReport = [
        \Illuminate\Auth\AuthenticationException::class,
        \Illuminate\Auth\Access\AuthorizationException::class,
        \Symfony\Component\HttpKernel\Exception\HttpException::class,
        \Illuminate\Database\Eloquent\ModelNotFoundException::class,
        \Illuminate\Session\TokenMismatchException::class,
        \Illuminate\Validation\ValidationException::class,
    ];

    /**
     * Report or log an exception.
     *
     * This is a great spot to send exceptions to Sentry, Bugsnag, etc.
     *
     * @param  \Exception  $exception
     * @return void
     */
    public function report(Exception $exception)
    {
        if(method_exists($exception, 'report')){
            if($exception->report()){
                try {
                    $logger = $this->container->make(LoggerInterface::class);
                } catch (Exception $ex) {
                    throw $exception; // throw the original exception
                }

                $logger->error($exception);
            }
            return;
        }
        parent::report($exception);
    }

    /**
     * Render an exception into an HTTP response.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Exception  $exception
     * @return \Illuminate\Http\Response
     */
    public function render($request, Exception $exception)
    {

        // If the request wants JSON (AJAX doesn't always want JSON)
        if ($request->wantsJson() && ( ! $exception instanceof HttpResponseException ) && ( ! $exception instanceof AuthenticationException ) && ( ! $exception instanceof ValidationException ))
        {
            // Define the response
            /*$response = [
                'errors' => 'Sorry, something went wrong.'
            ];*/

            // If the app is in debug mode
            if (config('app.debug'))
            {
                // Add the exception class name, message and stack trace to response
                $response['exception'] = get_class($exception); // Reflection might be better here
                $response['error'] = $exception->getMessage();
                $response['trace'] = $exception->getTrace();
            }

            // Default response of 400
            $status = 400;

            /*if($exception instanceof AuthorizationException){
                $response['error'] = "Access denied. <a href='".route('subscriptions.createorrenew')."'>SUBSCRIBE NOW</a> to gain access.";
            }*/
            // If this exception is an instance of HttpException
            if ($this->isHttpException($exception))
            {
                // Grab the HTTP status code from the Exception
                $status = $exception->getStatusCode();
            }

            // Return a JSON response with the response array and status code
            return response()->json($response, $status);
        }

	        return parent::render($request, $exception);
    }

    /**
     * Convert an authentication exception into an unauthenticated response.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Illuminate\Auth\AuthenticationException  $exception
     * @return \Illuminate\Http\Response
     */
    protected function unauthenticated($request, AuthenticationException $exception)
    {
        if ($request->expectsJson()) {
            return response()->json(['error' => 'Unauthenticated, Please login.', 'redirect_url' => route('customer.login')], 401);
        }

        return redirect()->guest('login');
    }
}
