<?php

declare(strict_types=1);

namespace OpenRTB\Tests\v26;

use OpenRTB\Common\Collection;
use OpenRTB\Common\Resources\Ext;
use OpenRTB\v26\Impression\Audio;
use OpenRTB\v26\Impression\Banner;
use OpenRTB\v26\Impression\Deal;
use OpenRTB\v26\Impression\Format;
use OpenRTB\v26\Impression\Imp;
use OpenRTB\v26\Impression\Metric;
use OpenRTB\v26\Impression\Native;
use OpenRTB\v26\Impression\Pmp;
use OpenRTB\v26\Impression\Video;
use OpenRTB\v26\Util\Parser;
use PHPUnit\Framework\TestCase;

/**
 * @covers \OpenRTB\v26\Impression\Audio
 * @covers \OpenRTB\v26\Impression\Banner
 * @covers \OpenRTB\v26\Impression\Deal
 * @covers \OpenRTB\v26\Impression\Format
 * @covers \OpenRTB\v26\Impression\Imp
 * @covers \OpenRTB\v26\Impression\Metric
 * @covers \OpenRTB\v26\Impression\Native
 * @covers \OpenRTB\v26\Impression\Pmp
 * @covers \OpenRTB\v26\Impression\Video
 */
class ImpressionObjectsTest extends TestCase
{
    public function testImpObject(): void
    {
        $banner = new Banner();
        $video = new Video();
        $audio = new Audio();
        $native = new Native();
        $pmp = new Pmp();
        $metric = new Metric();
        $ext = new Ext();

        $imp = (new Imp())
            ->setId('imp-1')
            ->setMetric([$metric])
            ->setBanner($banner)
            ->setVideo($video)
            ->setAudio($audio)
            ->setNative($native)
            ->setPmp($pmp)
            ->setDisplaymanager('MySDK')
            ->setDisplaymanagerver('1.2.3')
            ->setTagid('tag-123')
            ->setBidfloor(1.50)
            ->setBidfloorcur('USD')
            ->setInstl(1)
            ->setClickbrowser(1)
            ->setSecure(1)
            ->setIframebuster(['buster1.js', 'buster2.js'])
            ->setRwdd(0)
            ->setSsai(1)
            ->setExp(30)
            ->setDt(1234567890.5)
            ->setExt($ext);

        $this->assertEquals('imp-1', $imp->getId());
        $this->assertSame([$metric], $imp->getMetric()?->all());
        $this->assertSame($banner, $imp->getBanner());
        $this->assertSame($video, $imp->getVideo());
        $this->assertSame($audio, $imp->getAudio());
        $this->assertSame($native, $imp->getNative());
        $this->assertSame($pmp, $imp->getPmp());
        $this->assertEquals('MySDK', $imp->getDisplaymanager());
        $this->assertEquals('1.2.3', $imp->getDisplaymanagerver());
        $this->assertEquals('tag-123', $imp->getTagid());
        $this->assertEquals(1.50, $imp->getBidfloor());
        $this->assertEquals('USD', $imp->getBidfloorcur());
        $this->assertEquals(1, $imp->getInstl());
        $this->assertEquals(1, $imp->getClickbrowser());
        $this->assertEquals(1, $imp->getSecure());
        $this->assertEquals(['buster1.js', 'buster2.js'], $imp->getIframebuster());
        $this->assertEquals(0, $imp->getRwdd());
        $this->assertEquals(1, $imp->getSsai());
        $this->assertEquals(30, $imp->getExp());
        $this->assertEquals(1234567890.5, $imp->getDt());
        $this->assertSame($ext, $imp->getExt());
    }

    public function testImpGetMetricReturnsNullWhenNoMetricIsSet(): void
    {
        $this->assertNull((new Imp())->getMetric());
    }

    public function testImpMetricHydratedFromJsonIsReturnedAsACollection(): void
    {
        $json = '{"id":"req-1","imp":[{"id":"imp-1","metric":[{"type":"viewability","value":0.5}]}]}';

        $metrics = (new Parser())->parseBidRequest($json)->getImp()?->offsetGet(0)?->getMetric();

        $this->assertInstanceOf(Collection::class, $metrics);
        $this->assertCount(1, $metrics);
        $metric = $metrics[0];
        $this->assertInstanceOf(Metric::class, $metric);
        $this->assertSame('viewability', $metric->getType());
    }

