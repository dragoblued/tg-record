<?php

namespace App\Dto\Slot;

use Illuminate\Support\Carbon;

readonly class SlotIndexDto
{
    public function __construct(
        public ?int   $staffId,
        public int    $serviceId,
        public Carbon $date,
    ) {}

    public static function fromRequest(array $data): self
    {
        return new self(
            staffId: isset($data['staff_id']) ? (int) $data['staff_id'] : null,
            serviceId: (int) $data['service_id'],
            date: Carbon::parse($data['date']),
        );
    }
}
