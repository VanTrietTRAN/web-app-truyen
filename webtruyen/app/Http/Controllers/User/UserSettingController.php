<?php
namespace App\Http\Controllers\User;;

use Illuminate\Http\Request;
use App\Models\UserSetting;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Controller;
class UserSettingController extends Controller
{
    public function update(Request $request)
    {
        $user = Auth::user();
    
        $data = $request->validate([
            'background_color' => 'required|string',
            'text_color' => 'required|string',
            'font_family' => 'required|string',
            'font_size' => 'required|integer|min:12|max:32',
            'line_height' => 'required|integer|min:100|max:200',
        ]);
    
        UserSetting::updateOrCreate(
            ['user_id' => $user->id],
            $data
        );

      
        return response()->json(['success' => true, 'settings' => $data]);

    }
    
    

    public function resetToDefault()
    {
        $user = Auth::user();

        $userSetting = UserSetting::updateOrCreate(
            ['user_id' => $user->id],
            [
                'background_color' => '#ffffff',
                'text_color' => '#000000',
                'font_family' => 'Arial',
                'font_size' => 16,
                'line_height' => 150,
            ]
        );

        return response()->json([
            'success' => true,
            'settings' => $userSetting,
        ]);
    }
}