    public function testImpMetricSetAsAnArrayIsReturnedAsACollectionOfTheSameMetrics(): void
    {
        $metric = (new Metric())->setType('viewability');

        $metrics = (new Imp())->setMetric([$metric])->getMetric();

        $this->assertInstanceOf(Collection::class, $metrics);
        $this->assertSame([$metric], $metrics->all());
    }

    public function testImpMetricSetAsACollectionIsReturnedAsTheSameCollection(): void
    {
        $metrics = new Collection([(new Metric())->setType('viewability')], Metric::class);

        $this->assertSame($metrics, (new Imp())->setMetric($metrics)->getMetric());
    }

    public function testAudioObject(): void
    {
        $ext = new Ext();
        $audio = (new Audio())
            ->setMimes(['audio/mp4'])
            ->setMinduration(5)
            ->setMaxduration(30)
            ->setProtocols([1, 2])
            ->setMaxseq(2)
            ->setApi([3, 5])
            ->setExt($ext);

        $this->assertEquals(['audio/mp4'], $audio->getMimes());
        $this->assertEquals(5, $audio->getMinduration());
        $this->assertEquals(30, $audio->getMaxduration());
        $this->assertEquals([1, 2], $audio->getProtocols());
        $this->assertEquals(2, $audio->getMaxseq());
        $this->assertEquals([3, 5], $audio->getApi());
        $this->assertSame($ext, $audio->getExt());
    }

    public function testAudioSchema(): void
    {
        $schema = Audio::getSchema();
        // @phpstan-ignore-next-line - Testing return type
        $this->assertIsArray($schema);
        $this->assertArrayHasKey('ext', $schema);
    }

    public function testBannerObject(): void
    {
        $format = new Format();
        $ext = new Ext();
        $banner = (new Banner())
            ->setFormat([$format])
            ->setW(300)
            ->setH(250)
            ->setPos(1)
            ->setMimes(['image/jpeg', 'image/png'])
            ->setTopframe(1)
            ->setExpdir([1, 2, 3])
            ->setApi([3])
            ->setVcm(1)
            ->setExt($ext);

        $this->assertSame([$format], $banner->getFormat()?->all());
        $this->assertEquals(300, $banner->getW());
        $this->assertEquals(250, $banner->getH());
        $this->assertEquals(1, $banner->getPos());
        $this->assertEquals(['image/jpeg', 'image/png'], $banner->getMimes());
        $this->assertEquals(1, $banner->getTopframe());
        $this->assertEquals([1, 2, 3], $banner->getExpdir());
        $this->assertEquals([3], $banner->getApi());
        $this->assertEquals(1, $banner->getVcm());
        $this->assertSame($ext, $banner->getExt());
    }

    public function testDealObject(): void
    {
        $ext = new Ext();
        $deal = (new Deal())
            ->setId('deal-1')
            ->setBidfloor(1.5)
            ->setBidfloorcur('USD')
            ->setAt(2)
            ->setWseat(['seat-1'])
            ->setExt($ext);

        $this->assertEquals('deal-1', $deal->getId());
        $this->assertEquals(1.5, $deal->getBidfloor());
        $this->assertEquals('USD', $deal->getBidfloorcur());
        $at = $deal->getAt();
        $this->assertNotNull($at);
        $this->assertEquals(2, $at->value);
        $wseat = $deal->getWseat();
        $this->assertNotNull($wseat);
        $this->assertEquals(['seat-1'], $wseat->toArray());
        $this->assertSame($ext, $deal->getExt());
    }

    public function testDealSchema(): void
    {
        $schema = Deal::getSchema();
        // @phpstan-ignore-next-line - Testing return type
        $this->assertIsArray($schema);
        $this->assertArrayHasKey('ext', $schema);
    }

    public function testDealGetAtWithEnumInstance(): void
    {
        $deal = new Deal();
        $deal->set('at', \OpenRTB\v26\Enums\AuctionType::SECOND_PRICE_PLUS);

        $at = $deal->getAt();
        $this->assertNotNull($at);
        $this->assertInstanceOf(\OpenRTB\v26\Enums\AuctionType::class, $at);
        $this->assertEquals(\OpenRTB\v26\Enums\AuctionType::SECOND_PRICE_PLUS, $at);
    }

