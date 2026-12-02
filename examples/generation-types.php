<?php

// Выборка типов генерации и кодов статуса из перечислений бэкенда.

enum PhotoGenerationType: int
{
    case photo = 1;
    case bananaTemplated = 80;
    case promptEnhance = 190;
    case gptImage2 = 201;
    case gptImage2Seedance2 = 202;
    case nanoBanana2 = 205;
    case nanoBananaPro = 206;
    case kling30 = 209;
    case bananaProSeedance25 = 221;
    case seedance25 = 224;
    case liveAvatar = 225;
    case genjutsu = 226;
    case refPreprocessing = 227;
    case aiAvatar = 229;

    public function isVideo(): bool
    {
        return match ($this) {
            self::gptImage2Seedance2,
            self::kling30,
            self::bananaProSeedance25,
            self::seedance25,
            self::liveAvatar,
            self::genjutsu,
            self::aiAvatar => true,
            default => false,
        };
    }
}

enum PhotoGenerationStatus: int
{
    case new = 1;
    case inProgress = 2;
    case finished = 3;
    case error = 4;
}
