<?php

class Status
{
    public const STATUSA = 1;
    public const STATUSB = 2;

    public static function getall() : array
    {
        return [
            self::STATUSA,
            self::STATUSB
        ];
    }

}

print_r(Status::getall());



?>