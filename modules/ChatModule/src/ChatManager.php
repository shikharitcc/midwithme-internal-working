<?php

/**
 * The MIT License (MIT)
 * Copyright (c) Taylor Otwell
 *
 * Permission is hereby granted, free of charge, to any person obtaining a copy
 * of this software and associated documentation files (the "Software"), to deal
 * in the Software without restriction, including without limitation the rights
 * to use, copy, modify, merge, publish, distribute, sublicense, and/or sell
 * copies of the Software, and to permit persons to whom the Software is
 * furnished to do so, subject to the following conditions:
 *
 * The above copyright notice and this permission notice shall be included in
 * all copies or substantial portions of the Software.
 *
 * THE SOFTWARE IS PROVIDED "AS IS", WITHOUT WARRANTY OF ANY KIND, EXPRESS OR
 * IMPLIED, INCLUDING BUT NOT LIMITED TO THE WARRANTIES OF MERCHANTABILITY,
 * FITNESS FOR A PARTICULAR PURPOSE AND NONINFRINGEMENT. IN NO EVENT SHALL THE
 * AUTHORS OR COPYRIGHT HOLDERS BE LIABLE FOR ANY CLAIM, DAMAGES OR OTHER
 * LIABILITY, WHETHER IN AN ACTION OF CONTRACT, TORT OR OTHERWISE, ARISING FROM,
 * OUT OF OR IN CONNECTION WITH THE SOFTWARE OR THE USE OR OTHER DEALINGS IN
 * THE SOFTWARE.
 */

namespace Appetiser\Chat;

use Ably\AblyRest;
use Exception;
use Illuminate\Container\Container;
use Illuminate\Contracts\Foundation\CachesRoutes;
use Illuminate\Contracts\Routing\BindingRegistrar;
use Illuminate\Contracts\Routing\UrlRoutable;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Reflector;
use Illuminate\Support\Str;
use ReflectionClass;
use ReflectionFunction;
use ReflectionParameter;
use RuntimeException;
use Symfony\Component\HttpKernel\Exception\AccessDeniedHttpException;

class ChatManager
{
    /**
     * The registered channel authenticators.
     */
    protected array $channels = [];

    /**
     * The registered channel options.
     */
    protected array $channelOptions = [];

    /**
     * The binding registrar instance.
     */
    protected ?BindingRegistrar $bindingRegistrar;

    public function __construct(protected AblyRest $ably)
    {
        //
    }

    /**
     * Authenticate the incoming request for a given channel.
     *
     * @throws \Throwable
     */
    public function auth(Request $request): array
    {
        $channelName = $request->get('channel_name');

        if (empty($request->channel_name) || ! $this->retrieveUser($request, $channelName)) {
            throw new AccessDeniedHttpException;
        }

        return $this->verifyUserCanAccessChannel($request, $channelName);
    }

    /**
     * @throws \Ably\Exceptions\AblyException
     * @throws \Throwable
     */
    public function validAuthenticationResponse(Request $request, mixed $result): array
    {
        /** @var ChatOccupant $user */
        $user = $this->retrieveUser($request, $request->get('channel_name'));

        throw_unless(
            is_a($user, ChatOccupant::class, true),
            RuntimeException::class,
            'The authenticated user must implement '.ChatOccupant::class.' interface.'
        );

        $tokenParams = [
            'clientId' => $user->getClientIdentifier(),
            'capability' => [$request->get('channel_name') => ['*']],
        ];

        if (is_array($result)) {
            $tokenParams = array_merge($tokenParams, ['capability' => [$request->get('channel_name') => $result]]);
        }

        return $this->ably->auth->createTokenRequest($tokenParams)->toArray();
    }

    public function broadcast(array $channels, string $event, array $payload = []): void
    {
        foreach ($this->formatChannels($channels) as $channel) {
            $this->ably->channels->get($channel)->publish($event, $payload);
        }
    }

    /**
     * Register a channel authenticator.
     */
    public function channel(string $channel, callable|string $callback, array $options = []): ChatManager
    {
        $this->channels[$channel] = $callback;

        $this->channelOptions[$channel] = $options;

        return $this;
    }

    /**
     * Authenticate the incoming request for a given channel.
     *
     * @throws \Exception
     * @throws \Throwable
     */
    protected function verifyUserCanAccessChannel(Request $request, string $channel): array
    {
        foreach ($this->channels as $pattern => $callback) {
            if (! $this->channelNameMatchesPattern($channel, $pattern)) {
                continue;
            }

            $parameters = $this->extractAuthParameters($pattern, $channel, $callback);

            $handler = $this->normalizeChannelHandlerToCallable($callback);

            if ($result = $handler($this->retrieveUser($request, $channel), ...$parameters)) {
                return $this->validAuthenticationResponse($request, $result);
            }

            break;
        }

        throw new AccessDeniedHttpException;
    }

    /**
     * Extract the parameters from the given pattern and channel.
     *
     * @throws \Exception
     */
    protected function extractAuthParameters(string $pattern, string $channel, callable|string $callback): array
    {
        $callbackParameters = $this->extractParameters($callback);

        return collect($this->extractChannelKeys($pattern, $channel))->reject(function ($value, $key) {
            return is_numeric($key);
        })->map(function ($value, $key) use ($callbackParameters) {
            return $this->resolveBinding($key, $value, $callbackParameters);
        })->values()->all();
    }

