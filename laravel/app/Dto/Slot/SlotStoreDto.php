<?php

namespace App\Dto\Slot;

readonly class SlotStoreDto
{
    public function __construct(
        public int $serviceId,
        public int $slotId,
    ) {}

    public static function fromRequest(array $data): self
    {
        return new self(
            serviceId: (int) $data['service_id'],
            slotId: (int) $data['slot_id'],
        );
    }
}
