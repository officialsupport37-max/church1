<?php

declare(strict_types=1);

namespace Tests\Unit\Models;

use App\Models\EventModel;

class EventModelTest extends ModelTestCase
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

    private function insertEvent(string $title, string $slug, string $eventDate): void
    {
        $this->pdo->prepare(
            "INSERT INTO events (title, slug, description, event_date)
             VALUES (:title, :slug, '', :event_date)"
        )->execute([
            ':title'      => $title,
            ':slug'       => $slug,
            ':event_date' => $eventDate,
        ]);
    }

    public function testFindUpcomingReturnsAscendingOrder(): void
    {
        // Insert future events in reverse order
        $this->insertEvent('Far Future',  'far-future',  date('Y-m-d', strtotime('+30 days')));
        $this->insertEvent('Near Future', 'near-future', date('Y-m-d', strtotime('+1 day')));

        $model  = new EventModel();
        $events = $model->findUpcoming();

        $this->assertCount(2, $events);
        // Ascending: near future should come first
        $this->assertSame('Near Future', $events[0]['title']);
        $this->assertSame('Far Future',  $events[1]['title']);
    }

    public function testFindPastReturnsDescendingOrder(): void
    {
        // Insert past events in ascending order
        $this->insertEvent('Old Event',   'old-event',   date('Y-m-d', strtotime('-30 days')));
        $this->insertEvent('Recent Past', 'recent-past', date('Y-m-d', strtotime('-1 day')));

        $model  = new EventModel();
        $events = $model->findPast();

        $this->assertCount(2, $events);
        // Descending: most recent past first
        $this->assertSame('Recent Past', $events[0]['title']);
        $this->assertSame('Old Event',   $events[1]['title']);
    }
}
