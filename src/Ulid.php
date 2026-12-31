<?php
namespace Rorecek\Ulid;

class Ulid implements Contracts\Factory
{
    // lowercased Crockford's Base32
    private const BASE32_SYMBOL_SET = '0123456789abcdefghjkmnpqrstvwxyz';

    // Shared by every instance, so all ULIDs generated in one process are ordered
    private static $lastTime = 0;

    // The 80-bit random part of the last ULID, as 16 Base32 digits (0-31)
    private static $lastRandom = [];

    public function __construct() {}

    public function generate(): string
    {
        $now = intval(microtime(true) * 1000);

        if ($now > self::$lastTime) {
            self::randomize($now);
        } else {
            // Same millisecond (or the clock went back): keep the timestamp and
            // increment the random part by one, as the ULID spec describes
            for ($i = 15; $i >= 0 && self::$lastRandom[$i] === 31; $i--) {
                self::$lastRandom[$i] = 0;
            }

            if ($i >= 0) {
                self::$lastRandom[$i]++;
            } else {
                // Random part overflowed: move on to the next millisecond
                self::randomize(self::$lastTime + 1);
            }
        }

        $time = self::$lastTime;
        $timeChars = '';
        $randChars = '';

        // Convert timestamp to Crockford's Base32
        for ($i = 1; $i <= 10; $i++) {
            $timeChars = self::BASE32_SYMBOL_SET[$time % 32] . $timeChars;
            $time = intdiv($time, 32);
        }

        foreach (self::$lastRandom as $digit) {
            $randChars .= self::BASE32_SYMBOL_SET[$digit];
        }

        return $timeChars . $randChars;
    }

    private static function randomize(int $time)
    {
        self::$lastTime = $time;
        self::$lastRandom = [];

        for ($i = 1; $i <= 16; $i++) {
            self::$lastRandom[] = random_int(0, 31);
        }
    }
}
