<?php

declare(strict_types=1);

namespace Tests\Property;

use App\Models\EventModel;
use Eris\Generator;

/**
 * Property-based tests for EventModel ordering.
 *
 * **Validates: Requirements — Event ordering correctness**
 */
class EventOrderingPropertyTest extends PropertyModelTestCase
{
    protected function createSchema(): void
    {
        $this->pdo->exec("
            CREATE TABLE events (
                id          INTEGER PRIMARY KEY AUTOINCREMENT,
                title       TEXT    NOT NULL,
                slug        TEXT    NOT NULL UNIQUE,
                description TEXT    NOT NULL DEFAULT '',
                event_date  TEXT    NOT NULL
            )
        ");
    }

    /**
     * For any set of future events: findUpcoming() returns ascending event_date order.
     */
    public function testFindUpcomingReturnsAscendingOrder(): void
    {
        $this
            ->forAll(
                Generator\choose(2, 8) // number of events to insert
            )
            ->then(function (int $count) {
                // Clear table
                $this->pdo->exec('DELETE FROM events');

                // Insert $count future events with random offsets
                for ($i = 0; $i < $count; $i++) {
                    $daysAhead = rand(1, 365);
                    $date      = date('Y-m-d', strtotime("+{$daysAhead} days"));
                    $slug      = 'upcoming-' . $i . '-' . uniqid();
                    $this->pdo->prepare(
                        "INSERT INTO events (title, slug, event_date) VALUES (:t, :s, :d)"
                    )->execute([':t' => "Event {$i}", ':s' => $slug, ':d' => $date]);
                }

                $model  = new EventModel();
                $events = $model->findUpcoming();

                for ($i = 1; $i < count($events); $i++) {
                    $this->assertLessThanOrEqual(
                        $events[$i]['event_date'],
                        $events[$i - 1]['event_date'],
                        'findUpcoming() must return events in ascending date order'
                    );
                }
            });
    }

    /**
     * For any set of past events: findPast() returns descending event_date order.
     */
    public function testFindPastReturnsDescendingOrder(): void
    {
        $this
            ->forAll(
                Generator\choose(2, 8)
            )
            ->then(function (int $count) {
                $this->pdo->exec('DELETE FROM events');

                for ($i = 0; $i < $count; $i++) {
                    $daysAgo = rand(1, 365);
                    $date    = date('Y-m-d', strtotime("-{$daysAgo} days"));
                    $slug    = 'past-' . $i . '-' . uniqid();
                    $this->pdo->prepare(
                        "INSERT INTO events (title, slug, event_date) VALUES (:t, :s, :d)"
                    )->execute([':t' => "Past Event {$i}", ':s' => $slug, ':d' => $date]);
                }

                $model  = new EventModel();
                $events = $model->findPast();

                for ($i = 1; $i < count($events); $i++) {
                    $this->assertGreaterThanOrEqual(
                        $events[$i]['event_date'],
                        $events[$i - 1]['event_date'],
                        'findPast() must return events in descending date order'
                    );
                }
            });
    }
}