    public function testDealGetAtWithInvalidValue(): void
    {
        $deal = new Deal();
        $deal->set('at', 999); // Invalid auction type value

        $at = $deal->getAt();
        $this->assertNull($at); // tryFrom should return null for invalid value
    }

    public function testDealGetAtWithNull(): void
    {
        $deal = new Deal();
        // Don't set 'at' at all

        $at = $deal->getAt();
        $this->assertNull($at);
    }

    public function testFormatObject(): void
    {
        $format = (new Format())->setW(300)->setH(250);
        $this->assertEquals(300, $format->getW());
        $this->assertEquals(250, $format->getH());

        $schema = Format::getSchema();
        // @phpstan-ignore-next-line - Testing return type
        $this->assertIsArray($schema);
        $this->assertArrayHasKey('w', $schema);
        $this->assertArrayHasKey('h', $schema);
    }

    public function testMetricObject(): void
    {
        $ext = new Ext();
        $metric = (new Metric())
            ->setType('viewability')
            ->setValue(0.8)
            ->setVendor('MOAT')
            ->setExt($ext);

        $this->assertEquals('viewability', $metric->getType());
        $this->assertEquals(0.8, $metric->getValue());
        $this->assertEquals('MOAT', $metric->getVendor());
        $this->assertSame($ext, $metric->getExt());
    }

    public function testNativeObject(): void
    {
        $ext = new Ext();
        $native = (new Native())
            ->setRequest('native-request-string')
            ->setVer('1.2')
            ->setApi([3, 5])
            ->setBattr([1, 2])
            ->setExt($ext);

        $this->assertEquals('native-request-string', $native->getRequest());
        $this->assertEquals('1.2', $native->getVer());
        $this->assertEquals([3, 5], $native->getApi());
        $this->assertEquals([1, 2], $native->getBattr());
        $this->assertSame($ext, $native->getExt());
    }

    public function testNativeSchema(): void
    {
        $schema = Native::getSchema();
        // @phpstan-ignore-next-line - Testing return type
        $this->assertIsArray($schema);
        $this->assertArrayHasKey('ext', $schema);
    }

    public function testPmpObject(): void
    {
        $deal = new Deal();
        $ext = new Ext();
        $pmp = (new Pmp())
            ->setPrivateAuction(1)
            ->setDeals([$deal])
            ->setExt($ext);

        $this->assertEquals(1, $pmp->getPrivateAuction());
        $this->assertSame([$deal], $pmp->getDeals()?->all());
        $this->assertSame($ext, $pmp->getExt());
    }

    public function testVideoObject(): void
    {
        $ext = new Ext();
        $video = (new Video())
            ->setMimes(['video/mp4'])
            ->setMinduration(5)
            ->setMaxduration(30)
            ->setProtocols([2, 3])
            ->setW(1920)
            ->setH(1080)
            ->setLinearity(1)
            ->setPlacement(1)
            ->setStartdelay(0)
            ->setSkip(1)
            ->setSkipmin(5)
            ->setSkipafter(15)
            ->setPos(1)
            ->setApi([3, 5])
            ->setExt($ext);

        $this->assertEquals(['video/mp4'], $video->getMimes());
        $this->assertEquals(5, $video->getMinduration());
        $this->assertEquals(30, $video->getMaxduration());
        $this->assertEquals([2, 3], $video->getProtocols());
        $this->assertEquals(1920, $video->getW());
        $this->assertEquals(1080, $video->getH());
        $this->assertEquals(1, $video->getLinearity());
        $this->assertEquals(1, $video->getPlacement());
        $this->assertEquals(0, $video->getStartdelay());
        $this->assertEquals(1, $video->getSkip());
        $this->assertEquals(5, $video->getSkipmin());
        $this->assertEquals(15, $video->getSkipafter());
        $this->assertEquals(1, $video->getPos());
        $this->assertEquals([3, 5], $video->getApi());
        $this->assertSame($ext, $video->getExt());
    }

    public function testVideoSchema(): void
    {
        $schema = Video::getSchema();
        // @phpstan-ignore-next-line - Testing return type
        $this->assertIsArray($schema);
        $this->assertArrayHasKey('ext', $schema);
    }
}