    /**
     * Extracts the parameters out of what the user passed to handle the channel authentication.
     *
     * @return \ReflectionParameter[]
     *
     * @throws \Exception
     */
    protected function extractParameters(callable|string $callback): array
    {
        if (is_callable($callback)) {
            return (new ReflectionFunction($callback))->getParameters();
        } elseif (is_string($callback)) {
            return $this->extractParametersFromClass($callback);
        }

        throw new Exception('Given channel handler is an unknown type.');
    }

    /**
     * Extracts the parameters out of a class channel's "join" method.
     *
     * @return \ReflectionParameter[]
     *
     * @throws \ReflectionException
     * @throws \Exception
     */
    protected function extractParametersFromClass(callable|string $callback): array
    {
        $reflection = new ReflectionClass($callback);

        if (! $reflection->hasMethod('join')) {
            throw new Exception('Class based channel must define a "join" method.');
        }

        return $reflection->getMethod('join')->getParameters();
    }

    /**
     * Extract the channel keys from the incoming channel name.
     */
    protected function extractChannelKeys(string $pattern, string $channel): array
    {
        preg_match('/^'.preg_replace('/\{(.*?)\}/', '(?<$1>[^\.]+)', $pattern).'/', $channel, $keys);

        return $keys;
    }

    /**
     * Resolve the given parameter binding.
     */
    protected function resolveBinding(string $key, string $value, array $callbackParameters): mixed
    {
        $newValue = $this->resolveExplicitBindingIfPossible($key, $value);

        if ($newValue === $value) {
            return $this->resolveImplicitBindingIfPossible($key, $value, $callbackParameters);
        }

        return $newValue;
    }

    /**
     * Resolve an explicit parameter binding if applicable.
     */
    protected function resolveExplicitBindingIfPossible(string $key, mixed $value): mixed
    {
        $binder = $this->binder();

        if ($binder && $binder->getBindingCallback($key)) {
            return call_user_func($binder->getBindingCallback($key), $value);
        }

        return $value;
    }

    /**
     * Resolve an implicit parameter binding if applicable.
     *
     * @throws \Symfony\Component\HttpKernel\Exception\AccessDeniedHttpException
     */
    protected function resolveImplicitBindingIfPossible(string $key, mixed $value, array $callbackParameters): mixed
    {
        foreach ($callbackParameters as $parameter) {
            if (! $this->isImplicitlyBindable($key, $parameter)) {
                continue;
            }

            $className = Reflector::getParameterClassName($parameter);

            if (is_null($model = (new $className)->resolveRouteBinding($value))) {
                throw new AccessDeniedHttpException;
            }

            return $model;
        }

        return $value;
    }

    /**
     * Determine if a given key and parameter is implicitly bindable.
     */
    protected function isImplicitlyBindable(string $key, ReflectionParameter $parameter): bool
    {
        return $parameter->getName() === $key &&
            Reflector::isParameterSubclassOf($parameter, UrlRoutable::class);
    }

    /**
     * Format the channel array into an array of strings.
     */
    protected function formatChannels(array $channels): array
    {
        return array_map(function ($channel) {
            return (string) $channel;
        }, $channels);
    }

    /**
     * Get the model binding registrar instance.
     */
    protected function binder(): ?BindingRegistrar
    {
        if (! $this->bindingRegistrar) {
            $this->bindingRegistrar = Container::getInstance()->bound(BindingRegistrar::class)
                ? Container::getInstance()->make(BindingRegistrar::class) : null;
        }

        return $this->bindingRegistrar;
    }

    /**
     * Normalize the given callback into a callable.
     */
    protected function normalizeChannelHandlerToCallable(mixed $callback): callable
    {
        return is_callable($callback) ? $callback : function (...$args) use ($callback) {
            return Container::getInstance()
                ->make($callback)
                ->join(...$args);
        };
    }

    /**
     * Retrieve the authenticated user using the configured guard (if any).
     */
    protected function retrieveUser(Request $request, string $channel): mixed
    {
        $options = $this->retrieveChannelOptions($channel);

        $guards = $options['guards'] ?? null;

        if (is_null($guards)) {
            return $request->user();
        }

        foreach (Arr::wrap($guards) as $guard) {
            if ($user = $request->user($guard)) {
                return $user;
            }
        }
    }

    /**
     * Retrieve options for a certain channel.
     */
    protected function retrieveChannelOptions(string $channel): array
    {
        foreach ($this->channelOptions as $pattern => $options) {
            if (! $this->channelNameMatchesPattern($channel, $pattern)) {
                continue;
            }

            return $options;
        }

        return [];
    }

    /**
     * Check if the channel name from the request matches a pattern from registered channels.
     */
    protected function channelNameMatchesPattern(string $channel, string $pattern): bool
    {
        return Str::is(preg_replace('/\{(.*?)\}/', '*', $pattern), $channel);
    }

    /**
     * Register the routes for handling broadcast authentication and sockets.
     */
    public function routes(?array $attributes = null): void
    {
        $app = app();

        if ($app instanceof CachesRoutes && $app->routesAreCached()) {
            return;
        }

        $attributes = $attributes ?: ['middleware' => ['api']];

        $app['router']->group($attributes, __DIR__.'/../routes/api.php');
    }

    public function userModelClass(): string
    {
        return config('auth.providers.users.model');
    }
}
