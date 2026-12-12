<?php

/**
 * Spiral Framework.
 *
 * @license   MIT
 * @author    Anton Titov (Wolfy-J)
 */

declare(strict_types=1);

namespace App\Service\Pagination;

use Psr\Http\Message\ServerRequestInterface;
use Spiral\Core\Attribute\Proxy;
use Spiral\Core\FactoryInterface;

/**
 * Pagination factory bind to active request scope in order to select page number.
 */
final class PaginationFactory implements PaginationProviderInterface
{
    /**
     * Proxy resolves the request from the active http-request scope on each call.
     *
     * @psalm-suppress InternalClass
     */
    public function __construct(
        #[Proxy] private readonly ServerRequestInterface $request,
        private readonly FactoryInterface $factory,
    ) {
    }

    /**
     * {@inheritdoc}
     *
     * @param string $parameter
     * @param int $limit
     * @return \App\Service\Pagination\PaginatorInterface
     */
    #[\Override]
    public function createPaginator(string $parameter = 'page', int $limit = 25): PaginatorInterface
    {
        /**
         * @var array $query
         */
        $query = $this->request->getQueryParams();

        // Getting page number
        $page = 0;
        if (!empty($query[$parameter]) && is_scalar($query[$parameter])) {
            $page = (int) $query[$parameter];
        }

        $paginator = $this->factory->make(Paginator::class, compact('limit', 'parameter'));

        if (! $paginator instanceof Paginator) {
            throw new \RuntimeException('Unable to resolve paginator');
        }

        return $paginator->withPage($page);
    }
}
