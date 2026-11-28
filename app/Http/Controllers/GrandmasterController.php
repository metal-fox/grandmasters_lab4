<?php

namespace App\Http\Controllers;

use App\Models\Grandmaster;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;

class GrandmasterController extends Controller
{
    /**
     * Гроссмейстеры всех пользователей.
     */
    public function index()
    {
        $grandmasters = Grandmaster::with('user')->orderBy('id')->get();

        return view('grandmasters.index', compact('grandmasters'));
    }

    public function create()
    {
        Gate::authorize('create-grandmaster');

        return view('grandmasters.create');
    }

    public function store(Request $request)
    {
        Gate::authorize('create-grandmaster');

        $data = $this->validateGrandmaster($request);

        if ($request->hasFile('image')) {
            $data['image'] = $this->saveImage($request->file('image'));
        }

        // Создаём через связь: в user_id записывается ID текущего пользователя
        $request->user()->grandmasters()->create($data);

        return redirect()->route('users.show', $request->user())
            ->with('success', 'Гроссмейстер добавлен.');
    }

    public function show(Grandmaster $grandmaster)
    {
        $grandmaster->load('user');

        return view('grandmasters.show', compact('grandmaster'));
    }

    public function edit(Grandmaster $grandmaster)
    {
        Gate::authorize('update-grandmaster', $grandmaster);

        return view('grandmasters.edit', compact('grandmaster'));
    }

    public function update(Request $request, Grandmaster $grandmaster)
    {
        Gate::authorize('update-grandmaster', $grandmaster);

        $data = $this->validateGrandmaster($request);

        if ($request->hasFile('image')) {
            if ($grandmaster->image) {
                Storage::disk('public')->delete($grandmaster->image);
            }
            $data['image'] = $this->saveImage($request->file('image'));
        }

        $grandmaster->update($data);

        return redirect()->route('grandmasters.show', $grandmaster)
            ->with('success', 'Данные обновлены.');
    }

    /**
     * Мягкое удаление (Soft Delete): автор объекта или администратор.
     */
    public function destroy(Grandmaster $grandmaster)
    {
        Gate::authorize('delete-grandmaster', $grandmaster);

        $grandmaster->delete();

        return back()->with('success', 'Гроссмейстер удалён.');
    }

    /**
     * Восстановление удалённого объекта: только администратор.
     * Права проверяет middleware маршрута can:restore-grandmaster.
     */
    public function restore(Grandmaster $grandmaster)
    {
        $grandmaster->restore();

        return back()->with('success', 'Гроссмейстер восстановлен.');
    }

    /**
     * Удаление без возврата: только администратор.
     * Права проверяет middleware маршрута can:force-delete-grandmaster.
     */
    public function forceDelete(Grandmaster $grandmaster)
    {
        $grandmaster->forceDelete();

        return back()->with('success', 'Гроссмейстер удалён навсегда.');
    }

    private function validateGrandmaster(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'country' => ['required', 'string', 'max:100'],
            'birth_date' => ['required', 'date'],
            'max_rating' => ['required', 'integer', 'min:0', 'max:4000'],
            'tournament' => ['required', 'string', 'max:255'],
            'result' => ['required', 'numeric', 'min:0', 'max:100'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);
    }

    private function saveImage($file): string
    {
        $directory = storage_path('app/public/grandmasters');
        if (!is_dir($directory)) {
            mkdir($directory, 0777, true);
        }

        $extension = strtolower($file->getClientOriginalExtension());
        $filename = uniqid('grandmaster_', true) . '.' . $extension;
        $destination = $directory . DIRECTORY_SEPARATOR . $filename;

        [$width, $height, $type] = getimagesize($file->getRealPath());

        $source = match ($type) {
            IMAGETYPE_JPEG => imagecreatefromjpeg($file->getRealPath()),
            IMAGETYPE_PNG => imagecreatefrompng($file->getRealPath()),
            IMAGETYPE_WEBP => imagecreatefromwebp($file->getRealPath()),
            default => null,
        };

        if (!$source) {
            $file->storeAs('grandmasters', $filename, 'public');
            return 'grandmasters/' . $filename;
        }

        $targetWidth = 900;
        $targetHeight = 650;
        $sourceRatio = $width / $height;
        $targetRatio = $targetWidth / $targetHeight;

        if ($sourceRatio > $targetRatio) {
            $cropHeight = $height;
            $cropWidth = (int) round($height * $targetRatio);
            $srcX = (int) round(($width - $cropWidth) / 2);
            $srcY = 0;
        } else {
            $cropWidth = $width;
            $cropHeight = (int) round($width / $targetRatio);
            $srcX = 0;
            $srcY = (int) round(($height - $cropHeight) / 2);
        }

        $target = imagecreatetruecolor($targetWidth, $targetHeight);
        if ($type === IMAGETYPE_PNG) {
            imagealphablending($target, false);
            imagesavealpha($target, true);
        }

        imagecopyresampled($target, $source, 0, 0, $srcX, $srcY, $targetWidth, $targetHeight, $cropWidth, $cropHeight);

        match ($type) {
            IMAGETYPE_JPEG => imagejpeg($target, $destination, 88),
            IMAGETYPE_PNG => imagepng($target, $destination),
            IMAGETYPE_WEBP => imagewebp($target, $destination, 88),
        };

        imagedestroy($source);
        imagedestroy($target);

        return 'grandmasters/' . $filename;
    }
}
