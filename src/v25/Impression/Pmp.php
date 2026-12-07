<?php

declare(strict_types=1);

namespace OpenRTB\v25\Impression;

use OpenRTB\Common\Collection;
use OpenRTB\Common\HasData;
use OpenRTB\Common\Resources\Ext;
use OpenRTB\Interfaces\ObjectInterface;

/**
 * @see https://iabtechlab.com/wp-content/uploads/2016/03/OpenRTB-API-Specification-Version-2-5-FINAL.pdf#page=29
 */
class Pmp implements ObjectInterface
{
    use HasData;

    /**
     * @var array<string, array<class-string>|class-string>
     */
    protected static array $schema = [
        'deals' => [Deal::class],
        'ext' => Ext::class,
    ];

    public static function getSchema(): array
    {
        return static::$schema;
    }

    public function setPrivateAuction(int $private_auction): static
    {
        return $this->set('private_auction', $private_auction);
    }

    public function getPrivateAuction(): ?int
    {
        return $this->get('private_auction');
    }

    /** @param Collection<Deal>|array<Deal> $deals */
    public function setDeals(Collection|array $deals): static
    {
        return $this->set('deals', $deals);
    }

    /** @return Collection<Deal>|null */
    public function getDeals(): ?Collection
    {
        $deals = $this->get('deals');
        if ($deals instanceof Collection) {
            return $deals;
        }
        if (is_array($deals)) {
            return new Collection($deals, Deal::class);
        }

        return null;
    }

    public function setExt(Ext $ext): static
    {
        return $this->set('ext', $ext);
    }

    public function getExt(): ?Ext
    {
        return $this->get('ext');
    }
}
