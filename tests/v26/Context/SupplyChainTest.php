<?php

declare(strict_types=1);

namespace OpenRTB\Tests\v26\Context;

use OpenRTB\Common\Collection;
use OpenRTB\Common\Resources\Ext;
use OpenRTB\v26\Context\SupplyChain;
use OpenRTB\v26\Context\SupplyChain\Node as SupplyChainNode;
use OpenRTB\v26\Util\Parser;
use PHPUnit\Framework\TestCase;

/**
 * @covers \OpenRTB\v26\Context\SupplyChain
 */
final class SupplyChainTest extends TestCase
{
    public function testGetSchema(): void
    {
        $schema = SupplyChain::getSchema();

        $this->assertArrayHasKey('complete', $schema);
        $this->assertEquals('int', $schema['complete']);
        $this->assertArrayHasKey('ver', $schema);
        $this->assertEquals('string', $schema['ver']);
        $this->assertArrayHasKey('nodes', $schema);
        $this->assertEquals([SupplyChainNode::class], $schema['nodes']);
        $this->assertArrayHasKey('ext', $schema);
        $this->assertEquals(Ext::class, $schema['ext']);
    }

    public function testSetComplete(): void
    {
        $supplyChain = new SupplyChain();
        $complete = 1;
        $supplyChain->setComplete($complete);
        $this->assertEquals($complete, $supplyChain->getComplete());
    }

    public function testGetComplete(): void
    {
        $supplyChain = new SupplyChain();
        $supplyChain->setComplete(0);
        $this->assertEquals(0, $supplyChain->getComplete());
    }

    public function testSetVer(): void
    {
        $supplyChain = new SupplyChain();
        $ver = '1.0';
        $supplyChain->setVer($ver);
        $this->assertEquals($ver, $supplyChain->getVer());
    }

    public function testGetVer(): void
    {
        $supplyChain = new SupplyChain();
        $supplyChain->setVer('1.1');
        $this->assertEquals('1.1', $supplyChain->getVer());
    }

    public function testSetNodes(): void
    {
        $supplyChain = new SupplyChain();
        $node = new SupplyChainNode();
        $nodes = [$node];
        $supplyChain->setNodes($nodes);
        $this->assertSame($nodes, $supplyChain->getNodes()?->all());
    }

    public function testGetNodes(): void
    {
        $supplyChain = new SupplyChain();
        $node = new SupplyChainNode();
        $supplyChain->setNodes([$node]);
        $this->assertSame([$node], $supplyChain->getNodes()?->all());
    }

    public function testGetNodesReturnsNullWhenNoNodesAreSet(): void
    {
        $this->assertNull((new SupplyChain())->getNodes());
    }

    public function testNodesHydratedFromJsonAreReturnedAsACollection(): void
    {
        $json = '{"id":"req-1","imp":[{"id":"imp-1"}],"source":{"schain":{"complete":1,"ver":"1.0","nodes":[{"asi":"exchange.example","sid":"seller-1","hp":1}]}}}';

        $nodes = (new Parser())->parseBidRequest($json)->getSource()?->getSchain()?->getNodes();

        $this->assertInstanceOf(Collection::class, $nodes);
        $this->assertCount(1, $nodes);
        $node = $nodes[0];
        $this->assertInstanceOf(SupplyChainNode::class, $node);
        $this->assertSame('exchange.example', $node->getAsi());
    }

    public function testNodesSetAsAnArrayAreReturnedAsACollectionOfTheSameNodes(): void
    {
        $node = (new SupplyChainNode())->setAsi('exchange.example');

        $nodes = (new SupplyChain())->setNodes([$node])->getNodes();

        $this->assertInstanceOf(Collection::class, $nodes);
        $this->assertSame([$node], $nodes->all());
    }

    public function testNodesSetAsACollectionAreReturnedAsTheSameCollection(): void
    {
        $nodes = new Collection([(new SupplyChainNode())->setAsi('exchange.example')], SupplyChainNode::class);

        $this->assertSame($nodes, (new SupplyChain())->setNodes($nodes)->getNodes());
    }

    public function testSetExt(): void
    {
        $supplyChain = new SupplyChain();
        $ext = new Ext();
        $supplyChain->setExt($ext);
        $this->assertSame($ext, $supplyChain->getExt());
    }

    public function testGetExt(): void
    {
        $supplyChain = new SupplyChain();
        $ext = new Ext();
        $supplyChain->setExt($ext);
        $this->assertSame($ext, $supplyChain->getExt());
    }
}
