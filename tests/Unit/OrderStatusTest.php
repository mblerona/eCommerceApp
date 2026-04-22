<?php

namespace Tests\Unit;

use App\Domain\OrderManagement\Enums\OrderStatus;
use PHPUnit\Framework\TestCase;

class OrderStatusTest extends TestCase
{
    /** @test */
    public function pending_can_transition_to_paid(): void
    {
        $this->assertTrue(OrderStatus::Pending->canTransitionTo(OrderStatus::Paid));
    }

    /** @test */
    public function paid_can_transition_to_shipped(): void
    {
        $this->assertTrue(OrderStatus::Paid->canTransitionTo(OrderStatus::Shipped));
    }

    /** @test */
    public function shipped_can_transition_to_delivered(): void
    {
        $this->assertTrue(OrderStatus::Shipped->canTransitionTo(OrderStatus::Delivered));
    }

    /** @test */
    public function delivered_cannot_transition_to_any_status(): void
    {
        // Once delivered, an order is in its final state.
        // No further transitions are allowed to prevent status rollbacks.
        $this->assertFalse(OrderStatus::Delivered->canTransitionTo(OrderStatus::Pending));
        $this->assertFalse(OrderStatus::Delivered->canTransitionTo(OrderStatus::Paid));
        $this->assertFalse(OrderStatus::Delivered->canTransitionTo(OrderStatus::Shipped));
    }

    /** @test */
    public function pending_cannot_skip_to_shipped(): void
    {
        // Status transitions must be sequential — skipping steps is not allowed.
        // e.g. an order cannot go from pending directly to shipped without being paid first.
        $this->assertFalse(OrderStatus::Pending->canTransitionTo(OrderStatus::Shipped));
        $this->assertFalse(OrderStatus::Pending->canTransitionTo(OrderStatus::Delivered));
    }

    /** @test */
    public function paid_cannot_go_back_to_pending(): void
    {
        // Only forward transitions are allowed — no rollbacks.
        $this->assertFalse(OrderStatus::Paid->canTransitionTo(OrderStatus::Pending));
    }
}
