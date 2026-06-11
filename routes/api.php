<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ReelShortController;
use App\Http\Controllers\Api\DramaBoxController;
use App\Http\Controllers\Api\PineDramaController;
use App\Http\Controllers\Api\ShortMaxController;
use App\Http\Controllers\Api\NetShortController;
use App\Http\Controllers\Api\MeloloController;
use App\Http\Controllers\Api\FreeReelsController;
use App\Http\Controllers\Api\DramaNovaController;
use App\Http\Controllers\Api\GoodShortController;
use App\Http\Controllers\Api\DramaWaveController;
use App\Http\Controllers\Api\FlickReelsController;
use App\Http\Controllers\Api\IDramaController;
use App\Http\Controllers\Api\StarShortController;
use App\Http\Controllers\Api\DramaBiteController;
use App\Http\Controllers\Api\ProxyController;

// Apply rate limiting to all API routes
Route::middleware(['api.ratelimit'])->group(function () {

    // ReelShort API Routes (V2)
    Route::prefix('reelshort')->group(function () {
        Route::get('trending', [ReelShortController::class, 'trending']);
        Route::get('languages', [ReelShortController::class, 'languages']);
        Route::get('detail', [ReelShortController::class, 'detail']);
        Route::get('episode', [ReelShortController::class, 'episode']);
        Route::get('search', [ReelShortController::class, 'search']);
        Route::get('foryou', [ReelShortController::class, 'foryou']);
        Route::get('homepage', [ReelShortController::class, 'homepage']);
    });

    // DramaBox API Routes (V2)
    Route::prefix('dramabox')->group(function () {
        Route::get('trending', [DramaBoxController::class, 'trending']);
        Route::get('languages', [DramaBoxController::class, 'languages']);
        Route::get('detail', [DramaBoxController::class, 'detail']);
        Route::get('episode', [DramaBoxController::class, 'episode']);
        Route::get('search', [DramaBoxController::class, 'search']);
        Route::get('recommended', [DramaBoxController::class, 'recommended']);
        Route::get('hotrank', [DramaBoxController::class, 'hotrank']);
        Route::get('foryou', [DramaBoxController::class, 'foryou']);
        Route::get('allepisode', [DramaBoxController::class, 'allepisode']);
    });

    // PineDrama API Routes (V2)
    Route::prefix('pinedrama')->group(function () {
        Route::get('trending', [PineDramaController::class, 'trending']);
        Route::get('detail', [PineDramaController::class, 'detail']);
        Route::get('episode', [PineDramaController::class, 'episode']);
        Route::get('allepisode', [PineDramaController::class, 'allepisode']);
        Route::get('search', [PineDramaController::class, 'search']);
        Route::get('category', [PineDramaController::class, 'category']);
        Route::get('languages', [PineDramaController::class, 'languages']);
        Route::get('foryou', [PineDramaController::class, 'foryou']);
    });

    // ShortMax API Routes (V2)
    Route::prefix('shortmax')->group(function () {
        Route::get('trending', [ShortMaxController::class, 'trending']);
        Route::get('languages', [ShortMaxController::class, 'languages']);
        Route::get('detail', [ShortMaxController::class, 'detail']);
        Route::get('episode', [ShortMaxController::class, 'episode']);
        Route::get('search', [ShortMaxController::class, 'search']);
        Route::get('recommended', [ShortMaxController::class, 'recommended']);
        Route::get('hotrank', [ShortMaxController::class, 'hotrank']);
        Route::get('foryou', [ShortMaxController::class, 'foryou']);
        Route::get('homepage', [ShortMaxController::class, 'homepage']);
    });

    // NetShort API Routes (V2)
    Route::prefix('netshort')->group(function () {
        Route::get('trending', [NetShortController::class, 'trending']);
        Route::get('languages', [NetShortController::class, 'languages']);
        Route::get('detail', [NetShortController::class, 'detail']);
        Route::get('episode', [NetShortController::class, 'episode']);
        Route::get('search', [NetShortController::class, 'search']);
        Route::get('recommended', [NetShortController::class, 'recommended']);
        Route::get('hotrank', [NetShortController::class, 'hotrank']);
        Route::get('foryou', [NetShortController::class, 'foryou']);
        Route::get('theaters', [NetShortController::class, 'theaters']);
    });

    // Melolo API Routes (V2)
    Route::prefix('melolo')->group(function () {
        Route::get('trending', [MeloloController::class, 'trending']);
        Route::get('languages', [MeloloController::class, 'languages']);
        Route::get('detail', [MeloloController::class, 'detail']);
        Route::get('episode', [MeloloController::class, 'episode']);
        Route::get('search', [MeloloController::class, 'search']);
        Route::get('foryou', [MeloloController::class, 'foryou']);
        Route::get('latest', [MeloloController::class, 'latest']);
    });

    // FreeReels API Routes (V1)
    Route::prefix('freereels')->group(function () {
        Route::get('trending', [FreeReelsController::class, 'trending']);
        Route::get('detail', [FreeReelsController::class, 'detail']);
        Route::get('episode', [FreeReelsController::class, 'episode']);
        Route::get('search', [FreeReelsController::class, 'search']);
        Route::get('anime', [FreeReelsController::class, 'anime']);
        Route::get('home', [FreeReelsController::class, 'home']);
        Route::get('hotrank', [FreeReelsController::class, 'hotrank']);
        Route::get('foryou', [FreeReelsController::class, 'foryou']);
        Route::get('homepage', [FreeReelsController::class, 'homepage']);
    });

    // DramaNova API Routes (V1)
    Route::prefix('dramanova')->group(function () {
        Route::get('trending', [DramaNovaController::class, 'trending']);
        Route::get('detail', [DramaNovaController::class, 'detail']);
        Route::get('episode', [DramaNovaController::class, 'episode']);
        Route::get('search', [DramaNovaController::class, 'search']);
        Route::get('new', [DramaNovaController::class, 'new']);
        Route::get('romance', [DramaNovaController::class, 'romance']);
        Route::get('drama18', [DramaNovaController::class, 'drama18']);
        Route::get('hot', [DramaNovaController::class, 'hot']);
        Route::get('hot+', [DramaNovaController::class, 'hotplus']);
        Route::get('foryou', [DramaNovaController::class, 'foryou']);
    });

    // GoodShort API Routes (V1)
    Route::prefix('goodshort')->group(function () {
        Route::get('trending', [GoodShortController::class, 'trending']);
        Route::get('languages', [GoodShortController::class, 'languages']);
        Route::get('detail', [GoodShortController::class, 'detail']);
        Route::get('episode', [GoodShortController::class, 'episode']);
        Route::get('search', [GoodShortController::class, 'search']);
        Route::get('foryou', [GoodShortController::class, 'foryou']);
        Route::get('homepage', [GoodShortController::class, 'homepage']);
    });

    // DramaWave API Routes (V1)
    Route::prefix('dramawave')->group(function () {
        Route::get('trending', [DramaWaveController::class, 'trending']);
        Route::get('detail', [DramaWaveController::class, 'detail']);
        Route::get('episode', [DramaWaveController::class, 'episode']);
        Route::get('search', [DramaWaveController::class, 'search']);
        Route::get('foryou', [DramaWaveController::class, 'foryou']);
        Route::get('recommended', [DramaWaveController::class, 'recommended']);
    });

    // FlickReels API Routes (V1)
    Route::prefix('flickreels')->group(function () {
        Route::get('trending', [FlickReelsController::class, 'trending']);
        Route::get('languages', [FlickReelsController::class, 'languages']);
        Route::get('detail', [FlickReelsController::class, 'detail']);
        Route::get('episode', [FlickReelsController::class, 'episode']);
        Route::get('search', [FlickReelsController::class, 'search']);
        Route::get('hls', [FlickReelsController::class, 'hls']);
        Route::get('latest', [FlickReelsController::class, 'latest']);
        Route::get('foryou', [FlickReelsController::class, 'foryou']);
        Route::get('hotrank', [FlickReelsController::class, 'hotrank']);
    });

    // iDrama API Routes (V1)
    Route::prefix('idrama')->group(function () {
        Route::get('trending', [IDramaController::class, 'trending']);
        Route::get('detail', [IDramaController::class, 'detail']);
        Route::get('episode', [IDramaController::class, 'episode']);
        Route::get('search', [IDramaController::class, 'search']);
        Route::get('foryou', [IDramaController::class, 'foryou']);
    });

    // StarShort API Routes (V1)
    Route::prefix('starshort')->group(function () {
        Route::get('trending', [StarShortController::class, 'trending']);
        Route::get('detail', [StarShortController::class, 'detail']);
        Route::get('episode', [StarShortController::class, 'episode']);
        Route::get('search', [StarShortController::class, 'search']);
        Route::get('foryou', [StarShortController::class, 'foryou']);
        Route::get('hotrank', [StarShortController::class, 'hotrank']);
        Route::get('latest', [StarShortController::class, 'latest']);
    });

    // DramaBite API Routes (V1)
    Route::prefix('dramabite')->group(function () {
        Route::get('trending', [DramaBiteController::class, 'trending']);
        Route::get('detail', [DramaBiteController::class, 'detail']);
        Route::get('episode', [DramaBiteController::class, 'episode']);
        Route::get('search', [DramaBiteController::class, 'search']);
        Route::get('foryou', [DramaBiteController::class, 'foryou']);
        Route::get('hotrank', [DramaBiteController::class, 'hotrank']);
        Route::get('latest', [DramaBiteController::class, 'latest']);
    });

    // Proxy Routes
    Route::prefix('proxy')->group(function () {
        Route::get('video', [ProxyController::class, 'video']);
        Route::get('warmup', [ProxyController::class, 'warmup']);
    });
});


