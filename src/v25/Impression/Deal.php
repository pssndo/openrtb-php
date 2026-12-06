<?php

declare(strict_types=1);

namespace OpenRTB\v25\Impression;

use OpenRTB\Common\Resources\Deal as CommonDeal;
use OpenRTB\Common\Resources\Ext;
use OpenRTB\v25\Enums\AuctionType;

/**
 * @see https://iabtechlab.com/wp-content/uploads/2016/03/OpenRTB-API-Specification-Version-2-5-FINAL.pdf#page=30
 */
class Deal extends CommonDeal
{
    /**
     * @return array<string, class-string|int|string>
     */
    protected static function getBaseSchema(): array
    {
        return [
            'bidfloor' => 'float',
            'bidfloorcur' => 'string',
            'at' => 'int',
            'ext' => Ext::class,
        ];
    }

    public static function getSchema(): array
    {
        $commonSchema = array_diff_key(CommonDeal::getBaseSchema(), array_flip(['flr', 'flrcur']));

        return array_merge($commonSchema, static::getBaseSchema());
    }

    public function setBidfloor(float $bidfloor): static
    {
        return $this->set('bidfloor', $bidfloor);
    }

    public function getBidfloor(): ?float
    {
        return $this->get('bidfloor');
    }

    public function setBidfloorcur(string $bidfloorcur): static
    {
        return $this->set('bidfloorcur', $bidfloorcur);
    }

    public function getBidfloorcur(): ?string
    {
        return $this->get('bidfloorcur');
    }

    /**
     * @deprecated OpenRTB 2.x names the deal floor bidfloor; use setBidfloor()
     */
    public function setFlr(float $flr): static
    {
        return $this->setBidfloor($flr);
    }

    /**
     * @deprecated OpenRTB 2.x names the deal floor bidfloor; use getBidfloor()
     */
    public function getFlr(): ?float
    {
        return $this->getBidfloor();
    }

    /**
     * @deprecated OpenRTB 2.x names the deal floor currency bidfloorcur; use setBidfloorcur()
     */
    public function setFlrcur(string $flrcur): static
    {
        return $this->setBidfloorcur($flrcur);
    }

    /**
     * @deprecated OpenRTB 2.x names the deal floor currency bidfloorcur; use getBidfloorcur()
     */
    public function getFlrcur(): ?string
    {
        return $this->getBidfloorcur();
    }

    public function setAt(int $at): static
    {
        return $this->set('at', $at);
    }

    public function getAt(): ?AuctionType
    {
        $at = $this->get('at');
        if ($at instanceof AuctionType) {
            return $at;
        }

        if (null === $at) {
            return null;
        }

        return AuctionType::tryFrom($at);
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
