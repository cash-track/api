<?php

declare(strict_types=1);

namespace Tests\Feature\Service\Statistics;

use App\Exception\ClientErrorException;
use App\Service\Statistics\ChargeAmountData;
use App\Service\Statistics\Group;
use Tests\TestCase;

class ChargeAmountDataTest extends TestCase
{
    public function testSetIncomeValidateDate(): void
    {
        $data = [
            [
                'date' => 'wtf-date',
                'total' => 123,
            ],
        ];

        $instance = new ChargeAmountData();

        $instance->setIncome($data);
        $instance->setExpense($data);

        $this->assertEmpty($instance->format());
    }

    public function testFilterIgnoresImpossibleDates(): void
    {
        $instance = new ChargeAmountData(Group::ByDay);
        $instance->filter(['date-from' => '2024-02-31', 'date-to' => '2024-01-03']);
        $instance->setIncome([['date' => '2024-01-01', 'total' => 1]]);

        $this->assertCount(3, $instance->format());
    }

    public function testFormatRejectsAncientDateFrom(): void
    {
        $instance = new ChargeAmountData(Group::ByMonth);
        $instance->filter(['date-from' => '0002-01-01', 'date-to' => '2024-12-31']);

        $this->expectException(ClientErrorException::class);

        $instance->format();
    }

    public function testFormatRejectsTooManyBuckets(): void
    {
        $instance = new ChargeAmountData(Group::ByDay);
        $instance->filter(['date-from' => '1970-01-01', 'date-to' => '2099-12-31']);

        $this->expectException(ClientErrorException::class);

        $instance->format();
    }

    public function testFormatCountsTagsTowardsLimit(): void
    {
        $instance = new ChargeAmountData(Group::ByDay);
        $instance->filter(['date-from' => '2020-01-01', 'date-to' => '2024-12-31']);
        $instance->setTagIds(range(1, 20));

        $this->expectException(ClientErrorException::class);

        $instance->format();
    }
}
