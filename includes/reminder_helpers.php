<?php

function shouldSendReviewReminder(string $nextReviewDate, ?string $lastRemindedOn, DateTimeImmutable $today): bool
{
    $today = $today->setTime(0, 0);
    $dueDate = DateTimeImmutable::createFromFormat('!Y-m-d', $nextReviewDate, $today->getTimezone());
    if (!$dueDate) {
        throw new InvalidArgumentException('Invalid review date.');
    }

    if ($dueDate > $today->modify('+1 day')) {
        return false;
    }
    if ($lastRemindedOn === null) {
        return true;
    }

    $lastRemindedDate = DateTimeImmutable::createFromFormat('!Y-m-d', $lastRemindedOn, $today->getTimezone());
    if (!$lastRemindedDate) {
        throw new InvalidArgumentException('Invalid last reminder date.');
    }

    return $dueDate > $today
        ? $lastRemindedDate < $today
        : $lastRemindedDate < $dueDate;
}
