<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Setting\SettingUpdateRequest;
use App\Http\Resources\Setting\SettingResource;
use App\Services\Setting\SettingService;
use App\Traits\HandlesApiResponsesTrait;
use Illuminate\Http\JsonResponse;

final class SettingController extends Controller
{
    use HandlesApiResponsesTrait;

    public function __construct(
        private readonly SettingService $service,
    ) {}

    /**
     * GET /api/admin/settings
     * Все настройки для админки (с группировкой)
     */
    public final function list(): JsonResponse
    {
        $settings = $this->service->all();

        $grouped = [];
        foreach ($settings as $setting) {
            if (!isset($grouped[$setting->group])) {
                $grouped[$setting->group] = [];
            }
            $grouped[$setting->group][] = new SettingResource($setting);
        }

        return response()->json([
            'success' => true,
            'data' => $grouped,
        ]);
    }

    /**
     * PUT /api/admin/settings
     * Обновить настройки
     */
    public final function update(SettingUpdateRequest $request): JsonResponse
    {
        $this->service->update($request->toDto()->toArray());

        return response()->json([
            'success' => true,
            'message' => 'Настройки успешно сохранены',
        ]);
    }

    /**
     * GET /api/public/settings
     * Публичные настройки для сайта (только для чтения)
     */
    public final function publicList(): JsonResponse
    {
        $settings = $this->service->all();

        $formatted = [];
        foreach ($settings as $setting) {
            $formatted[$setting->key] = $setting->value;
        }

        return response()->json([
            'success' => true,
            'data' => $formatted,
        ]);
    }
}
