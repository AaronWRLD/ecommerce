<?php

namespace App\Helpers;

class LoyaltyHelper
{
    public static function pointsForPrice($price, $customPoints = null): int
    {
        if (!is_null($customPoints) && $customPoints > 0) {
            return (int) $customPoints;
        }

        return max(1, floor($price / 10));
    }

    public static function getTier($points): array
    {
        $points = (int) $points;

        if ($points >= 3000) {
            return [
                'name' => 'Platinum',
                'min' => 3000,
                'next' => null,
                'discount' => 8,
                'color' => '#6f42c1',
                'description' => 'Highest caregiver reward tier with the best discount benefits.',
            ];
        }

        if ($points >= 1500) {
            return [
                'name' => 'Gold',
                'min' => 1500,
                'next' => 3000,
                'discount' => 5,
                'color' => '#D4AF37',
                'description' => 'Strong loyalty tier for frequent ElderEaseTT customers.',
            ];
        }

        if ($points >= 500) {
            return [
                'name' => 'Silver',
                'min' => 500,
                'next' => 1500,
                'discount' => 3,
                'color' => '#8A9A9A',
                'description' => 'Growing reward tier with extra savings on future orders.',
            ];
        }

        return [
            'name' => 'Bronze',
            'min' => 0,
            'next' => 500,
            'discount' => 0,
            'color' => '#B87333',
            'description' => 'Starter reward tier for new ElderEaseTT customers.',
        ];
    }

    public static function getProgress($points): int
    {
        $points = (int) $points;
        $tier = self::getTier($points);

        if ($tier['next'] === null) {
            return 100;
        }

        $range = $tier['next'] - $tier['min'];
        $current = $points - $tier['min'];

        return min(100, max(0, round(($current / $range) * 100)));
    }

    public static function pointsUntilNextTier($points): int
    {
        $points = (int) $points;
        $tier = self::getTier($points);

        if ($tier['next'] === null) {
            return 0;
        }

        return max(0, $tier['next'] - $points);
    }

    public static function getAllTiers(): array
    {
        return [
            [
                'name' => 'Bronze',
                'points' => '0 - 499',
                'discount' => '0%',
                'color' => '#B87333',
                'description' => 'Start earning points from every order.',
            ],
            [
                'name' => 'Silver',
                'points' => '500 - 1,499',
                'discount' => '3%',
                'color' => '#8A9A9A',
                'description' => 'Unlock a small discount for future purchases.',
            ],
            [
                'name' => 'Gold',
                'points' => '1,500 - 2,999',
                'discount' => '5%',
                'color' => '#D4AF37',
                'description' => 'Better savings for regular caregivers and families.',
            ],
            [
                'name' => 'Platinum',
                'points' => '3,000+',
                'discount' => '8%',
                'color' => '#6f42c1',
                'description' => 'Top loyalty tier with the highest discount benefit.',
            ],
        ];
    }
}
