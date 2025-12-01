<?php

namespace App\Http\Controllers\User;

use App\Enums\ChapterPinEnum;
use App\Enums\StoryPinEnum;
use App\Enums\UserGenderEnum;
use App\Http\Controllers\Controller;
use App\Http\Requests\User\UpdateRequest;
use App\Models\Chapter;
use App\Models\Star;
use App\Models\Story;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\View;

class UserController extends Controller
{
    public function index()
    {
        $userId = Auth::id();

        $approvedStories = $this->getStoriesByPin(StoryPinEnum::APPROVED, $userId);
        $uploadingStories = $this->getStoriesByPin(StoryPinEnum::UPLOADING, $userId);
        $editingStories = $this->getStoriesByPin(StoryPinEnum::EDITING, $userId);
        $notApprovedStories = $this->getStoriesByPin(StoryPinEnum::NOT_APPROVE, $userId);

        $chapters = Story::query()
            ->join('chapters', 'stories.id', '=', 'chapters.story_id')
            ->where('chapters.pin', ChapterPinEnum::NOT_APPROVE)
            ->where('user_id', $userId)
            ->oldest('chapters.updated_at')
            ->get(['stories.*', 'chapters.number']);

        View::share('title', 'Tổng hợp truyện');
        return view('user.index', compact(
            'approvedStories',
            'uploadingStories',
            'editingStories',
            'notApprovedStories',
            'chapters'
        ));
    }

    public function edit()
    {
        $user = Auth::user();

        $genderEnum = UserGenderEnum::getValues();
        $gender = array_map(fn($item) => UserGenderEnum::getNameByValue($item), $genderEnum);

        $approvedStories = $this->getStoriesByPin(StoryPinEnum::APPROVED, $user->id);

        return view("user.info.edit", compact('user', 'gender', 'approvedStories'));
    }

    public function deleteAvatar(): \Illuminate\Http\JsonResponse
    {
        try {
            $user = Auth::user();

            if ($this->isValidAvatar($user->avatar)) {
                Storage::disk('public')->delete($user->avatar);
            }

            $user->update(['avatar' => null]);
            Auth::login($user);

            return response()->json(['success' => 'Đã xóa ảnh']);
        } catch (\Throwable $e) {
            return response()->json(['error' => 'Có lỗi xảy ra: ' . $e->getMessage()]);
        }
    }

    public function update(UpdateRequest $request)
    {
        $user = Auth::user();
        $user->update($request->validated());

        Auth::login($user);
        return redirect()->back()->with('success', 'Đã sửa thành công');
    }

    public function changeAvatar(Request $request): \Illuminate\Http\RedirectResponse
    {
        try {
            $validator = Validator::make($request->all(), [
                'image_new' => 'required|mimes:jpeg,jpg,png,gif',
            ]);

            if ($validator->fails()) {
                return redirect()->back()->with('error', $validator->errors());
            }

            $user = Auth::user();

            // Xóa avatar cũ nếu tồn tại
            if ($this->isValidAvatar($user->avatar)) {
                Storage::disk('public')->delete($user->avatar);
            }

            // Tải lên avatar mới
            $fileAvatarName = "avatar." . $request->file('image_new')->extension();
            $fileAvatarPath = Storage::disk('public')->putFileAs(
                "avatars/{$user->id}",
                $request->file('image_new'),
                $fileAvatarName
            );

            $user->update(['avatar' => $fileAvatarPath]);

            return redirect()->back()->with('success', 'Đã sửa thành công');
        } catch (\Throwable $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    /**
     * Kiểm tra avatar có hợp lệ để xóa không
     */
    private function isValidAvatar(?string $avatar): bool
    {
        return !is_null($avatar) && !str_contains($avatar, 'https') && Storage::disk('public')->exists($avatar);
    }

    /**
     * Lấy danh sách truyện theo trạng thái pin
     */
    private function getStoriesByPin(int $pin, int $userId)
    {
        return Story::query()
            ->select('*')
            ->withCount('view')
            ->selectSub("
                SELECT COUNT(number)
                FROM chapters
                WHERE story_id = stories.id
                ORDER BY number DESC LIMIT 1
            ", 'chapter_count')
            ->where('pin', $pin)
            ->where('user_id', $userId)
            ->groupBy('stories.id')
            ->latest()
            ->get();
    }
    public function setting()
{
    return $this->hasOne(UserSetting::class);
}

}
