<?php

class Visit
{
    public function __construct(
        public int $id = 0,
        public string $ip = "",
        public string $userAgent = "",
        public string $visitedAt = ""
    ) {
    }

    public const TABLE_NAME = "visits";
}