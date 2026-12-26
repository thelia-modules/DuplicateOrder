<?php

namespace DuplicateOrder\Event;

use Symfony\Contracts\EventDispatcher\Event;
use Thelia\Model\Product;

final class RenewableProductEvent extends Event
{
    public const NAME = 'duplicate_order.renewable_product';

    private bool $renewable;

    public function __construct(
        public readonly Product $product,
    ) {
        $this->renewable = (bool) $product->getVisible();
    }

    public function isRenewable(): bool
    {
        return $this->renewable;
    }

    public function setRenewable(bool $renewable): void
    {
        $this->renewable = $renewable;
    }
}
