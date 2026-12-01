<?php

declare(strict_types=1);

namespace Tests\Feature\Service\Statistics;

use App\Service\Filter\FilterType;
use App\Service\Statistics\Group;
use Tests\TestCase;

class GroupTest extends TestCase
{
    public function testCreateRangeWithInvalidDataThrownException(): void
    {
        $date = $this->getMockBuilder(\DateTimeImmutable::class)->onlyMethods(['format'])->getMock();

        $date->expects($this->once())->method('format')->willReturn('wrong date');

        $this->expectException(\RuntimeException::class);

        Group::ByMonth->createRangeDateByDateAndFilterType($date, FilterType::ByDateFrom);
    }

    public function countBucketsDataProvider(): array
    {
        return [
            [Group::ByDay, '2024-01-01', '2024-01-01', 1],
            [Group::ByDay, '2024-01-01', '2024-12-31', 366],
            [Group::ByMonth, '2024-01-01', '2024-12-31', 12],
            [Group::ByYear, '2020-01-01', '2024-12-31', 5],
            [Group::ByDay, '2024-01-02', '2024-01-01', 0],
        ];
    }

    /**
     * @dataProvider countBucketsDataProvider
     */
    public function testCountBuckets(Group $group, string $from, string $to, int $expected): void
    {
        $this->assertSame($expected, $group->countBuckets(new \DateTimeImmutable($from), new \DateTimeImmutable($to)));
    }
}
