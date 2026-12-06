<?php
require __DIR__ . '/../includes/admin_analytics_helpers.php';

function analyticsTestExpect(bool $condition, string $message): void
{
    if (!$condition) {
        throw new RuntimeException($message);
    }
}

analyticsTestExpect(adminAnalyticsValidDate('2024-02-29') === '2024-02-29', 'A leap-day date should be accepted.');
analyticsTestExpect(adminAnalyticsValidDate('2023-02-29') === null, 'An impossible calendar date should be rejected.');
analyticsTestExpect(adminAnalyticsValidDate('2024-2-9') === null, 'Dates must use the ISO format.');
analyticsTestExpect(adminAnalyticsValidDate('') === null, 'An empty date should be treated as unset.');

[$conditions, $params] = adminAnalyticsDateConditions('l', '2024-01-01', '2024-01-31');
analyticsTestExpect($conditions === ['l.created_at >= ?', 'l.created_at < DATE_ADD(?, INTERVAL 1 DAY)'], 'A date range should produce inclusive start and exclusive next-day conditions.');
analyticsTestExpect($params === ['2024-01-01 00:00:00', '2024-01-31 00:00:00'], 'Date conditions should pass the expected timestamps.');

[$noConditions, $noParams] = adminAnalyticsDateConditions('l', null, null);
analyticsTestExpect($noConditions === [] && $noParams === [], 'No filters should produce no conditions or parameters.');

echo "Admin analytics helper tests passed.\n";
