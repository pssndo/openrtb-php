<?php

declare(strict_types=1);

namespace OpenRTB\Tests\v26\Impression;

use OpenRTB\Common\Collection;
use OpenRTB\Common\Resources\Ext;
use OpenRTB\v26\BidRequest;
use OpenRTB\v26\Impression\Deal;
use OpenRTB\v26\Impression\Imp;
use OpenRTB\v26\Impression\Pmp;
use OpenRTB\v26\Util\Parser;
use PHPUnit\Framework\TestCase;

/**
 * @covers \OpenRTB\v26\Impression\Deal
 */
final class DealTest extends TestCase
{
    public function testGetSchema(): void
    {
        $schema = Deal::getSchema();

        $this->assertArrayHasKey('id', $schema);
        $this->assertEquals('string', $schema['id']);
        $this->assertArrayHasKey('bidfloor', $schema);
        $this->assertEquals('float', $schema['bidfloor']);
        $this->assertArrayHasKey('bidfloorcur', $schema);
        $this->assertEquals('string', $schema['bidfloorcur']);
        $this->assertArrayNotHasKey('flr', $schema);
        $this->assertArrayNotHasKey('flrcur', $schema);
        $this->assertArrayHasKey('at', $schema);
        $this->assertEquals('int', $schema['at']);
        $this->assertArrayHasKey('wseat', $schema);
        $this->assertEquals(['string'], $schema['wseat']);
        $this->assertArrayHasKey('wadomain', $schema);
        $this->assertEquals(['string'], $schema['wadomain']);
        $this->assertArrayNotHasKey('wadv', $schema);
        $this->assertArrayHasKey('ext', $schema);
        $this->assertEquals(Ext::class, $schema['ext']);
    }

    public function testSetId(): void
    {
        $deal = new Deal();
        $id = 'deal123';
        $deal->setId($id);
        $this->assertEquals($id, $deal->getId());
    }

    public function testGetId(): void
    {
        $deal = new Deal();
        $deal->setId('test_id');
        $this->assertEquals('test_id', $deal->getId());
    }

    public function testSetBidfloor(): void
    {
        $deal = new Deal();
        $bidfloor = 1.23;
        $deal->setBidfloor($bidfloor);
        $this->assertEquals($bidfloor, $deal->getBidfloor());
    }

    public function testGetBidfloor(): void
    {
        $deal = new Deal();
        $deal->setBidfloor(4.56);
        $this->assertEquals(4.56, $deal->getBidfloor());
    }

    public function testSerialisesTheFloorAsBidfloorAndBidfloorcur(): void
    {
        $deal = (new Deal())
            ->setId('deal-1')
            ->setBidfloor(1.5)
            ->setBidfloorcur('EUR');

        $this->assertSame(['id' => 'deal-1', 'bidfloor' => 1.5, 'bidfloorcur' => 'EUR'], $deal->toArray());
        $this->assertSame('{"id":"deal-1","bidfloor":1.5,"bidfloorcur":"EUR"}', $deal->toJson());
    }

    public function testDealInsideABidRequestIsSentWithBidfloorAndBidfloorcur(): void
    {
        $deal = (new Deal())->setId('deal-1')->setBidfloor(2.25)->setBidfloorcur('DKK');
        $imp = (new Imp())->setId('imp-1')->setPmp((new Pmp())->setPrivateAuction(1)->setDeals([$deal]));
        $request = (new BidRequest())->setId('req-1')->addImp($imp);

        $this->assertSame(
            '{"id":"req-1","imp":[{"id":"imp-1","pmp":{"private_auction":1,"deals":[{"id":"deal-1","bidfloor":2.25,"bidfloorcur":"DKK"}]}}]}',
            $request->toJson()
        );
    }

    public function testHydratedFromJsonReadsBidfloorAndBidfloorcur(): void
    {
        $deal = (new Parser())->hydrate(['id' => 'deal-1', 'bidfloor' => 1.5, 'bidfloorcur' => 'EUR'], Deal::class);

        $this->assertSame(1.5, $deal->getBidfloor());
        $this->assertSame('EUR', $deal->getBidfloorcur());
    }

