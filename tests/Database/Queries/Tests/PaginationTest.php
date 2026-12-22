<?php

use JiJiHoHoCoCo\IchiORM\Pagination\ArrayPaginate;

class PaginationTest extends DriverTestCase
{
    public function setUp()
    {
        parent::setUp();
        $_SERVER['REQUEST_URI'] = '/test.php';
        $_SERVER['HTTP_HOST'] = 'localhost';
        $_GET = [];
    }

    public function testDatabasePaginationPageOne()
    {
        $result = Blog::orderBy('id', 'ASC')->paginate(2);

        $this->assertIsArray($result);
        $this->assertSame(1, $result['current_page']);
        $this->assertSame(2, $result['per_page']);
        $this->assertSame(2, $result['total']);
        $this->assertSame(1, $result['from']);
        $this->assertSame(2, $result['to']);
        $this->assertCount(2, $result['data']);
        $this->assertSame(1, (int) $result['data'][0]->id);
        $this->assertSame(2, (int) $result['data'][1]->id);
    }

    public function testDatabasePaginationPageTwo()
    {
        $_GET['page'] = 2;
        $result = Blog::orderBy('id', 'ASC')->paginate(2);

        $this->assertSame(2, $result['current_page']);
        $this->assertSame(2, $result['per_page']);
        $this->assertSame(2, $result['total']);
        $this->assertSame(3, $result['from']);
        $this->assertSame(4, $result['to']);
        $this->assertCount(2, $result['data']);
        $this->assertSame(3, (int) $result['data'][0]->id);
        $this->assertSame(4, (int) $result['data'][1]->id);
    }

    public function testDatabasePaginationLastPage()
    {
        $_GET['page'] = 2;

        $result = Blog::orderBy('id', 'ASC')->paginate(3);

        $this->assertSame(2, $result['current_page']);
        $this->assertSame(3, $result['per_page']);
        $this->assertSame(3, $result['total']);
        $this->assertSame(4, $result['from']);
        $this->assertSame(6, $result['to']);
        $this->assertCount(3, $result['data']);

        $this->assertSame(4, (int) $result['data'][0]->id);
        $this->assertSame(5, (int) $result['data'][1]->id);
        $this->assertSame(6, (int) $result['data'][2]->id);
    }

    public function testDatabasePaginationPageBeyondLastPage()
    {
        $_GET['page'] = 13;

        $result = Blog::orderBy('id', 'ASC')->paginate(2);

        $this->assertSame(13, $result['current_page']);
        $this->assertSame(2, $result['per_page']);
        $this->assertSame(0, $result['total']);
        $this->assertNull($result['from']);
        $this->assertNull($result['to']);
        $this->assertSame([], $result['data']);
    }

    public function testDatabasePaginationOutOfBondsPage()
    {
        $_GET['page'] = -1;

        $result = Blog::orderBy('id', 'ASC')->paginate(2);

        $this->assertIsArray($result);
        $this->assertSame(1, $result['current_page']);
        $this->assertSame(2, $result['per_page']);
        $this->assertSame(2, $result['total']);
        $this->assertSame(1, $result['from']);
        $this->assertSame(2, $result['to']);
        $this->assertCount(2, $result['data']);
        $this->assertSame(1, (int) $result['data'][0]->id);
        $this->assertSame(2, (int) $result['data'][1]->id);
    }

    public function testArrayPaginationPageOne()
    {
        $result = (new ArrayPaginate())->paginate(['A', 'B', 'C', 'D', 'E'], 2);

        $this->assertSame(1, $result['current_page']);
        $this->assertSame(2, $result['per_page']);
        $this->assertSame(2, $result['total']);
        $this->assertSame(1, $result['from']);
        $this->assertSame(2, $result['to']);
        $this->assertEquals(['A', 'B'], $result['data']);
    }

    public function testArrayPaginationPageTwo()
    {
        $_GET['page'] = 2;
        $result = (new ArrayPaginate())->paginate(['A', 'B', 'C', 'D', 'E'], 2);

        $this->assertSame(2, $result['current_page']);
        $this->assertSame(2, $result['per_page']);
        $this->assertSame(2, $result['total']);
        $this->assertSame(3, $result['from']);
        $this->assertSame(4, $result['to']);
        $this->assertEquals(['C', 'D'], $result['data']);
    }

    public function testArrayPaginationLastPage()
    {
        $_GET['page'] = 3;
        $result = (new ArrayPaginate())->paginate(['A', 'B', 'C', 'D', 'E'], 2);

        $this->assertSame(3, $result['current_page']);
        $this->assertSame(2, $result['per_page']);
        $this->assertSame(1, $result['total']);
        $this->assertSame(5, $result['from']);
        $this->assertSame(5, $result['to']);
        $this->assertEquals(['E'], $result['data']);
    }

    public function testArrayPaginationPageBeyondLastPage()
    {
        $_GET['page'] = 4;
        $result = (new ArrayPaginate())->paginate(['A', 'B', 'C', 'D', 'E'], 2);

        $this->assertSame(4, $result['current_page']);
        $this->assertSame(2, $result['per_page']);
        $this->assertSame(0, $result['total']);
        $this->assertNull($result['from']);
        $this->assertNull($result['to']);
        $this->assertEquals([], $result['data']);
    }

    public function testArrayPaginationOutOfBondsPage()
    {
        $_GET['page'] = -1;
        $result = (new ArrayPaginate())->paginate(['A', 'B', 'C', 'D', 'E'], 2);

        $this->assertSame(1, $result['current_page']);
        $this->assertSame(2, $result['per_page']);
        $this->assertSame(2, $result['total']);
        $this->assertSame(1, $result['from']);
        $this->assertSame(2, $result['to']);
        $this->assertEquals(['A', 'B'], $result['data']);
    }
}
