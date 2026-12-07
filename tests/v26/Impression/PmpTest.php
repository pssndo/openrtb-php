<?php

declare(strict_types=1);

namespace OpenRTB\Tests\v26\Impression;

use OpenRTB\Common\Collection;
use OpenRTB\Common\Resources\Ext;
use OpenRTB\v26\Impression\Deal;
use OpenRTB\v26\Impression\Pmp;
use OpenRTB\v26\Util\Parser;
use PHPUnit\Framework\TestCase;

class PmpTest extends TestCase
{
    public function testGetSchema(): void
    {
        $schema = Pmp::getSchema();

        $this->assertArrayHasKey('deals', $schema);
        $this->assertEquals([Deal::class], $schema['deals']);
        $this->assertArrayHasKey('ext', $schema);
        $this->assertEquals(Ext::class, $schema['ext']);
    }

    public function testGetDealsReturnsNullWhenNoDealsAreSet(): void
    {
        $this->assertNull((new Pmp())->getDeals());
    }

    public function testDealsHydratedFromJsonAreReturnedAsACollection(): void
    {
        $json = '{"id":"req-1","imp":[{"id":"imp-1","pmp":{"private_auction":1,"deals":[{"id":"deal-1","bidfloor":1.5,"bidfloorcur":"EUR"}]}}]}';

        $deals = (new Parser())->parseBidRequest($json)->getImp()?->offsetGet(0)?->getPmp()?->getDeals();

        $this->assertInstanceOf(Collection::class, $deals);
        $this->assertCount(1, $deals);
        $deal = $deals[0];
        $this->assertInstanceOf(Deal::class, $deal);
        $this->assertSame('deal-1', $deal->getId());
        $this->assertSame(1.5, $deal->getBidfloor());
    }

    public function testDealsSetAsAnArrayAreReturnedAsACollectionOfTheSameDeals(): void
    {
        $deal = (new Deal())->setId('deal-1');

        $deals = (new Pmp())->setDeals([$deal])->getDeals();

        $this->assertInstanceOf(Collection::class, $deals);
        $this->assertSame([$deal], $deals->all());
    }

    public function testDealsSetAsACollectionAreReturnedAsTheSameCollection(): void
    {
        $deals = new Collection([(new Deal())->setId('deal-1')], Deal::class);

        $this->assertSame($deals, (new Pmp())->setDeals($deals)->getDeals());
    }
}