    public function testSetFlrAndSetFlrcurWriteBidfloorAndBidfloorcur(): void
    {
        $deal = (new Deal())->setId('deal-1')->setFlr(1.5)->setFlrcur('EUR');

        $this->assertSame(['id' => 'deal-1', 'bidfloor' => 1.5, 'bidfloorcur' => 'EUR'], $deal->toArray());
        $this->assertSame(1.5, $deal->getBidfloor());
        $this->assertSame('EUR', $deal->getBidfloorcur());
    }

    public function testGetFlrAndGetFlrcurReadBidfloorAndBidfloorcur(): void
    {
        $deal = (new Parser())->hydrate(['id' => 'deal-1', 'bidfloor' => 2.25, 'bidfloorcur' => 'DKK'], Deal::class);

        $this->assertSame(2.25, $deal->getFlr());
        $this->assertSame('DKK', $deal->getFlrcur());
    }

    public function testSerialisesTheAdvertiserDomainsAsWadomain(): void
    {
        $deal = (new Deal())->setId('deal-1')->setWadomain(['advertiser.com']);

        $this->assertSame(['id' => 'deal-1', 'wadomain' => ['advertiser.com']], $deal->toArray());
        $this->assertSame(['advertiser.com'], $deal->getWadomain()?->toArray());
    }

    public function testSetWadomainAcceptsACollection(): void
    {
        $deal = (new Deal())->setWadomain(new Collection(['advertiser.com', 'other.com'], 'string'));

        $this->assertSame(['wadomain' => ['advertiser.com', 'other.com']], $deal->toArray());
    }

    public function testHydratedFromJsonReadsWadomain(): void
    {
        $deal = (new Parser())->hydrate(['id' => 'deal-1', 'wadomain' => ['advertiser.com']], Deal::class);

        $this->assertSame(['advertiser.com'], $deal->getWadomain()?->toArray());
    }

    public function testSetWadvAndGetWadvAreAliasesOfWadomain(): void
    {
        $deal = (new Deal())->setId('deal-1')->setWadv(['advertiser.com']);

        $this->assertSame(['id' => 'deal-1', 'wadomain' => ['advertiser.com']], $deal->toArray());
        $this->assertSame(['advertiser.com'], $deal->getWadv()?->toArray());
    }

    public function testSetBidfloorcur(): void
    {
        $deal = new Deal();
        $bidfloorcur = 'USD';
        $deal->setBidfloorcur($bidfloorcur);
        $this->assertEquals($bidfloorcur, $deal->getBidfloorcur());
    }

    public function testGetBidfloorcur(): void
    {
        $deal = new Deal();
        $deal->setBidfloorcur('EUR');
        $this->assertEquals('EUR', $deal->getBidfloorcur());
    }

    public function testSetAt(): void
    {
        $deal = new Deal();
        $at = 1;
        $deal->setAt($at);
        $at = $deal->getAt();
        $this->assertNotNull($at);
        $this->assertEquals(1, $at->value);
    }

    public function testGetAt(): void
    {
        $deal = new Deal();
        $deal->setAt(2);
        $at = $deal->getAt();
        $this->assertNotNull($at);
        $this->assertEquals(2, $at->value);
    }

    public function testSetWseat(): void
    {
        $deal = new Deal();
        $wseat = ['seat1', 'seat2'];
        $deal->setWseat($wseat);
        $this->assertEquals($wseat, $deal->getWseat()?->toArray());
    }

    public function testGetWseat(): void
    {
        $deal = new Deal();
        $deal->setWseat(['seat3']);
        $this->assertEquals(['seat3'], $deal->getWseat()?->toArray());
    }

    public function testSetWadv(): void
    {
        $deal = new Deal();
        $wadv = ['adv1', 'adv2'];
        $deal->setWadv($wadv);
        $this->assertEquals($wadv, $deal->getWadv()?->toArray());
    }

    public function testGetWadv(): void
    {
        $deal = new Deal();
        $deal->setWadv(['adv3']);
        $this->assertEquals(['adv3'], $deal->getWadv()?->toArray());
    }

    public function testSetExt(): void
    {
        $deal = new Deal();
        $ext = new Ext();
        $deal->setExt($ext);
        $this->assertSame($ext, $deal->getExt());
    }

    public function testGetExt(): void
    {
        $deal = new Deal();
        $ext = new Ext();
        $deal->setExt($ext);
        $this->assertSame($ext, $deal->getExt());
    }
}
