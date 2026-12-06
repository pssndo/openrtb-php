<?php

declare(strict_types=1);

namespace OpenRTB\v3\Impression;

use OpenRTB\Common\Collection;
use OpenRTB\Common\Resources\Deal as CommonDeal;
use OpenRTB\v3\Enums\AuctionType;

class Deal extends CommonDeal
{
    /**
     * @return array<string, class-string|string|float|int|array<string>>
     */
    protected static function getBaseSchema(): array
    {
        return [
            'at' => AuctionType::class,
            'wadomain' => ['string'],
        ];
    }

    public static function getSchema(): array
    {
        $commonSchema = array_diff_key(CommonDeal::getBaseSchema(), array_flip(['wadv']));

        return array_merge($commonSchema, static::getBaseSchema());
    }

    public function setAt(AuctionType $at): static
    {
        return $this->set('at', $at->value);
    }

    public function getAt(): ?AuctionType
    {
        $at = $this->get('at');
        if ($at instanceof AuctionType) {
            return $at;
        }

        return AuctionType::tryFrom($at);
    }

    /** @param Collection<string>|array<string> $wadomain */
    public function setWadomain(Collection|array $wadomain): static
    {
        return $this->set('wadomain', is_array($wadomain) ? $wadomain : $wadomain->toArray());
    }

    /** @return Collection<string>|null */
    public function getWadomain(): ?Collection
    {
        return new Collection($this->get('wadomain') ?? [], 'string');
    }

    /**
     * @deprecated OpenRTB 3.0 names the advertiser domain allowlist wadomain; use setWadomain()
     *
     * @param Collection<string>|array<string> $wadv
     */
    public function setWadv(Collection|array $wadv): static
    {
        return $this->setWadomain($wadv);
    }

    /**
     * @deprecated OpenRTB 3.0 names the advertiser domain allowlist wadomain; use getWadomain()
     *
     * @return Collection<string>|null
     */
    public function getWadv(): ?Collection
    {
        return $this->getWadomain();
    }
}
